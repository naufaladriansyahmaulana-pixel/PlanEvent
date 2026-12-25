<?php

namespace Database\Seeders;

use App\Models\BudgetCategory;
use App\Models\BudgetRecord;
use App\Models\Checkin;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventPass;
use App\Models\OrganizerRequests;
use App\Models\Registration;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Superadmin & Specialized Admins
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@planevent.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'zodiak6@gmail.com'],
            [
                'name' => 'zodiak6',
                'password' => Hash::make('fadlanganteng123'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'cs@planevent.com'],
            [
                'name' => 'CS Support Staff',
                'password' => Hash::make('password'),
                'role' => 'admin_cs',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'verifier@planevent.com'],
            [
                'name' => 'Organizer Verifier Staff',
                'password' => Hash::make('password'),
                'role' => 'admin_verifier',
                'email_verified_at' => now(),
            ]
        );

        // Legacy Admin for backwards compatibility
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Legacy',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'email_verified_at' => now(),
            ]
        );

        // Organizer
        $organizer = User::firstOrCreate(
            ['email' => 'organizer@example.com'],
            [
                'name' => 'Organizer',
                'password' => Hash::make('password'),
                'role' => 'organizer',
                'email_verified_at' => now(),
            ]
        );

        $eventCategories = collect([
            [
                'name' => 'Seminar',
                'description' => 'Kegiatan seminar dan pemaparan materi.',
            ],
            [
                'name' => 'Workshop',
                'description' => 'Kegiatan pelatihan dan praktik langsung.',
            ],
            [
                'name' => 'Conference',
                'description' => 'Kegiatan konferensi dengan beberapa sesi.',
            ],
            [
                'name' => 'Competition',
                'description' => 'Kegiatan perlombaan atau kompetisi.',
            ],
            [
                'name' => 'Festival',
                'description' => 'Kegiatan festival dan hiburan.',
            ],
        ])->map(fn ($category) => EventCategory::create($category));
        // Budget Categories
        $budgetCategories = collect([
            [
                'name' => 'Venue',
                'description' => 'Biaya yang berkaitan dengan tempat pelaksanaan event.',
            ],
            [
                'name' => 'Equipment',
                'description' => 'Biaya perlengkapan dan peralatan event.',
            ],
            [
                'name' => 'Consumption',
                'description' => 'Biaya makanan dan minuman.',
            ],
            [
                'name' => 'Promotion',
                'description' => 'Biaya promosi dan publikasi event.',
            ],
            [
                'name' => 'Transportation',
                'description' => 'Biaya transportasi yang berkaitan dengan event.',
            ],
        ])->map(fn ($category) => BudgetCategory::create($category));

        // Organizer Requests
        OrganizerRequests::create([
            'user_id' => $participants[0]->id,
            'status' => 'pending',
            'reason' => 'Saya ingin menjadi organizer untuk membuat dan mengelola event.',
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        OrganizerRequests::create([
            'user_id' => $participants[1]->id,
            'status' => 'approved',
            'reason' => 'Saya memiliki pengalaman dalam mengelola kegiatan dan ingin menjadi organizer.',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),

        ]);

        // Update user yang request-nya disetujui menjadi organizer
        $participants[1]->update([
            'role' => 'organizer',
        ]);

        // Events
        $events = collect([
            [
                'organizer_id' => $organizer->id,
                'category_id' => $eventCategories[0]->id,
                'name' => 'Laravel Web Development Seminar',
                'event_date' => now()->addDays(30)->format('Y-m-d'),
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'location' => 'Auditorium Kampus Unsika, Karawang',
                'description' => 'Seminar mengenai pengembangan aplikasi web menggunakan Laravel.',
                'status' => 'published',
            ],
            [
                'organizer_id' => $organizer->id,
                'category_id' => $eventCategories[1]->id,
                'name' => 'Laravel Workshop',
                'event_date' => now()->addDays(45)->format('Y-m-d'),
                'start_time' => '09:00:00',
                'end_time' => '16:00:00',
                'location' => 'Lab Komputer UBP, Karawang',
                'description' => 'Workshop praktik membangun aplikasi menggunakan Laravel.',
                'status' => 'draft',
            ],
            [
                'organizer_id' => $organizer->id,
                'category_id' => $eventCategories[2]->id,
                'name' => 'Technology Conference 2026',
                'event_date' => now()->addDays(60)->format('Y-m-d'),
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'location' => 'Resinda Grand Ballroom, Karawang Barat',
                'description' => 'Konferensi teknologi dengan berbagai pembicara dan sesi.',
                'status' => 'published',
            ],
        ])->map(fn ($event) => Event::create($event));

        // Tasks
        $tasks = collect([
            [
                'event_id' => $events[0]->id,
                'assigned_to' => $organizer->id,
                'title' => 'Menyiapkan materi seminar',
                'description' => 'Menyiapkan materi presentasi dan memastikan seluruh materi siap digunakan.',
                'deadline' => now()->addDays(20)->format('Y-m-d'),
                'status' => 'in_progress',
                'progress' => 50,
            ],
            [
                'event_id' => $events[0]->id,
                'assigned_to' => $participants[2]->id,
                'title' => 'Menyiapkan perlengkapan',
                'description' => 'Memastikan seluruh perlengkapan seminar tersedia dan berfungsi.',
                'deadline' => now()->addDays(25)->format('Y-m-d'),
                'status' => 'pending',
                'progress' => 0,
            ],
            [
                'event_id' => $events[1]->id,
                'assigned_to' => $participants[3]->id,
                'title' => 'Menyiapkan ruang workshop',
                'description' => 'Menyiapkan ruangan dan perangkat komputer untuk workshop.',
                'deadline' => now()->addDays(40)->format('Y-m-d'),
                'status' => 'completed',
                'progress' => 100,
            ],
            [
                'event_id' => $events[2]->id,
                'assigned_to' => $organizer->id,
                'title' => 'Menghubungi pembicara',
                'description' => 'Menghubungi dan melakukan konfirmasi kepada seluruh pembicara.',
                'deadline' => now()->addDays(50)->format('Y-m-d'),
                'status' => 'in_progress',
                'progress' => 75,
            ],
        ])->map(fn ($task) => Task::create($task));

        // Schedules
        $schedules = collect([
            [
                'event_id' => $events[0]->id,
                'title' => 'Registrasi Peserta',
                'schedule_date' => $events[0]->event_date,
                'start_time' => '08:00:00',
                'end_time' => '09:00:00',
                'location' => 'Lobby Auditorium',
                'description' => 'Proses registrasi dan penerimaan peserta seminar.',
            ],
            [
                'event_id' => $events[0]->id,
                'title' => 'Pembukaan Seminar',
                'schedule_date' => $events[0]->event_date,
                'start_time' => '09:00:00',
                'end_time' => '09:30:00',
                'location' => 'Auditorium Kampus',
                'description' => 'Pembukaan dan sambutan dari penyelenggara.',
            ],
            [
                'event_id' => $events[0]->id,
                'title' => 'Sesi Materi Laravel',
                'schedule_date' => $events[0]->event_date,
                'start_time' => '09:30:00',
                'end_time' => '11:30:00',
                'location' => 'Auditorium Kampus',
                'description' => 'Pemaparan materi mengenai pengembangan aplikasi menggunakan Laravel.',
            ],
            [
                'event_id' => $events[1]->id,
                'title' => 'Workshop Session',
                'schedule_date' => $events[1]->event_date,
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'location' => 'Lab Komputer',
                'description' => 'Sesi praktik workshop Laravel.',
            ],
            [
                'event_id' => $events[2]->id,
                'title' => 'Technology Keynote',
                'schedule_date' => $events[2]->event_date,
                'start_time' => '09:00:00',
                'end_time' => '10:30:00',
                'location' => 'Convention Hall',
                'description' => 'Sesi keynote dari pembicara utama conference.',
            ],
        ])->map(fn ($schedule) => Schedule::create($schedule));

        // Budget Records
        $budgetRecords = collect([
            [
                'event_id' => $events[0]->id,
                'category_id' => $budgetCategories[0]->id,
                'type' => 'expense',
                'transaction_name' => 'Sewa Auditorium',
                'amount' => 2500000,
                'description' => 'Biaya sewa auditorium untuk pelaksanaan seminar.',
                'transaction_date' => $events[0]->event_date,
            ],
            [
                'event_id' => $events[0]->id,
                'category_id' => $budgetCategories[2]->id,
                'type' => 'expense',
                'transaction_name' => 'Konsumsi Peserta',
                'amount' => 1500000,
                'description' => 'Biaya konsumsi untuk peserta dan panitia.',
                'transaction_date' => $events[0]->event_date,
            ],
            [
                'event_id' => $events[0]->id,
                'category_id' => $budgetCategories[3]->id,
                'type' => 'expense',
                'transaction_name' => 'Promosi Seminar',
                'amount' => 750000,
                'description' => 'Biaya promosi dan publikasi seminar.',
                'transaction_date' => now()->addDays(10)->format('Y-m-d'),
            ],
            [
                'event_id' => $events[0]->id,
                'category_id' => $budgetCategories[0]->id,
                'type' => 'income',
                'transaction_name' => 'Sponsor Utama',
                'amount' => 5000000,
                'description' => 'Pemasukan dari sponsor utama seminar.',
                'transaction_date' => now()->addDays(5)->format('Y-m-d'),
            ],
        ])->map(fn ($record) => BudgetRecord::create($record));

        // Registrations
        $registrations = collect([
            [
                'event_id' => $events[0]->id,
                'participant_id' => $participants[2]->id,
                'status' => 'confirmed',
                'registered_at' => now()->subDays(5),
            ],
            [
                'event_id' => $events[0]->id,
                'participant_id' => $participants[3]->id,
                'status' => 'confirmed',
                'registered_at' => now()->subDays(3),
            ],
            [
                'event_id' => $events[0]->id,
                'participant_id' => $participants[4]->id,
                'status' => 'pending',
                'registered_at' => now()->subDays(1),
            ],
            [
                'event_id' => $events[1]->id,
                'participant_id' => $participants[5]->id,
                'status' => 'confirmed',
                'registered_at' => now()->subDays(2),
            ],
            [
                'event_id' => $events[2]->id,
                'participant_id' => $participants[6]->id,
                'status' => 'confirmed',
                'registered_at' => now()->subDay(),
            ],
        ])->map(fn ($registration) => Registration::create($registration));

        // Event Passes
        $eventPasses = $registrations
            ->where('status', 'confirmed')
            ->map(function ($registration) {
                return EventPass::create([
                    'registration_id' => $registration->id,
                    'pass_code' => 'PASS-'.strtoupper(Str::random(10)),
                    'qr_token' => Str::uuid(),
                    'issued_at' => now(),
                ]);
            });

        // Checkins
        $eventPasses
            ->take(2)
            ->each(function ($eventPass) {
                Checkin::create([
                    'event_pass_id' => $eventPass->id,
                    'checked_in_at' => now(),
                    'checkin_status' => 'checked_in',
                ]);
            });

    }
}
