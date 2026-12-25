<?php

namespace App\Services;

use App\Models\AiChatCache;
use App\Models\AiChatMessage;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class AiChatService
{
    /**
     * Estimated token consumption per query (used for saving metrics).
     */
    public const ESTIMATED_TOKENS_PER_QUERY = 450;

    /**
     * Common out-of-scope keywords for early filtering.
     *
     * @var list<string>
     */
    protected array $outOfScopeKeywords = [
        'resep masakan', 'cara memasak', 'bumbu dapur', 'resep kue',
        'presiden indonesia', 'pemilu', 'politik dunia', 'partai politik',
        'cuaca besok', 'ramalan bintang', 'zodiak hari ini', 'horoskop',
        'rumus fisika', 'rumus matematika', 'kalkulus', 'trigonometri',
        'coding python script', 'script hacking', 'cara hack wifi',
        'film bioskop terbaru', 'lirik lagu', 'chord gitar',
    ];

    /**
     * Normalize prompt for caching (lowercase, stripped symbols, trimmed).
     */
    public function normalizePrompt(string $prompt): string
    {
        $clean = mb_strtolower(trim($prompt));
        // Remove punctuation and extra symbols
        $clean = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $clean) ?? '';
        // Squash multiple spaces
        $clean = preg_replace('/\s+/', ' ', $clean) ?? '';

        return trim($clean);
    }

    /**
     * Generate hash for normalized prompt.
     */
    public function hashPrompt(string $normalized): string
    {
        return hash('sha256', $normalized);
    }

    /**
     * Check if prompt is clearly out of PlanEvent scope.
     */
    public function isOutOfScope(string $prompt): bool
    {
        $normalized = $this->normalizePrompt($prompt);

        foreach ($this->outOfScopeKeywords as $keyword) {
            if (str_contains($normalized, $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Standard polite out-of-scope response.
     */
    public function getOutOfScopeResponse(): string
    {
        return "Maaf, saya adalah asisten kecerdasan buatan khusus untuk **PlanEvent**.\n\nSaya hanya dapat menjawab pertanyaan seputar platform PlanEvent (seperti pendaftaran event, pembelian & tiket digital QR, cara mendaftar jadi Organizer, pengelolaan rundown & budget acara, serta panduan akun).\n\nAda yang bisa saya bantu seputar kegiatan atau fitur di PlanEvent? 😊";
    }

    /**
     * Process user prompt with Token Saving Cache and GLM AI API.
     *
     * @return array{
     *     answer: string,
     *     from_cache: bool,
     *     hit_count: int,
     *     model: string,
     *     tokens_saved: int
     * }
     */
    public function ask(string $prompt, ?int $userId = null, string $sessionId = ''): array
    {
        $trimmedPrompt = trim($prompt);
        $normalized = $this->normalizePrompt($trimmedPrompt);
        $hash = $this->hashPrompt($normalized);
        $user = $userId ? User::find($userId) : null;

        // 1. FAST-PATH: Check in Token-Saving Cache (Exact or Normalized Match)
        $cached = AiChatCache::where('prompt_hash', $hash)->first();

        // Evict stale refusal cache that told users AI cannot show events
        if ($cached && (str_contains($cached->answer, 'tidak bisa menampilkan daftar event') || str_contains($cached->answer, 'tidak bisa melihat'))) {
            $cached->delete();
            $cached = null;
        }

        if ($cached) {
            $cached->increment('hit_count');

            // Record user and assistant message
            $this->storeMessages($userId, $sessionId, $trimmedPrompt, $cached->answer, true, self::ESTIMATED_TOKENS_PER_QUERY);

            return [
                'answer' => $cached->answer,
                'from_cache' => true,
                'hit_count' => $cached->hit_count,
                'model' => 'PlanEvent AI',
                'tokens_saved' => self::ESTIMATED_TOKENS_PER_QUERY,
            ];
        }

        // 2. CHECK OUT-OF-SCOPE GUARDRAIL (Fast check without wasting tokens)
        if ($this->isOutOfScope($trimmedPrompt)) {
            $outOfScopeAnswer = $this->getOutOfScopeResponse();

            // Cache this out-of-scope refusal too so repeats don't consume any tokens
            AiChatCache::create([
                'prompt_hash' => $hash,
                'normalized_prompt' => Str::limit($normalized, 500, ''),
                'question' => $trimmedPrompt,
                'answer' => $outOfScopeAnswer,
                'model' => 'system-guardrail',
                'hit_count' => 1,
                'is_faq' => false,
                'category' => 'guardrail',
            ]);

            $this->storeMessages($userId, $sessionId, $trimmedPrompt, $outOfScopeAnswer, true, self::ESTIMATED_TOKENS_PER_QUERY);

            return [
                'answer' => $outOfScopeAnswer,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => self::ESTIMATED_TOKENS_PER_QUERY,
            ];
        }

        // 3. CHECK API KEY FOR GLM-5.21
        $apiKey = config('services.glm.key');
        $baseUrl = config('services.glm.base_url', 'https://open.bigmodel.cn/api/paas/v4');
        $model = config('services.glm.model', 'glm-5.2');

        if (empty($apiKey)) {
            // Graceful fallback response when API key has not yet been set in .env
            $simulatedAnswer = $this->generateLocalFallbackAnswer($trimmedPrompt, $user);

            AiChatCache::create([
                'prompt_hash' => $hash,
                'normalized_prompt' => Str::limit($normalized, 500, ''),
                'question' => $trimmedPrompt,
                'answer' => $simulatedAnswer,
                'model' => 'planevent-local-engine',
                'hit_count' => 1,
                'is_faq' => false,
                'category' => 'local-kb',
            ]);

            $this->storeMessages($userId, $sessionId, $trimmedPrompt, $simulatedAnswer, false, 0);

            return [
                'answer' => $simulatedAnswer,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => 0,
            ];
        }

        // 4. CALL GLM-5.21 EXTERNAL API (Third-party OpenAI-compatible or Zhipu endpoint)
        $endpoint = rtrim($baseUrl, '/');
        if (! str_ends_with($endpoint, '/chat/completions')) {
            $endpoint .= '/chat/completions';
        }

        $systemPrompt = $this->getSystemPrompt($user);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$apiKey,
                'Content-Type' => 'application/json',
            ])
                ->connectTimeout(5)
                ->timeout(30)
                ->post($endpoint, [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $trimmedPrompt],
                    ],
                    'temperature' => 0.5,
                    'max_tokens' => 1200,
                ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $aiAnswer = $responseData['choices'][0]['message']['content'] ?? null;

                if (! empty($aiAnswer)) {
                    // CACHE THE ANSWER! The next user who asks this will consume 0 tokens!
                    AiChatCache::create([
                        'prompt_hash' => $hash,
                        'normalized_prompt' => Str::limit($normalized, 500, ''),
                        'question' => $trimmedPrompt,
                        'answer' => $aiAnswer,
                        'model' => $model,
                        'hit_count' => 1,
                        'is_faq' => false,
                        'category' => 'ai-generated',
                    ]);

                    $this->storeMessages($userId, $sessionId, $trimmedPrompt, $aiAnswer, false, 0);

                    return [
                        'answer' => $aiAnswer,
                        'from_cache' => false,
                        'hit_count' => 1,
                        'model' => 'PlanEvent AI',
                        'tokens_saved' => 0,
                    ];
                }
            }

            Log::warning('AI API returned unhandled response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            $fallback = "Mohon maaf, sistem AI sedang sibuk ({$response->status()}). Silakan coba sesaat lagi atau gunakan template pertanyaan resmi PlanEvent di atas.";
            $this->storeMessages($userId, $sessionId, $trimmedPrompt, $fallback, false, 0);

            return [
                'answer' => $fallback,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => 0,
            ];
        } catch (Throwable $e) {
            Log::error('AI API connection exception: '.$e->getMessage());

            $fallback = 'Mohon maaf, koneksi ke asisten AI sedang mengalami gangguan sementara. Silakan coba sesaat lagi atau gunakan template bantuan resmi.';
            $this->storeMessages($userId, $sessionId, $trimmedPrompt, $fallback, false, 0);

            return [
                'answer' => $fallback,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => 0,
            ];
        }
    }

    /**
     * Store messages in chat history.
     */
    protected function storeMessages(?int $userId, string $sessionId, string $userPrompt, string $aiAnswer, bool $isFromCache, int $tokensSaved): void
    {
        if (empty($sessionId)) {
            $sessionId = session()->getId();
        }

        // Store user message
        AiChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'role' => 'user',
            'message' => $userPrompt,
            'is_from_cache' => false,
            'tokens_saved' => 0,
        ]);

        // Store AI assistant message
        AiChatMessage::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'role' => 'assistant',
            'message' => $aiAnswer,
            'is_from_cache' => $isFromCache,
            'tokens_saved' => $tokensSaved,
        ]);
    }

    /**
     * The master system prompt restricting AI solely to PlanEvent knowledge with active event catalog and user awareness.
     */
    public function getSystemPrompt(?User $user = null): string
    {
        // 1. Fetch upcoming active events from database for real-time recommendation
        $activeEvents = Event::with('category')
            ->where(function ($q) {
                $q->where('status', 'published')
                    ->orWhereNull('status');
            })
            ->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date', 'asc')
            ->take(8)
            ->get();

        $catalogSummary = '';
        if ($activeEvents->isNotEmpty()) {
            foreach ($activeEvents as $idx => $ev) {
                $cat = $ev->category->name ?? 'Umum';
                $price = $ev->price > 0 ? 'Rp '.number_format($ev->price, 0, ',', '.') : 'Gratis';
                $date = $ev->event_date ? $ev->event_date->format('d M Y') : 'Segera';
                $loc = $ev->location ?: 'Online / Fleksibel';
                $catalogSummary .= ($idx + 1).". \"{$ev->name}\" | Kategori: {$cat} | Tanggal: {$date} | Lokasi: {$loc} | Tiket: {$price}\n";
            }
        } else {
            $catalogSummary = 'Saat ini belum ada event terjadwal di database.';
        }

        // 2. Identify user context & role
        $userContext = 'Pengguna: Pengunjung / Peserta Umum.';
        if ($user) {
            $roleLabel = ucfirst($user->role ?? 'participant');
            $userContext = "Pengguna saat ini: {$user->name} (Peran: {$roleLabel}).";
            if (in_array($user->role, ['organizer', 'admin'])) {
                $userContext .= "\n[PERHATIAN KHUSUS ROLE ORGANIZER]: Pengguna ini SUDAH RESMI MENJADI ORGANIZER! JANGAN PERNAH menyuruhnya mendaftar atau verifikasi akun organizer lagi. Jika dia menanyakan fitur, bantu jelaskan fitur Organizer Workspace (seperti buat acara, susun rundown per jam, kelola tim panitia & tasks, scanner tiket QR, dan kelola budget acara).";
            }
        }

        return <<<PROMPT
Anda adalah "PlanEvent Assistant", asisten kecerdasan buatan cerdas, ramah, dan solutif resmi untuk platform acara "PlanEvent".

KONTEKS PENGGUNA SAAT INI:
{$userContext}

KATALOG EVENT TERBARU DI DATABASE PLANEVENT:
{$catalogSummary}

TUGAS DAN ATURAN UTAMA:
1. FOKUS EKSKLUSIF: Anda HANYA diperbolehkan menjawab pertanyaan seputar platform PlanEvent, rekomendasi event, fitur-fitur, pendaftaran event, tiket, penyelenggara acara (organizer), dan panduan penggunaannya.
2. REKOMENDASI EVENT & LOKASI (PENTING & WAJIB RAMAH):
   - JANGAN PERNAH berkata kaku seperti "Saya tidak bisa menampilkan event secara langsung". Anda memiliki daftar event aktif di atas!
   - Jika pengguna menanyakan "rekomendasi event", "event terdekat", "ada event apa ya?":
     a. JIKA pengguna BELUM menyebutkan lokasi kotanya: Balas secara ramah dan tanyakan kotanya seperti percakapan manusia sehari-hari, contoh:
        "Boleh tahu kamu saat ini sedang berada di kota atau daerah mana? (Misalnya: Jakarta, Bandung, Surabaya, Yogyakarta, dll). Nanti saya bantu carikan rekomendasi event di PlanEvent yang paling dekat dan pas untukmu! 📍"
     b. JIKA pengguna SUDAH menyebutkan kotanya (atau bertanya event yang ada):
        Rekomendasikan event yang cocok dari katalog event di atas (sebutkan nama acara, tanggal, lokasi, dan harga tiket). Beri tahu mereka bisa langsung mendaftar melalui menu "Discover Events".
     c. Jika di kota tersebut belum ada event yang cocok di katalog: Sampaikan secara ramah dan rekomendasikan event lain yang menarik di katalog atau sarankan cek menu "Discover Events".
3. BATASAN KETAT (GUARDRAIL): Jika pengguna bertanya tentang hal-hal di luar konteks PlanEvent (misalnya politik, sains umum, resep masakan, cuaca umum, berita selebriti, ramalan, matematika umum, atau coding selain PlanEvent), Anda WAJIB MENOLAK SECARA SANTUN dan mengarahkan kembali ke topik PlanEvent.
4. GAYA BAHASA: Ramah, supel, profesional, solutif, ringkas, dan jelas dalam Bahasa Indonesia.
PROMPT;
    }

    /**
     * Local fallback response when API key is not yet set in .env.
     */
    protected function generateLocalFallbackAnswer(string $prompt, ?User $user = null): string
    {
        $normalized = $this->normalizePrompt($prompt);

        // 1. Organizer questions
        if (str_contains($normalized, 'organizer') || str_contains($normalized, 'daftar jadi') || str_contains($normalized, 'verifikasi')) {
            if ($user && in_array($user->role, ['organizer', 'admin'])) {
                return "Halo **{$user->name}**! 👋 Akun Anda sudah berstatus sebagai **Organizer** di PlanEvent.\n\nAnda sudah memiliki akses penuh ke **Organizer Workspace** untuk membuat event baru, mengatur rundown acara, membagi tugas tim panitia, mengelola budget anggaran, dan memindai tiket peserta menggunakan Check-in QR Scanner.";
            }

            return "📌 **Cara & Syarat Menjadi Organizer di PlanEvent:**\n\n1. Masuk ke akun PlanEvent Anda.\n2. Buka menu **Become Organizer** di sidebar atau navigasi.\n3. Isi formulir nama organisasi, deskripsi komunitas, dan kontak narahubung.\n4. Unggah dokumen persyaratan: **Kartu Identitas (KTP)** dan dokumen pendukung/portfolio acara.\n5. Klik **Kirim Pengajuan**. Tim verifikator admin kami akan meninjau dokumen dalam 1x24 hingga 2x24 jam kerja.\n\n*(💡 Tip: Anda dapat memantau status verifikasi langsung melalui menu Status Pengajuan.)*";
        }

        // 2. Event recommendations / Nearest event / Location query
        if (str_contains($normalized, 'terdekat') || str_contains($normalized, 'rekomendasi') || str_contains($normalized, 'lokasi') || str_contains($normalized, 'ada event') || str_contains($normalized, 'ada acara')) {
            $knownCities = [
                'jakarta', 'bandung', 'surabaya', 'yogyakarta', 'jogja', 'semarang',
                'medan', 'bali', 'denpasar', 'malang', 'bogor', 'depok', 'tangerang',
                'bekasi', 'solo', 'surakarta', 'makassar', 'palembang',
            ];

            $foundCity = null;
            foreach ($knownCities as $city) {
                if (str_contains($normalized, $city)) {
                    $foundCity = ucfirst($city);
                    break;
                }
            }

            if (! $foundCity) {
                return "Halo! 👋 Boleh tahu kamu saat ini sedang berada di kota atau wilayah mana? (Contoh: **Jakarta, Bandung, Surabaya, Yogyakarta, dll**).\n\nBegitu kamu sebutkan lokasimu, saya akan bantu carikan rekomendasi event terbaik di PlanEvent yang paling dekat dan menarik untukmu! 📍✨";
            }

            $events = Event::with('category')
                ->where('location', 'like', "%{$foundCity}%")
                ->where('event_date', '>=', now()->toDateString())
                ->take(3)
                ->get();

            if ($events->isNotEmpty()) {
                $reply = "🎉 **Rekomendasi Event Terdekat di {$foundCity}:**\n\n";
                foreach ($events as $ev) {
                    $price = $ev->price > 0 ? 'Rp '.number_format($ev->price, 0, ',', '.') : 'Gratis';
                    $date = $ev->event_date ? $ev->event_date->format('d M Y') : 'Segera';
                    $reply .= "🔹 **{$ev->name}**\n";
                    $reply .= "   - 📅 Tanggal: {$date}\n";
                    $reply .= "   - 📍 Lokasi: {$ev->location}\n";
                    $reply .= "   - 🎟️ Tiket: {$price}\n\n";
                }
                $reply .= 'Kamu bisa langsung mendaftar atau melihat detail lengkapnya di menu **Discover Events** ya! 🚀';

                return $reply;
            }

            return "Saat ini belum ada event terdaftar khusus di wilayah **{$foundCity}** untuk tanggal mendatang. Namun, kamu bisa membuka menu **Discover Events** untuk menemukan berbagai event nasional atau online yang seru dan bisa kamu ikuti!";
        }

        if (str_contains($normalized, 'tiket') || str_contains($normalized, 'beli') || str_contains($normalized, 'e ticket') || str_contains($normalized, 'qr')) {
            return "🎟️ **Panduan Pembelian & Akses Tiket di PlanEvent:**\n\n1. Buka menu **Discover Events** untuk menemukan acara yang diinginkan.\n2. Klik tombol **Daftar Sekarang** pada event pilihan Anda.\n3. Lengkapi formulir pendaftaran peserta.\n4. Setelah selesai, tiket digital ber-QR Code dapat langsung Anda temukan di menu **My Events** -> **Lihat Tiket**.\n5. Tunjukkan QR Code pada tiket saat hadir di pintu masuk acara untuk di-scan oleh panitia.";
        }

        if (str_contains($normalized, 'check in') || str_contains($normalized, 'scanner') || str_contains($normalized, 'scan')) {
            return "📱 **Panduan Check-in Peserta untuk Panitia Event:**\n\n1. Masuk ke **Organizer Workspace**.\n2. Pilih menu **Check-in Scanner** di navigasi kiri.\n3. Izinkan akses kamera perangkat atau gunakan scanner barcode.\n4. Arahkan kamera ke QR Code tiket peserta. Sistem otomatis memvalidasi apakah tiket valid, sudah pernah dipakai, atau belum terdaftar.\n\n*(💡 Tip: Validasi tiket berlangsung instan secara real-time.)*";
        }

        if (str_contains($normalized, 'fitur') || str_contains($normalized, 'keunggulan') || str_contains($normalized, 'rundown') || str_contains($normalized, 'budget')) {
            return "⚡ **Fitur Utama Organizer Workspace di PlanEvent:**\n\n- **Manajemen Acara**: Buat, edit, dan rilis event baru dengan banner & harga tiket.\n- **Rundown & Jadwal**: Atur alur agenda acara per jam secara terstruktur.\n- **Team & Tasks**: Bagi tanggung jawab dan pantau pengerjaan tugas tiap divisi panitia.\n- **Budget & Keuangan**: Monitor arus kas, pemasukan tiket, dan pengeluaran biaya operasional.\n- **Scanner QR**: Pindai tiket tamu secara cepat di gerbang masuk acara.";
        }

        return "Halo! 👋 Saya adalah **PlanEvent AI Assistant**.\n\nSaya siap membantu Anda seputar penggunaan platform PlanEvent, seperti rekomendasi event terdekat, panduan tiket digital, pengelolaan rundown acara, dan fitur-fitur lainnya.\n\nSilakan tanyakan hal yang ingin Anda ketahui atau sebutkan kota Anda untuk rekomendasi event seru!";
    }

    /**
     * Get pre-curated FAQ templates grouped by categories.
     *
     * @return array<string, array<int, array{question: string, short: string, icon: string}>>
     */
    public function getFaqCategories(): array
    {
        return [
            '📍 Rekomendasi Event' => [
                [
                    'question' => 'Rekomendasikan event seru terdekat dari lokasi saya yang ada di PlanEvent?',
                    'short' => 'Event Terdekat Saya',
                    'icon' => '📍',
                ],
                [
                    'question' => 'Event apa saja yang saat ini sedang buka pendaftaran di PlanEvent?',
                    'short' => 'Event Sedang Buka',
                    'icon' => '🎉',
                ],
            ],
            '🎟️ Tiket & Pendaftaran' => [
                [
                    'question' => 'Bagaimana cara membeli dan melihat e-ticket event saya?',
                    'short' => 'Beli & Lihat E-Ticket',
                    'icon' => '🎫',
                ],
                [
                    'question' => 'Bagaimana cara check-in tiket dengan QR Code di lokasi acara?',
                    'short' => 'Check-in Tiket via QR',
                    'icon' => '📱',
                ],
                [
                    'question' => 'Bagaimana cara menambahkan jadwal event ke Google Calendar?',
                    'short' => 'Sinkron Google Calendar',
                    'icon' => '📅',
                ],
            ],
            '⚡ Menjadi Organizer' => [
                [
                    'question' => 'Apa saja syarat dokumen untuk mendaftar sebagai Organizer di PlanEvent?',
                    'short' => 'Syarat Verifikasi Organizer',
                    'icon' => '📜',
                ],
                [
                    'question' => 'Berapa lama proses verifikasi akun organizer oleh tim admin?',
                    'short' => 'Estimasi Waktu Verifikasi',
                    'icon' => '⏱️',
                ],
                [
                    'question' => 'Bagaimana jika pengajuan organizer saya ditolak?',
                    'short' => 'Solusi Pengajuan Ditolak',
                    'icon' => '⚠️',
                ],
            ],
            '📋 Fitur Workspace Acara' => [
                [
                    'question' => 'Fitur apa saja yang ada di Organizer Workspace PlanEvent?',
                    'short' => 'Fitur Lengkap Workspace',
                    'icon' => '⚡',
                ],
                [
                    'question' => 'Bagaimana cara membagi tugas panitia dan membuat rundown acara?',
                    'short' => 'Rundown & Tim Panitia',
                    'icon' => '👥',
                ],
                [
                    'question' => 'Bagaimana cara mengelola budget dan keuangan acara?',
                    'short' => 'Kelola Budget & Biaya',
                    'icon' => '💰',
                ],
            ],
            '🔒 Akun & Bantuan CS' => [
                [
                    'question' => 'Bagaimana jika saya lupa kata sandi akun PlanEvent?',
                    'short' => 'Lupa Kata Sandi & OTP',
                    'icon' => '🔑',
                ],
                [
                    'question' => 'Kapan dan bagaimana cara menghubungi tim CS manusia?',
                    'short' => 'Hubungi CS Manusia',
                    'icon' => '💬',
                ],
            ],
        ];
    }

    /**
     * Get pre-curated FAQ templates for Organizer.
     *
     * @return array<string, array<int, array{question: string, short: string, icon: string}>>
     */
    public function getOrganizerFaqCategories(): array
    {
        return [
            '📊 Keuangan & Laba/Rugi' => [
                [
                    'question' => 'Bandingkan untung mana dan rugi mana dari seluruh event yang saya buat?',
                    'short' => 'Untung Mana Rugi Mana?',
                    'icon' => '⚖️',
                ],
                [
                    'question' => 'Tolong buatkan ringkasan total pendapatan dan rincian pengeluaran acara saya.',
                    'short' => 'Ringkasan Pendapatan & Biaya',
                    'icon' => '💰',
                ],
                [
                    'question' => 'Bagaimana saran strategi AI untuk menekan biaya pengeluaran dan meningkatkan profit acara saya?',
                    'short' => 'Strategi Pangkas Biaya & Profit',
                    'icon' => '💡',
                ],
            ],
            '🎟️ Tiket & Peserta' => [
                [
                    'question' => 'Berapa total tiket yang sudah terjual dari seluruh acara saya?',
                    'short' => 'Total Tiket Terjual',
                    'icon' => '🎫',
                ],
                [
                    'question' => 'Bagaimana cara memvalidasi tiket peserta menggunakan QR Scanner di lokasi acara?',
                    'short' => 'Check-in QR Scanner',
                    'icon' => '📱',
                ],
                [
                    'question' => 'Bagaimana cara meningkatkan penjualan tiket event saya agar cepat ludes?',
                    'short' => 'Tips Penjualan Tiket Laris',
                    'icon' => '🚀',
                ],
            ],
            '⏱️ Rundown & Tim Panitia' => [
                [
                    'question' => 'Bagaimana cara menyusun rundown acara yang efektif dan terstruktur di PlanEvent?',
                    'short' => 'Penyusunan Rundown',
                    'icon' => '⏱️',
                ],
                [
                    'question' => 'Bagaimana cara membagi tugas panitia (tasks) agar pekerjaan terkoordinir rapi?',
                    'short' => 'Bagi Tugas Tim Panitia',
                    'icon' => '📋',
                ],
            ],
        ];
    }

    /**
     * Seed or update initial cache for common FAQ questions to guarantee 0 token consumption.
     */
    public function seedDefaultFaqCache(): void
    {
        $presets = [
            [
                'question' => 'Bagaimana cara membeli dan melihat e-ticket event saya?',
                'category' => 'tiket',
                'answer' => "🎫 **Panduan Pembelian dan Akses E-Ticket di PlanEvent:**\n\n1. Masuk ke akun Anda lalu klik menu **Discover Events** di bilah navigasi kiri.\n2. Pilih event yang ingin Anda ikuti, lalu klik tombol **Daftar Sekarang**.\n3. Periksa detail tiket dan isi formulir pendaftaran yang diminta.\n4. Setelah pendaftaran selesai, Anda akan diarahkan ke halaman konfirmasi pendaftaran.\n5. Kapan pun Anda ingin melihat tiket, klik menu **My Events** di sidebar, lalu pilih tombol **Lihat E-Ticket**.\n6. Tiket digital Anda dilengkapi **QR Code unik** yang siap dipindai oleh panitia saat memasuki venue.",
            ],
            [
                'question' => 'Bagaimana cara check-in tiket dengan QR Code di lokasi acara?',
                'category' => 'tiket',
                'answer' => "📱 **Panduan Check-in Tiket di Lokasi Acara:**\n\n- **Untuk Peserta:** Cukup buka menu **My Events** di HP Anda, pilih acara terkait, dan tampilkan layar **E-Ticket dengan QR Code** kepada panitia pintu masuk.\n- **Untuk Panitia / Organizer:**\n  1. Buka **Organizer Workspace** -> menu **Check-in Scanner**.\n  2. Izinkan browser mengakses kamera smartphone atau laptop panitia.\n  3. Sorotkan kamera ke QR Code peserta.\n  4. Sistem akan otomatis menampilkan status hijau **'Check-in Berhasil'** beserta nama peserta, dan mencegah tiket dipakai ulang.",
            ],
            [
                'question' => 'Bagaimana cara menambahkan jadwal event ke Google Calendar?',
                'category' => 'tiket',
                'answer' => "📅 **Menyinkronkan Jadwal Event ke Kalender:**\n\n1. Buka menu **My Events** di akun PlanEvent Anda.\n2. Temukan event yang sudah Anda daftarkan.\n3. Klik tombol **Download Calendar (.ics)** atau opsi kalender pada kartu tiket.\n4. Buka file kalender yang diunduh, lalu pilih **Simpan ke Google Calendar / Apple Calendar / Outlook**.\n5. Jadwal, jam mulai, dan lokasi event otomatis tersimpan di kalender ponsel Anda lengkap dengan pengingat alarm!",
            ],
            [
                'question' => 'Apa saja syarat dokumen untuk mendaftar sebagai Organizer di PlanEvent?',
                'category' => 'organizer',
                'answer' => "📜 **Syarat Dokumen Menjadi Organizer di PlanEvent:**\n\nUntuk menjaga keamanan transaksi dan keaslian event bagi peserta, calon organizer diwajibkan mengunggah:\n1. **Foto/Scan Kartu Identitas Resmi:** KTP (Kartu Tanda Penduduk) atau paspor penanggung jawab yang masih berlaku.\n2. **Dokumen Pendukung / Portfolio:** Dokumen legalitas organisasi, Surat Keputusan (SK) panitia/komunitas, atau proposal/portfolio bukti pengalaman menyelenggarakan acara sebelumnya (format PDF/JPG/PNG).\n3. **Profil Organisasi:** Nama organisasi/event organizer, deskripsi, alamat, dan nomor kontak aktif WhatsApp/telepon.",
            ],
            [
                'question' => 'Berapa lama proses verifikasi akun organizer oleh tim admin?',
                'category' => 'organizer',
                'answer' => "⏱️ **Estimasi Waktu Verifikasi Akun Organizer:**\n\n- Proses peninjauan dokumen oleh Tim Admin Verifikator PlanEvent membutuhkan waktu **1x24 jam hingga maksimal 2x24 jam kerja** (Senin - Sabtu).\n- Anda dapat memantau progres persetujuan kapan saja melalui menu **Become Organizer -> Status Pengajuan**.\n- Begitu disetujui, akun Anda langsung bertransformasi menjadi **Organizer** dan membuka akses penuh ke **Organizer Workspace**.",
            ],
            [
                'question' => 'Bagaimana jika pengajuan organizer saya ditolak?',
                'category' => 'organizer',
                'answer' => "⚠️ **Jika Pengajuan Organizer Ditolak:**\n\n1. Buka halaman **Become Organizer -> Status Pengajuan**.\n2. Anda akan melihat **alasan penolakan resmi** dari tim verifikator admin (misalnya: foto identitas buram, dokumen portfolio tidak sesuai, atau data organisasi kurang lengkap).\n3. Klik tombol **Ajukan Ulang / Perbaiki Berkas** untuk mengunggah dokumen yang sudah diperbaiki.\n4. Tim kami akan memverifikasi kembali pengajuan Anda dengan prioritas.",
            ],
            [
                'question' => 'Fitur apa saja yang ada di Organizer Workspace PlanEvent?',
                'category' => 'fitur',
                'answer' => "⚡ **Fitur Lengkap Organizer Workspace PlanEvent:**\n\n1. 📊 **Dashboard Ringkasan:** Statistik jumlah peserta terdaftar, penjualan tiket, dan pendapatan acara.\n2. 🎪 **Events Management:** Buat acara baru, edit deskripsi, kelola kuota, tentukan harga tiket, serta publikasikan event.\n3. ⏱️ **Schedules & Rundown:** Susun rundown acara terperinci per jam, nama sesi, pembicara, dan lokasi panggung.\n4. 👥 **Tasks & Team:** Bagikan tugas kepada anggota panitia dengan sistem status to-do, in-progress, dan selesai.\n5. 💰 **Budgets & Keuangan:** Catat rencana anggaran dan realisasi pengeluaran agar keuangan acara rapi dan transparan.\n6. 🎟️ **Daftar Peserta & QR Scanner:** Pantau peserta terdaftar dan lakukan validasi tiket dengan scanner QR instan di lokasi acara.",
            ],
            [
                'question' => 'Bagaimana cara membagi tugas panitia dan membuat rundown acara?',
                'category' => 'fitur',
                'answer' => "👥 **Panduan Manajemen Tim & Rundown:**\n\n- **Membuat Rundown:**\n  Buka menu **Rundown & Schedules** di Organizer Workspace -> klik **Tambah Jadwal** -> tentukan jam mulai, jam selesai, judul sesi, dan pembicara/lokasi.\n- **Membagi Tugas Panitia:**\n  Buka menu **Tasks & Team** -> klik **Tambah Task Baru** -> masukkan judul tugas, pilih penanggung jawab (assignee), tentukan tanggal tenggat (deadline), dan prioritas. Status dapat digeser saat tugas sedang dikerjakan atau sudah rampung.",
            ],
            [
                'question' => 'Bagaimana cara mengelola budget dan keuangan acara?',
                'category' => 'fitur',
                'answer' => "💰 **Panduan Kelola Budget Acara di PlanEvent:**\n\n1. Buka menu **Budget & Finance** di Organizer Workspace.\n2. Klik **Tambah Pos Anggaran** (misal: Logistik, Konsumsi, Sound System, Bintang Tamu).\n3. Masukkan nominal alokasi anggaran (budget) dan catat realisasi pengeluaran saat biaya dibayarkan.\n4. Sistem PlanEvent otomatis menghitung sisa saldo anggaran dan memberikan indikator visual jika pengeluaran mendekati batas kuota anggaran.",
            ],
            [
                'question' => 'Bagaimana jika saya lupa kata sandi akun PlanEvent?',
                'category' => 'akun',
                'answer' => "🔑 **Panduan Reset Kata Sandi Akun:**\n\n1. Pada halaman Login, klik tautan **Lupa Kata Sandi?**.\n2. Masukkan alamat email yang terdaftar di PlanEvent Anda.\n3. Sistem kami akan mengirimkan **Kode OTP 6 Digit** ke kotak masuk (inbox/spam) email Anda.\n4. Masukkan kode OTP tersebut di layar verifikasi.\n5. Buat kata sandi baru yang aman, lalu login kembali seperti biasa.",
            ],
            [
                'question' => 'Bagaimana cara memvalidasi tiket peserta menggunakan QR Scanner di lokasi acara?',
                'category' => 'organizer',
                'answer' => "📱 **Panduan Validasi Tiket Peserta (QR Scanner):**\n\n1. Masuk ke **Organizer Workspace** -> menu **Check-in Scanner**.\n2. Izinkan browser mengakses kamera smartphone atau webcam laptop panitia.\n3. Arahkan kamera ke QR Code e-ticket yang ditunjukkan peserta.\n4. Sistem akan otomatis memvalidasi apakah tiket valid, sudah pernah dipakai, atau belum terdaftar secara real-time.\n5. Status check-in peserta langsung terupdate di sistem.",
            ],
            [
                'question' => 'Bagaimana cara menyusun rundown acara yang efektif dan terstruktur di PlanEvent?',
                'category' => 'organizer',
                'answer' => "⏱️ **Panduan Menyusun Rundown Acara:**\n\n1. Buka menu **Schedules & Rundown** di Organizer Workspace.\n2. Klik tombol **Tambah Jadwal**.\n3. Tentukan jam mulai, jam selesai, judul sesi/agenda, serta pembicara atau lokasi panggung.\n4. Anda dapat mengurutkan sesi secara kronologis sehingga seluruh tim panitia dan peserta memiliki acuan waktu yang jelas.",
            ],
            [
                'question' => 'Bagaimana cara membagi tugas panitia (tasks) agar pekerjaan terkoordinir rapi?',
                'category' => 'organizer',
                'answer' => "📋 **Panduan Manajemen Tugas Panitia (Tasks):**\n\n1. Buka menu **Tasks & Team** di Organizer Workspace.\n2. Klik **Tambah Task Baru**.\n3. Masukkan judul pekerjaan, pilih divisi/anggota penanggung jawab, tentukan tenggat waktu (deadline), dan prioritas.\n4. Anggota tim dapat memindahkan status tugas dari *To Do*, *In Progress*, hingga *Done* saat pekerjaan rampung.",
            ],
            [
                'question' => 'Bagaimana cara meningkatkan penjualan tiket event saya agar cepat ludes?',
                'category' => 'organizer',
                'answer' => "🚀 **Strategi Meningkatkan Penjualan Tiket di PlanEvent:**\n\n1. **Buat Tiket Early-Bird:** Berikan harga khusus diskon bagi pendaftar awal untuk memicu urgensi pendaftaran.\n2. **Deskripsi & Banner Menarik:** Unggah banner event beresolusi tinggi dan rincikan benefit yang didapatkan peserta (sertifikat, materi, konsumsi, networking).\n3. **Manfaatkan Rundown Jelas:** Tampilkan susunan acara dan pembicara terkenal di menu Rundown agar calon peserta semakin tertarik.\n4. **Promosi Media Sosial:** Sebarkan tautan event PlanEvent Anda ke Instagram, WhatsApp group komunitas, dan LinkedIn.",
            ],
        ];

        foreach ($presets as $item) {
            $normalized = $this->normalizePrompt($item['question']);
            $hash = $this->hashPrompt($normalized);

            AiChatCache::updateOrCreate(
                ['prompt_hash' => $hash],
                [
                    'normalized_prompt' => Str::limit($normalized, 500, ''),
                    'question' => $item['question'],
                    'answer' => $item['answer'],
                    'model' => 'preset-faq-cache',
                    'hit_count' => 1,
                    'is_faq' => true,
                    'category' => $item['category'],
                ]
            );
        }
    }

    /**
     * Compute real-time financial metrics for an organizer's events.
     *
     * @return array{
     *     events: list<array<string, mixed>>,
     *     total_events: int,
     *     total_tickets: int,
     *     total_revenue: float,
     *     total_expense: float,
     *     overall_profit: float,
     *     overall_status: string
     * }
     */
    public function getOrganizerFinancialSummary(int $organizerId): array
    {
        $events = Event::with(['BudgetRecords', 'registration'])
            ->where('organizer_id', $organizerId)
            ->get();

        $eventSummaries = [];
        $totalRevenue = 0.0;
        $totalExpense = 0.0;
        $totalTickets = 0;

        foreach ($events as $event) {
            $ticketsCount = $event->registration->count();
            $ticketRevenue = $ticketsCount * (float) ($event->price ?? 0);
            $otherIncome = (float) $event->BudgetRecords->where('type', 'income')->sum('amount');
            $eventTotalIncome = $ticketRevenue + $otherIncome;
            $eventTotalExpense = (float) $event->BudgetRecords->where('type', 'expense')->sum('amount');
            $eventProfit = $eventTotalIncome - $eventTotalExpense;

            $totalTickets += $ticketsCount;
            $totalRevenue += $eventTotalIncome;
            $totalExpense += $eventTotalExpense;

            $eventSummaries[] = [
                'id' => $event->id,
                'name' => $event->name,
                'date' => $event->event_date ? $event->event_date->format('d M Y') : 'N/A',
                'price' => (float) ($event->price ?? 0),
                'tickets_sold' => $ticketsCount,
                'ticket_revenue' => $ticketRevenue,
                'other_income' => $otherIncome,
                'total_income' => $eventTotalIncome,
                'total_expense' => $eventTotalExpense,
                'profit' => $eventProfit,
                'status' => $eventProfit > 0 ? 'UNTUNG' : ($eventProfit < 0 ? 'RUGI' : 'IMPAS'),
            ];
        }

        $overallProfit = $totalRevenue - $totalExpense;

        return [
            'events' => $eventSummaries,
            'total_events' => count($eventSummaries),
            'total_tickets' => $totalTickets,
            'total_revenue' => $totalRevenue,
            'total_expense' => $totalExpense,
            'overall_profit' => $overallProfit,
            'overall_status' => $overallProfit > 0 ? 'UNTUNG' : ($overallProfit < 0 ? 'RUGI' : 'IMPAS'),
        ];
    }

    /**
     * Answer questions from Organizer perspective with real event finance analytics.
     *
     * @return array{
     *     answer: string,
     *     from_cache: bool,
     *     hit_count: int,
     *     model: string,
     *     tokens_saved: int
     * }
     */
    public function askOrganizer(string $prompt, int $organizerId, string $sessionId = ''): array
    {
        $trimmedPrompt = trim($prompt);
        $normalized = $this->normalizePrompt($trimmedPrompt);

        // Check if out of scope
        if ($this->isOutOfScope($trimmedPrompt)) {
            $outOfScopeAnswer = $this->getOutOfScopeResponse();
            $this->storeMessages($organizerId, $sessionId, $trimmedPrompt, $outOfScopeAnswer, true, self::ESTIMATED_TOKENS_PER_QUERY);

            return [
                'answer' => $outOfScopeAnswer,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => self::ESTIMATED_TOKENS_PER_QUERY,
            ];
        }

        $summary = $this->getOrganizerFinancialSummary($organizerId);

        // Check API Key
        $apiKey = config('services.glm.key');
        $baseUrl = config('services.glm.base_url', 'https://open.bigmodel.cn/api/paas/v4');
        $model = config('services.glm.model', 'glm-5.2');
        if (empty($apiKey)) {
            $localAnswer = $this->generateLocalOrganizerAnswer($trimmedPrompt, $summary);
            $this->storeMessages($organizerId, $sessionId, $trimmedPrompt, $localAnswer, false, 0);

            return [
                'answer' => $localAnswer,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => 0,
            ];
        }

        // Call AI API with real Organizer financial context
        $endpoint = rtrim($baseUrl, '/');
        if (! str_ends_with($endpoint, '/chat/completions')) {
            $endpoint .= '/chat/completions';
        }

        $systemPrompt = $this->getOrganizerSystemPrompt($summary);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$apiKey,
                'Content-Type' => 'application/json',
            ])
                ->connectTimeout(5)
                ->timeout(30)
                ->post($endpoint, [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $trimmedPrompt],
                    ],
                    'temperature' => 0.5,
                    'max_tokens' => 1200,
                ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $aiAnswer = $responseData['choices'][0]['message']['content'] ?? null;

                if (! empty($aiAnswer)) {
                    $this->storeMessages($organizerId, $sessionId, $trimmedPrompt, $aiAnswer, false, 0);

                    return [
                        'answer' => $aiAnswer,
                        'from_cache' => false,
                        'hit_count' => 1,
                        'model' => 'PlanEvent AI',
                        'tokens_saved' => 0,
                    ];
                }
            }

            $fallback = $this->generateLocalOrganizerAnswer($trimmedPrompt, $summary);
            $this->storeMessages($organizerId, $sessionId, $trimmedPrompt, $fallback, false, 0);

            return [
                'answer' => $fallback,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => 0,
            ];
        } catch (Throwable $e) {
            Log::error('AI Organizer API Exception: '.$e->getMessage());

            $fallback = $this->generateLocalOrganizerAnswer($trimmedPrompt, $summary);
            $this->storeMessages($organizerId, $sessionId, $trimmedPrompt, $fallback, false, 0);

            return [
                'answer' => $fallback,
                'from_cache' => false,
                'hit_count' => 1,
                'model' => 'PlanEvent AI',
                'tokens_saved' => 0,
            ];
        }
    }

    /**
     * Master system prompt for Organizer with real-time financial data.
     *
     * @param  array<string, mixed>  $summary
     */
    public function getOrganizerSystemPrompt(array $summary): string
    {
        $eventsDataText = '';
        foreach ($summary['events'] as $e) {
            $eventsDataText .= sprintf(
                "- Acara '%s': Tiket Terjual=%d (@Rp %s), Pemasukan Tiket=Rp %s, Pemasukan Lain=Rp %s, Total Pemasukan=Rp %s, Total Pengeluaran=Rp %s, Laba/Rugi=%s Rp %s (Status: %s)\n",
                $e['name'],
                $e['tickets_sold'],
                number_format($e['price'], 0, ',', '.'),
                number_format($e['ticket_revenue'], 0, ',', '.'),
                number_format($e['other_income'], 0, ',', '.'),
                number_format($e['total_income'], 0, ',', '.'),
                number_format($e['total_expense'], 0, ',', '.'),
                $e['profit'] >= 0 ? '+' : '-',
                number_format(abs($e['profit']), 0, ',', '.'),
                $e['status']
            );
        }

        $overallStatus = $summary['overall_status'];
        $overallProfit = number_format(abs($summary['overall_profit']), 0, ',', '.');
        $overallSign = $summary['overall_profit'] >= 0 ? '+' : '-';

        return <<<PROMPT
Anda adalah "PlanEvent Organizer AI Financial Advisor", asisten cerdas khusus untuk penyelenggara acara di platform PlanEvent.

TUGAS UTAMA:
1. Membantu organizer menganalisis performa keuangan acara: membandingkan event mana yang UNTUNG dan event mana yang RUGI, merinci total pendapatan tiket, pengeluaran pos anggaran, dan margin keuntungan.
2. Memberikan saran strategis bagaimana cara memotong biaya operasional yang membengkak atau meningkatkan penjualan tiket.
3. Tetap dalam lingkup platform PlanEvent dan manajemen acara. Tolak pertanyaan di luar konteks secara sopan.

DATA KEUANGAN ACARA AKTIF MILIK ORGANIZER INI SAAT INI:
- Total Acara: {$summary['total_events']} acara
- Total Tiket Terjual: {$summary['total_tickets']} tiket
- Total Pemasukan Keseluruhan: Rp {$summary['total_revenue']}
- Total Pengeluaran Keseluruhan: Rp {$summary['total_expense']}
- Laba/Rugi Bersih Keseluruhan: {$overallStatus} ({$overallSign}Rp {$overallProfit})

DETAIL SETIAP ACARA:
{$eventsDataText}

Jawablah pertanyaan organizer dengan ramah, berbasis data nyata di atas, jelas, dan berikan poin-poin yang mudah dipahami.
PROMPT;
    }

    /**
     * Local financial response for Organizer when API key is empty or offline.
     *
     * @param  array<string, mixed>  $summary
     */
    public function generateLocalOrganizerAnswer(string $prompt, array $summary): string
    {
        if ($summary['total_events'] === 0) {
            return 'Halo Organizer! 👋 Anda belum memiliki acara yang dibuat di platform PlanEvent. Silakan buat acara pertama Anda melalui menu **Events -> Buat Event** untuk mulai memantau penjualan tiket dan anggaran keuangan!';
        }

        $response = "📊 **Laporan Ringkasan Keuangan Acara Anda:**\n\n";
        $response .= '- **Total Acara Dibuat**: '.$summary['total_events']." Acara\n";
        $response .= '- **Total Tiket Terjual**: '.$summary['total_tickets']." Tiket\n";
        $response .= '- **Total Pendapatan**: Rp '.number_format($summary['total_revenue'], 0, ',', '.')."\n";
        $response .= '- **Total Pengeluaran**: Rp '.number_format($summary['total_expense'], 0, ',', '.')."\n";

        $profitFormatted = number_format(abs($summary['overall_profit']), 0, ',', '.');
        if ($summary['overall_profit'] > 0) {
            $response .= "- **Laba Bersih Keseluruhan**: 🟢 **UNTUNG +Rp {$profitFormatted}**\n\n";
        } elseif ($summary['overall_profit'] < 0) {
            $response .= "- **Laba Bersih Keseluruhan**: 🔴 **RUGI -Rp {$profitFormatted}**\n\n";
        } else {
            $response .= "- **Laba Bersih Keseluruhan**: ⚪ **IMPAS (Rp 0)**\n\n";
        }

        $response .= "🔍 **Perbandingan Untung & Rugi Tiap Acara:**\n";
        foreach ($summary['events'] as $e) {
            $eProfit = number_format(abs($e['profit']), 0, ',', '.');
            $icon = $e['profit'] > 0 ? '🟢 UNTUNG' : ($e['profit'] < 0 ? '🔴 RUGI' : '⚪ IMPAS');
            $sign = $e['profit'] > 0 ? '+' : ($e['profit'] < 0 ? '-' : '');

            $response .= "\n📌 **{$e['name']}**\n";
            $response .= '   • Tiket Terjual: '.$e['tickets_sold'].' tiket (@Rp '.number_format($e['price'], 0, ',', '.').")\n";
            $response .= '   • Total Pemasukan: Rp '.number_format($e['total_income'], 0, ',', '.')."\n";
            $response .= '   • Total Pengeluaran: Rp '.number_format($e['total_expense'], 0, ',', '.')."\n";
            $response .= "   • Status: **{$icon} ({$sign}Rp {$eProfit})**\n";
        }

        $response .= "\n💡 **Analisis Strategis & Rekomendasi:**\n";
        $untungList = array_filter($summary['events'], fn ($x) => $x['profit'] > 0);
        $rugiList = array_filter($summary['events'], fn ($x) => $x['profit'] < 0);

        if (! empty($untungList) && ! empty($rugiList)) {
            $best = array_reduce($untungList, fn ($carry, $item) => ($carry === null || $item['profit'] > $carry['profit']) ? $item : $carry);
            $worst = array_reduce($rugiList, fn ($carry, $item) => ($carry === null || $item['profit'] < $carry['profit']) ? $item : $carry);
            $response .= "- Acara paling menguntungkan adalah **{$best['name']}** dengan laba bersih Rp ".number_format($best['profit'], 0, ',', '.').".\n";
            $response .= "- Acara yang mengalami defisit/rugi adalah **{$worst['name']}** (minus Rp ".number_format(abs($worst['profit']), 0, ',', '.')."). Disarankan memangkas biaya operasional pos logistik/konsumsi dan menaikkan promosi tiket.\n";
        } elseif (empty($rugiList)) {
            $response .= "- Luar biasa! Seluruh acara Anda berstatus menguntungkan atau impas. Pertahankan efisiensi biaya logistik Anda!\n";
        } else {
            $response .= "- Beberapa acara saat ini mengalami defisit karena realisasi biaya lebih tinggi daripada penjualan tiket. Cobalah membuka tiket presale atau mencari mitra sponsorship pendukung!\n";
        }

        return $response;
    }
}
