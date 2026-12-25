-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 25, 2026 at 02:49 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_planevent`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_logs`
--

CREATE TABLE `admin_activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_activity_logs`
--

INSERT INTO `admin_activity_logs` (`id`, `user_id`, `action`, `description`, `target_type`, `target_id`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(2, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-27 21:57:55', '2026-10-27 21:57:55'),
(3, 20, 'delete_admin', 'Superadmin zodiak6 menghapus akun admin: Super Administrator (superadmin@planevent.com) [Superadmin].', NULL, NULL, '127.0.0.1', 'Symfony', '2026-10-27 22:03:55', '2026-10-27 22:03:55'),
(4, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-27 22:19:37', '2026-10-27 22:19:37'),
(5, 20, 'update_admin', 'Superadmin zodiak6 memperbarui data/tugas admin Organizer Verifier Staff (naufal@gmail.com) dari [Admin Verifikasi Organizer] menjadi [Admin Verifikasi Organizer].', 'App\\Models\\User', 17, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-27 22:57:32', '2026-10-27 22:57:32'),
(6, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '116.197.128.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-27 23:16:38', '2026-10-27 23:16:38'),
(7, 20, 'force_reset_password', 'Superadmin zodiak6 mereset kata sandi secara paksa untuk admin Organizer Verifier Staff (naufal@gmail.com) [Admin Verifikasi Organizer].', 'App\\Models\\User', 17, '116.197.128.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-27 23:17:00', '2026-10-27 23:17:00'),
(8, 17, 'login', 'Admin Organizer Verifier Staff (Admin Verifikasi Organizer) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 17, '116.197.128.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-27 23:17:28', '2026-10-27 23:17:28'),
(10, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '116.197.128.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 00:14:08', '2026-10-28 00:14:08'),
(11, 20, 'update_admin', 'Superadmin zodiak6 memperbarui data/tugas admin CS Support Staff (daffa@gmail.com) dari [Admin CS Support] menjadi [Admin CS Support].', 'App\\Models\\User', 16, '116.197.128.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 00:15:31', '2026-10-28 00:15:31'),
(12, 16, 'login', 'Admin CS Support Staff (Admin CS Support) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 16, '116.197.128.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 00:16:47', '2026-10-28 00:16:47'),
(15, 16, 'login', 'Admin CS Support Staff (Admin CS Support) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 16, '116.197.128.153', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Mobile Safari/537.36', '2026-10-28 00:40:43', '2026-10-28 00:40:43'),
(17, 16, 'logout', 'Admin CS Support Staff keluar dari portal administrasi.', 'App\\Models\\User', 16, '116.197.128.153', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Mobile Safari/537.36', '2026-10-28 00:42:14', '2026-10-28 00:42:14'),
(18, 17, 'login', 'Admin Organizer Verifier Staff (Admin Verifikasi Organizer) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 17, '116.197.128.153', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/155.0.0.0 Mobile Safari/537.36', '2026-10-28 00:42:48', '2026-10-28 00:42:48'),
(23, 17, 'login', 'Admin Organizer Verifier Staff (Admin Verifikasi Organizer) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 17, '116.197.128.153', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-28 20:45:30', '2026-10-28 20:45:30'),
(24, 29, 'login', 'Admin Fadlan Umam Superadmin (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 29, '182.10.137.179', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-29 09:37:37', '2026-10-29 09:37:37'),
(25, 29, 'cancel_vip', 'Admin Fadlan Umam Superadmin membatalkan status VIP pengguna Fadlan Umam (fadlanumam08@gmail.com). Alasan: Dibatalkan karena bukti transfer/transaksi Midtrans tidak sah atau terindikasi fraud.', 'App\\Models\\User', 28, '182.10.137.179', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-29 09:38:13', '2026-10-29 09:38:13'),
(26, 29, 'cancel_vip', 'Admin Fadlan Umam Superadmin membatalkan status VIP pengguna Fadlan Umam (fadlanumam08@gmail.com). Alasan: Dibatalkan oleh administrator karena transaksi tidak sah/tidak valid.', 'App\\Models\\User', 28, '182.10.137.179', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-10-29 09:51:25', '2026-10-29 09:51:25'),
(27, 29, 'login', 'Admin Fadlan Umam Superadmin (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 29, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 01:41:08', '2026-11-04 01:41:08'),
(28, 29, 'login', 'Admin Fadlan Umam Superadmin (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 29, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 02:12:55', '2026-11-04 02:12:55'),
(29, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-16 15:38:01', '2026-11-16 15:38:01'),
(31, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 17:02:18', '2026-11-17 17:02:18'),
(32, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 17:12:43', '2026-11-17 17:12:43'),
(33, 20, 'approve_organizer', 'Admin zodiak6 menyetujui pengajuan organizer dari Naufal Adriansyah Maulana WO (naufaladriansyahmaulana07@gmail.com).', 'App\\Models\\OrganizerRequests', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 17:32:02', '2026-11-17 17:32:02'),
(34, 20, 'approve_event', 'Admin zodiak6 menyetujui penerbitan event \"event kampus\" milik Naufal Adriansyah Maulana WO.', 'App\\Models\\Event', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-17 17:55:23', '2026-11-17 17:55:23'),
(35, 20, 'login', 'Admin zodiak6 (Superadmin) berhasil masuk ke portal administrasi.', 'App\\Models\\User', 20, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 02:02:51', '2026-11-18 02:02:51'),
(36, 20, 'approve_event', 'Admin zodiak6 menyetujui penerbitan event \"Karawang Educataion Fair\" milik ghailan.', 'App\\Models\\Event', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 02:04:40', '2026-11-18 02:04:40'),
(37, 20, 'approve_event', 'Admin zodiak6 menyetujui penerbitan event \"Karawang Educataion Fair\" milik ghailan.', 'App\\Models\\Event', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-11-18 02:04:48', '2026-11-18 02:04:48');

-- --------------------------------------------------------

--
-- Table structure for table `ai_chat_caches`
--

CREATE TABLE `ai_chat_caches` (
  `id` bigint UNSIGNED NOT NULL,
  `prompt_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `normalized_prompt` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'glm-5.21',
  `hit_count` int UNSIGNED NOT NULL DEFAULT '1',
  `is_faq` tinyint(1) NOT NULL DEFAULT '0',
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ai_chat_caches`
--

INSERT INTO `ai_chat_caches` (`id`, `prompt_hash`, `normalized_prompt`, `question`, `answer`, `model`, `hit_count`, `is_faq`, `category`, `created_at`, `updated_at`) VALUES
(1, '9a24d612e87548964879b549e3b1e1ac39c07256ec64f03ed3ebe757dcf797c6', 'bagaimana cara membeli dan melihat e ticket event saya', 'Bagaimana cara membeli dan melihat e-ticket event saya?', '🎫 **Panduan Pembelian dan Akses E-Ticket di PlanEvent:**\n\n1. Masuk ke akun Anda lalu klik menu **Discover Events** di bilah navigasi kiri.\n2. Pilih event yang ingin Anda ikuti, lalu klik tombol **Daftar Sekarang**.\n3. Periksa detail tiket dan isi formulir pendaftaran yang diminta.\n4. Setelah pendaftaran selesai, Anda akan diarahkan ke halaman konfirmasi pendaftaran.\n5. Kapan pun Anda ingin melihat tiket, klik menu **My Events** di sidebar, lalu pilih tombol **Lihat E-Ticket**.\n6. Tiket digital Anda dilengkapi **QR Code unik** yang siap dipindai oleh panitia saat memasuki venue.', 'preset-faq-cache', 1, 1, 'tiket', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(2, 'e6a75bc21a923bea94b9cae55854b1ed7d33d85278b118d5cc7a71dda0682947', 'bagaimana cara check in tiket dengan qr code di lokasi acara', 'Bagaimana cara check-in tiket dengan QR Code di lokasi acara?', '📱 **Panduan Check-in Tiket di Lokasi Acara:**\n\n- **Untuk Peserta:** Cukup buka menu **My Events** di HP Anda, pilih acara terkait, dan tampilkan layar **E-Ticket dengan QR Code** kepada panitia pintu masuk.\n- **Untuk Panitia / Organizer:**\n  1. Buka **Organizer Workspace** -> menu **Check-in Scanner**.\n  2. Izinkan browser mengakses kamera smartphone atau laptop panitia.\n  3. Sorotkan kamera ke QR Code peserta.\n  4. Sistem akan otomatis menampilkan status hijau **\'Check-in Berhasil\'** beserta nama peserta, dan mencegah tiket dipakai ulang.', 'preset-faq-cache', 3, 1, 'tiket', '2026-10-28 04:42:16', '2026-11-10 05:59:28'),
(3, '5462d3fb8ccf8208c7f847452348406ea5e5b0f2f71bfa1f21a2e3e679ae994e', 'bagaimana cara menambahkan jadwal event ke google calendar', 'Bagaimana cara menambahkan jadwal event ke Google Calendar?', '📅 **Menyinkronkan Jadwal Event ke Kalender:**\n\n1. Buka menu **My Events** di akun PlanEvent Anda.\n2. Temukan event yang sudah Anda daftarkan.\n3. Klik tombol **Download Calendar (.ics)** atau opsi kalender pada kartu tiket.\n4. Buka file kalender yang diunduh, lalu pilih **Simpan ke Google Calendar / Apple Calendar / Outlook**.\n5. Jadwal, jam mulai, dan lokasi event otomatis tersimpan di kalender ponsel Anda lengkap dengan pengingat alarm!', 'preset-faq-cache', 1, 1, 'tiket', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(4, '3b58d6f60483771a1f0d63dcbebe6e23b8151ca1fd4aeb19931a7e47515e5296', 'apa saja syarat dokumen untuk mendaftar sebagai organizer di planevent', 'Apa saja syarat dokumen untuk mendaftar sebagai Organizer di PlanEvent?', '📜 **Syarat Dokumen Menjadi Organizer di PlanEvent:**\n\nUntuk menjaga keamanan transaksi dan keaslian event bagi peserta, calon organizer diwajibkan mengunggah:\n1. **Foto/Scan Kartu Identitas Resmi:** KTP (Kartu Tanda Penduduk) atau paspor penanggung jawab yang masih berlaku.\n2. **Dokumen Pendukung / Portfolio:** Dokumen legalitas organisasi, Surat Keputusan (SK) panitia/komunitas, atau proposal/portfolio bukti pengalaman menyelenggarakan acara sebelumnya (format PDF/JPG/PNG).\n3. **Profil Organisasi:** Nama organisasi/event organizer, deskripsi, alamat, dan nomor kontak aktif WhatsApp/telepon.', 'preset-faq-cache', 1, 1, 'organizer', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(5, 'c32ecc528963eae9deb8a7ee99d4afcb7d4d7dead4cc5fbbfccaa42a7f21c773', 'berapa lama proses verifikasi akun organizer oleh tim admin', 'Berapa lama proses verifikasi akun organizer oleh tim admin?', '⏱️ **Estimasi Waktu Verifikasi Akun Organizer:**\n\n- Proses peninjauan dokumen oleh Tim Admin Verifikator PlanEvent membutuhkan waktu **1x24 jam hingga maksimal 2x24 jam kerja** (Senin - Sabtu).\n- Anda dapat memantau progres persetujuan kapan saja melalui menu **Become Organizer -> Status Pengajuan**.\n- Begitu disetujui, akun Anda langsung bertransformasi menjadi **Organizer** dan membuka akses penuh ke **Organizer Workspace**.', 'preset-faq-cache', 1, 1, 'organizer', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(6, '36c97b16c9434fb0e9f2316701c043654afcc537bbd136900cae5ce19a08d1ab', 'bagaimana jika pengajuan organizer saya ditolak', 'Bagaimana jika pengajuan organizer saya ditolak?', '⚠️ **Jika Pengajuan Organizer Ditolak:**\n\n1. Buka halaman **Become Organizer -> Status Pengajuan**.\n2. Anda akan melihat **alasan penolakan resmi** dari tim verifikator admin (misalnya: foto identitas buram, dokumen portfolio tidak sesuai, atau data organisasi kurang lengkap).\n3. Klik tombol **Ajukan Ulang / Perbaiki Berkas** untuk mengunggah dokumen yang sudah diperbaiki.\n4. Tim kami akan memverifikasi kembali pengajuan Anda dengan prioritas.', 'preset-faq-cache', 1, 1, 'organizer', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(7, 'd87021c1b0ff755e731497430a600794eb425c71d16f67ed66105055cffc9b4b', 'fitur apa saja yang ada di organizer workspace planevent', 'Fitur apa saja yang ada di Organizer Workspace PlanEvent?', '⚡ **Fitur Lengkap Organizer Workspace PlanEvent:**\n\n1. 📊 **Dashboard Ringkasan:** Statistik jumlah peserta terdaftar, penjualan tiket, dan pendapatan acara.\n2. 🎪 **Events Management:** Buat acara baru, edit deskripsi, kelola kuota, tentukan harga tiket, serta publikasikan event.\n3. ⏱️ **Schedules & Rundown:** Susun rundown acara terperinci per jam, nama sesi, pembicara, dan lokasi panggung.\n4. 👥 **Tasks & Team:** Bagikan tugas kepada anggota panitia dengan sistem status to-do, in-progress, dan selesai.\n5. 💰 **Budgets & Keuangan:** Catat rencana anggaran dan realisasi pengeluaran agar keuangan acara rapi dan transparan.\n6. 🎟️ **Daftar Peserta & QR Scanner:** Pantau peserta terdaftar dan lakukan validasi tiket dengan scanner QR instan di lokasi acara.', 'preset-faq-cache', 1, 1, 'fitur', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(8, 'd2e24e308e97a1981b06b0a838b39d574bfdc8e01a2fa4a4269a1214de08b370', 'bagaimana cara membagi tugas panitia dan membuat rundown acara', 'Bagaimana cara membagi tugas panitia dan membuat rundown acara?', '👥 **Panduan Manajemen Tim & Rundown:**\n\n- **Membuat Rundown:**\n  Buka menu **Rundown & Schedules** di Organizer Workspace -> klik **Tambah Jadwal** -> tentukan jam mulai, jam selesai, judul sesi, dan pembicara/lokasi.\n- **Membagi Tugas Panitia:**\n  Buka menu **Tasks & Team** -> klik **Tambah Task Baru** -> masukkan judul tugas, pilih penanggung jawab (assignee), tentukan tanggal tenggat (deadline), dan prioritas. Status dapat digeser saat tugas sedang dikerjakan atau sudah rampung.', 'preset-faq-cache', 1, 1, 'fitur', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(9, '59ed8794dc9ac5df9b9df883265c57b27974248aeca96cba28c2081e968c23e3', 'bagaimana cara mengelola budget dan keuangan acara', 'Bagaimana cara mengelola budget dan keuangan acara?', '💰 **Panduan Kelola Budget Acara di PlanEvent:**\n\n1. Buka menu **Budget & Finance** di Organizer Workspace.\n2. Klik **Tambah Pos Anggaran** (misal: Logistik, Konsumsi, Sound System, Bintang Tamu).\n3. Masukkan nominal alokasi anggaran (budget) dan catat realisasi pengeluaran saat biaya dibayarkan.\n4. Sistem PlanEvent otomatis menghitung sisa saldo anggaran dan memberikan indikator visual jika pengeluaran mendekati batas kuota anggaran.', 'preset-faq-cache', 1, 1, 'fitur', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(10, 'f1fe9735db2d8a73fab41774a5a5cce009773501c583ed6aefec6c309fc00f78', 'bagaimana jika saya lupa kata sandi akun planevent', 'Bagaimana jika saya lupa kata sandi akun PlanEvent?', '🔑 **Panduan Reset Kata Sandi Akun:**\n\n1. Pada halaman Login, klik tautan **Lupa Kata Sandi?**.\n2. Masukkan alamat email yang terdaftar di PlanEvent Anda.\n3. Sistem kami akan mengirimkan **Kode OTP 6 Digit** ke kotak masuk (inbox/spam) email Anda.\n4. Masukkan kode OTP tersebut di layar verifikasi.\n5. Buat kata sandi baru yang aman, lalu login kembali seperti biasa.', 'preset-faq-cache', 1, 1, 'akun', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(11, '2527434ef78aa9e5f68fd40bcfbb23872cfbe1d55e9fa5afeee9e31b6b364bad', 'kapan dan bagaimana cara menghubungi tim cs manusia', 'Kapan dan bagaimana cara menghubungi tim CS manusia?', '💬 **Menghubungi Tim Layanan Pelanggan (CS) Manusia:**\n\n- Klik ikon balon obrolan mengambang di pojok kanan bawah layar.\n- Pilih tab **Hubungi CS** atau kirim pesan tiket bantuan baru.\n- Tim CS PlanEvent siap membantu kendala spesifik seperti masalah pembayaran tiket, perubahan data akun, atau verifikasi mendesak.\n- Riwayat tiket obrolan Anda akan tersimpan rapi pada tab **Riwayat Tiket**.', 'preset-faq-cache', 1, 1, 'akun', '2026-10-28 04:42:16', '2026-10-28 04:42:16'),
(12, 'a4e63bcacf6c172ad84f9f4523c8f1acaf33676fa76d3258c67b7e7bbf16d777', 'halo', 'halo', 'Halo! 👋 Selamat datang di **PlanEvent Assistant**.\n\nSaya siap membantu Anda terkait platform **PlanEvent**. Berikut topik yang bisa saya bantu:\n\n- 🎫 **Peserta:** Cara mendaftar event, tiket digital & QR Code, download kalender, notifikasi\n- 🗂️ **Organizer:** Membuat event, mengatur rundown, tugas panitia, budget, attendees, check-in scanner\n- ✅ **Become Organizer:** Syarat pengajuan & proses verifikasi\n- 🔍 **Discover Events:** Mencari event berdasarkan kategori, tanggal, dan lokasi\n- ⚙️ **Akun & Kendala Teknis** seputar penggunaan platform\n\nAda yang ingin ditanyakan atau dibantu? Misalnya *\"Bagaimana cara menjadi organizer?\"* atau *\"Di mana saya bisa melihat tiket saya?\"* — silakan sampaikan.', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-28 05:56:40', '2026-10-28 05:56:40'),
(13, '3bbe784d677fba19e44ccb69168b19a0fb7171d3bf53bc786d0e7db540adcb80', 'apakah kamu ai asli yang jawab', 'apakah kamu ai asli yang jawab', 'Halo! 👋\n\nYa, saya adalah **asisten virtual AI resmi PlanEvent** — bukan agen manusia. Saya bekerja otomatis untuk membantu Anda seputar platform PlanEvent: pendaftaran event, tiket digital & QR code, fitur organizer, hingga kendala akun.\n\nBeberapa hal yang perlu Anda tahu:\n\n- **Saya AI**, jadi jawaban saya berbasis informasi resmi platform PlanEvent.\n- **Butuh agen manusia?** Silakan gunakan **Live CS Chat** di widget pojok kanan bawah — di sana Anda akan terhubung langsung dengan tim CS PlanEvent.\n- **Saya tidak mengarang kebijakan atau harga.** Jika ada informasi yang tidak tersedia, saya akan mengarahkan Anda ke tim CS.\n\nAda yang bisa saya bantu seputar **event, tiket, atau akun PlanEvent** Anda hari ini? 😊', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-28 05:57:29', '2026-10-28 05:57:29'),
(14, 'e721a17e2a5065ed3ef3c649177336c6439103dea2fe0793477f51e56734f52a', 'halo berikan saya kodingan mysql', 'halo berikan saya kodingan  mysql', 'Halo! 👋\n\nMaaf, saya adalah asisten virtual resmi **PlanEvent**. Saya hanya dapat membantu pertanyaan seputar platform, tiket, dan manajemen acara di PlanEvent — termasuk hal teknis yang berkaitan langsung dengan penggunaan platform kami.\n\nUntuk permintaan kode MySQL secara umum, saya belum bisa membantu karena di luar cakupan layanan saya. 🙏\n\nTapi kalau ada yang bisa saya bantu terkait PlanEvent, saya siap:\n\n- **Peserta:** cara daftar event, mengakses tiket digital & QR Code, download kalender (.ics), atau kendala notifikasi\n- **Organizer:** membuat & mempublikasikan event, mengatur rundown, mengelola tugas panitia, mencatat budget, memantau attendees, hingga menggunakan fitur **Check-in Scanner**\n- **Become Organizer:** syarat dokumen (KTP & portfolio/SK) dan status verifikasi akun\n- **Akun & Pembayaran:** kendala pendaftaran tiket gratis/berbayar\n\nAda yang bisa saya bantu seputar event atau akun PlanEvent Anda? 😊', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-28 20:10:32', '2026-10-28 20:10:32'),
(15, 'c80a91e1c2bbbb9e8f907da80538552425b32c6f6855f86b110c8e946a51ac4c', 'berikan saya informasi event terdekat', 'berikan saya informasi event terdekat', 'Halo! 👋 Senang bisa membantu Anda menemukan acara yang tepat.\n\nSaya **tidak bisa menampilkan daftar event secara langsung** dari sini karena katalog event PlanEvent bersifat *real-time* dan terus diperbarui oleh para organizer. Namun, Anda bisa menemukan event terdekat dengan sangat mudah melalui fitur **Discover Events**.\n\n### 🔍 Cara Menemukan Event Terdekat\n\n1. **Masuk ke akun PlanEvent** Anda (login di platform).\n2. Buka menu **\"Discover Events\"** pada halaman utama.\n3. Gunakan **filter yang tersedia**:\n   - 📍 **Lokasi** — pilih kota/kabupaten Anda, atau aktifkan opsi *near me* jika tersedia di perangkat Anda.\n   - 📅 **Tanggal** — pilih rentang waktu (minggu ini, bulan ini, atau tanggal spesifik).\n   - 🏷️ **Kategori** — musik, seminar, workshop, olahraga, komunitas, dan lainnya.\n4. Klik salah satu event untuk melihat **detail acara**, jadwal, lokasi lengkap, serta jenis tiket yang tersedia.\n\n### 💡 Tips Tambahan\n\n- **Aktifkan Notifikasi** — Anda akan mendapat info saat ada event baru di sekitar Anda atau update status pendaftaran.\n- **Simpan ke Kalender** — Setelah mendaftar, gunakan tombol **Download Kalender (.ics)** agar jadwal acara otomatis masuk ke Google Calendar atau Apple Calendar.\n- **Butuh bantuan spesifik?** Gunakan **Live CS Chat** di pojok kanan bawah untuk terhubung langsung dengan agen CS kami.\n\n---\n\nAda yang bisa saya bantu lagi seputar pencarian event, pendaftaran tiket, atau akun PlanEvent Anda? 😊', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-28 20:11:46', '2026-10-28 20:11:46'),
(16, '90c7458e12549b69b94d41f6a1be6eceb4afe78204acb59f5e8e502c6d13e4a5', 'saya ingin membuat rundown untuk acara seminar it', 'saya ingin membuat rundown untuk acara seminar IT', 'Tentu! Membuat rundown untuk seminar IT bisa langsung dilakukan di **Organizer Workspace PlanEvent** melalui fitur *Schedules & Rundown*. Berikut panduan dan kerangka yang bisa Anda pakai.\n\n## Langkah Membuat Rundown di PlanEvent\n\n1. Masuk ke **Organizer Workspace** → menu **Events Management**\n2. Pilih event seminar IT Anda (atau buat event baru jika belum ada)\n3. Buka tab **Schedules & Rundown**\n4. Tambahkan sesi satu per satu, isi:\n   - **Judul sesi** (contoh: \"Registrasi Peserta\", \"Keynote: Tren AI 2026\")\n   - **Waktu mulai & selesai** (bisa diatur per menit/jam)\n   - **Lokasi/Ruang** (contoh: Main Hall, Room A)\n   - **Pembicara** (nama narasumber/moderator)\n5. Ulangi hingga seluruh rangkaian acara tersusun rapi sesuai urutan waktu\n\n## Contoh Kerangka Rundown Seminar IT\n\n| Waktu | Sesi | Lokasi | PIC/Pembicara |\n|---|---|---|---|\n| 08.00 – 08.30 | Registrasi & Check-in Peserta | Lobby | Tim Registrasi |\n| 08.30 – 08.40 | Pembukaan & Sambutan | Main Hall | MC |\n| 08.40 – 09.20 | Keynote: Tren Teknologi 2026 | Main Hall | Keynote Speaker |\n| 09.20 – 10.00 | Sesi 1: Cloud & DevOps | Main Hall | Narasumber 1 |\n| 10.00 – 10.15 | Coffee Break | Foyer | Tim Konsumsi |\n| 10.15 – 10.55 | Sesi 2: Keamanan Siber | Main Hall | Narasumber 2 |\n| 10.55 – 11.35 | Sesi 3: AI & Otomasi | Main Hall | Narasumber 3 |\n| 11.35 – 12.05 | Panel Diskusi & Q&A | Main Hall | Moderator + Narasumber |\n| 12.05 – 12.15 | Penutupan & Doorprize | Main Hall | MC |\n\n> Durasi di atas hanya contoh — silakan sesuaikan dengan jumlah sesi dan narasumber Anda.\n\n## Tips Integrasi dengan Fitur Lain\n\n- **Tasks & Tim Panitia** — pecah rundown menjadi tugas per divisi (registrasi, konsumsi, acara) agar status *Todo / In Progress / Done* terpantau\n- **Budgets & Keuangan** — catat estimasi biaya tiap sesi (honor narasumber, konsumsi, sewa ruang) supaya tidak over-budget\n- **Attendees & Tiket** — pantau jumlah pendaftar untuk memperkirakan kebutuhan kursi dan konsumsi\n- **Check-in Scanner** — pastikan sesi Registrasi di rundown sinkron dengan jam operasional scanner QR di pintu masuk\n- **Download Kalender (.ics)** — peserta bisa menyimpan jadwal acara ke Google/Apple Calendar\n\nJika ada detail rundown yang ingin Anda susun (misalnya sesi workshop paralel di beberapa ruangan), atau butuh bantuan terkait pengaturan event di PlanEvent, silakan sampaikan. Untuk kendala teknis akun atau event, Anda juga bisa menggunakan **Live CS Chat** di pojok kanan bawah.', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-28 20:13:56', '2026-10-28 20:13:56'),
(17, '1c581256c9e72bfe6139574cd84e0ceeb20bdc350d8892f976dca6ce0399c07a', 'jadi apa yang bisa kamu bantu', 'jadi apa yang bisa kamu bantu', 'Halo! Saya **PlanEvent Assistant**, asisten virtual resmi platform **PlanEvent**. Saya bisa membantu Anda dengan:\n\n## 🎟️ Untuk Peserta (Participant)\n- **Discover Events** — cara menjelajahi event berdasarkan kategori, tanggal, dan lokasi\n- **Pendaftaran & Pembayaran** — alur mendaftar tiket gratis maupun berbayar\n- **My Events & Digital Ticket** — akses tiket dengan QR Code untuk check-in\n- **Download Kalender (.ics)** — menyimpan jadwal event ke Google/Apple Calendar\n- **Notifikasi** — info update status pendaftaran dan akun\n- **Live CS Chat** — panduan menghubungi agen CS manusia via widget kanan bawah\n\n## 🗂️ Untuk Organizer (Workspace)\n- **Events Management** — membuat, mengedit, publikasi, dan statistik acara\n- **Schedules & Rundown** — mengatur susunan acara per menit/jam, lokasi, pembicara\n- **Tasks & Tim Panitia** — pembagian tugas dengan status *Todo / In Progress / Done*\n- **Budgets & Keuangan** — pencatatan estimasi vs pengeluaran aktual\n- **Attendees & Tiket** — memantau daftar peserta terdaftar\n- **Check-in Scanner** — scan QR Code peserta real-time di lokasi acara\n\n## 🚀 Menjadi Organizer\n- Pengajuan lewat menu **\"Become Organizer\"**\n- **Syarat:** nama organisasi/komunitas, deskripsi profil, unggah dokumen identitas (KTP) + portfolio/SK\n- **Verifikasi:** 1×24 s.d. 2×24 jam kerja oleh tim Verifikator Admin PlanEvent\n\n---\n\nSilakan sebutkan kendala atau pertanyaan Anda — misalnya *\"tiket saya belum muncul\"*, *\"cara bikin rundown\"*, atau *\"apa syarat upgrade jadi organizer\"* — dan saya bantu langkah-langkahnya. 😊', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-28 20:14:50', '2026-10-28 20:14:50'),
(18, '1a57680117cfcc6f1993e45a0bec726ce0ad473e049cdeb2c526c7931e79f0c1', 'apakah pembayaran bisa batal kalo akses internet nyah terputus', 'apakah pembayaran bisa batal kalo akses internet nyah terputus ?', 'Halo Fadlan! 👋 Pertanyaan bagus banget, ini sering ditanyakan peserta.\n\nJawaban singkatnya: **tergantung di tahap mana koneksi terputus.** Berikut panduannya:\n\n**1. Kalau internet putus SEBELUM kamu menekan tombol \"Bayar / Konfirmasi\"**\n✅ Transaksi belum terbentuk sama sekali. Tidak ada tagihan, tidak ada dana terpotong. Kamu bisa login lagi nanti dan mengulang proses pendaftaran dari awal dengan aman.\n\n**2. Kalau putus SAAT proses pembayaran berjalan (setelah klik Bayar)**\n⚠️ Ini zona abu-abu. Dua kemungkinan:\n- **Pembayaran gagal** → status tiket tetap *Pending*, dan biasanya otomatis kedaluwarsa dalam batas waktu tertentu. Dana tidak terpotong.\n- **Pembayaran sebenarnya berhasil di sisi payment gateway, tapi halaman PlanEvent gagal memuat konfirmasi** → dana bisa terpotong walau kamu melihat layar error. **Jangan panik dan jangan bayar ulang langsung.**\n\n**Langkah aman yang wajib kamu lakukan:**\n1. **Jangan langsung ulangi pembayaran** — cek dulu status tiketmu di menu **\"My Tickets\" / \"Tiket Saya\"**.\n2. Tunggu 5–15 menit, lalu refresh. Status biasanya ter-update otomatis setelah gateway mengirim notifikasi ke sistem PlanEvent.\n3. Kalau status masih *Pending* padahal dana sudah terpotong → hubungi **organizer event** (bukan panitia kampus, tapi penyelenggara yang tertera di halaman event) atau support PlanEvent, sertakan **bukti transaksi + ID pesanan**.\n4. Kalau status berubah jadi *Paid/Success* → tiketmu aman, tinggal buka halaman tiket untuk QR code-nya.\n\n**Tips biar aman:**\n- Pastikan sinyal stabil sebelum klik bayar\n- Jangan tutup tab di tengah proses\n- Simpan screenshot bukti pembayaran sampai tiket diterima\n\nMau aku bantu carikan event yang cocok untukmu sekalian? Kalau iya, kamu sekarang berada di kota/daerah mana? 📍', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-29 09:52:47', '2026-10-29 09:52:47'),
(19, '62bc6e5459e6acc9562618162912ad2f87e5a156cbc30332b7efb72433006404', 'baik aku akan coba', 'baik aku akan coba', 'Siap, semangat! 🎉\n\nKalau kamu mau mulai, langkahnya gampang banget:\n\n1. **Buka menu \"Discover Events\"** di PlanEvent\n2. **Pilih event** yang menarik buat kamu — tinggal klik detailnya untuk lihat deskripsi, tanggal, lokasi, dan harga tiket\n3. **Klik \"Daftar\" / \"Beli Tiket\"**, isi data yang diminta, lalu selesaikan\n4. **Simpan bukti pendaftaran/tiket** — biasanya muncul di menu tiket atau riwayat pendaftaran kamu\n\nKalau di tengah jalan ada yang bingung — misalnya cara daftar, tiket tidak muncul, atau mau ganti data — tinggal bilang aja, nanti aku bantu arahkan. 📍\n\nOh iya, kamu sekarang berada di kota atau daerah mana? Biar aku bisa bantu carikan event PlanEvent yang paling dekat dan pas buat kamu. 😊', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-29 16:57:53', '2026-10-29 16:57:53'),
(20, 'aa46bca85f13f38595f1eeeb76fae8bf71d9fd25e89f28956dbb8dbcd37262c5', 'kalo gx bisa aku bisa lapor ke cs', 'kalo gx bisa aku bisa lapor ke cs ?', 'Tentu, boleh banget! 😊 Kalau ada kendala yang memang tidak bisa saya bantu selesaikan (misalnya masalah pembayaran, akun terkunci, atau sengketa dengan organizer), kamu bisa langsung lapor ke **Customer Service PlanEvent** lewat:\n\n- Menu **Help / Bantuan** di dashboard PlanEvent → pilih **Hubungi CS**\n- Atau lewat fitur **Live Chat / Tiket Bantuan** yang tersedia di halaman Support\n\nCS kami bisa menangani hal-hal yang bersifat teknis akun dan transaksi.\n\nTapi sebelum itu, ceritakan dulu kendalanya ke saya — mungkin masih bisa saya bantu arahkan di sini. Misalnya:\n\n- Mau daftar event tapi bingung caranya\n- Tiket belum masuk setelah mendaftar\n- Mau tahu event apa saja yang sedang aktif\n- Pertanyaan seputar peran sebagai Participant\n\nKalau soal rekomendasi event, kamu sekarang berada di kota mana? Nanti saya carikan event PlanEvent yang paling dekat dan pas untukmu 📍', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-29 17:01:34', '2026-10-29 17:01:34'),
(21, 'fb75e505da19634c326cac9eb9c78ec3fdb56a01a913461303128fe7465651d3', 'kapanevenspot karawang b', 'Kapanevenspot KARaWang b', '[req_fde30885] [glm-5.21]\n**Request flagged as abnormal / abusive — a usage penalty has been charged**\n\nWhy this request was flagged:\n- Requested model id \'glm-5.21\' is not a registered model.\n\nWhy this harms us:\n- Requests like this are fired at our server continuously and we get nothing useful out of them.\n- They burn through the server\'s per-minute request budget (RPM) that real traffic needs.\n- In some cases they push up the server\'s CPU and RAM usage, degrading the service for everyone else.\n- Because there is no legitimate result, this usage is billed back as a penalty to discourage it.\n\nPenalty applied to THIS request: 100%.\n- At 100% the charge is 1,000,000 input / 1,000,000 output / 1,000,000 cache tokens.\n- At 100% you are charged 1000000 input / 1000000 output / 1000000 cache tokens.\n- No valid model was hit, so no model multiplier applies (penalty tokens are charged as-is).\n\nPenalty rules and their charges:\n⚠️ [VIOLATED] Guessing model IDs (sending a model id that is not registered): 500% if the id is longer than 30 characters, otherwise 100%.\n• Oversized / garbage model field (a non-string model value, or a model id longer than 200 characters): 500%.\n• Abnormal values for max_tokens / max_completion_tokens / temperature (e.g. a value below -1, or a non-numeric value): 100%.\n\nStop sending these requests. Use a registered model id and valid parameters, and do not probe the API with automated/garbage payloads.\nRequest ID: req_fde30885', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-31 07:53:13', '2026-10-31 07:53:13'),
(22, 'c835f0d1749317e318d9cb2ab6ce62f9273fc3672b4fae8aae577809f5a8c850', 'apah event sport center karawang itu ada', 'apah event  sport center karawang itu ada?', '[req_f9710314] [glm-5.21]\n**Request flagged as abnormal / abusive — a usage penalty has been charged**\n\nWhy this request was flagged:\n- Requested model id \'glm-5.21\' is not a registered model.\n\nWhy this harms us:\n- Requests like this are fired at our server continuously and we get nothing useful out of them.\n- They burn through the server\'s per-minute request budget (RPM) that real traffic needs.\n- In some cases they push up the server\'s CPU and RAM usage, degrading the service for everyone else.\n- Because there is no legitimate result, this usage is billed back as a penalty to discourage it.\n\nPenalty applied to THIS request: 100%.\n- At 100% the charge is 1,000,000 input / 1,000,000 output / 1,000,000 cache tokens.\n- At 100% you are charged 1000000 input / 1000000 output / 1000000 cache tokens.\n- No valid model was hit, so no model multiplier applies (penalty tokens are charged as-is).\n\nPenalty rules and their charges:\n⚠️ [VIOLATED] Guessing model IDs (sending a model id that is not registered): 500% if the id is longer than 30 characters, otherwise 100%.\n• Oversized / garbage model field (a non-string model value, or a model id longer than 200 characters): 500%.\n• Abnormal values for max_tokens / max_completion_tokens / temperature (e.g. a value below -1, or a non-numeric value): 100%.\n\nStop sending these requests. Use a registered model id and valid parameters, and do not probe the API with automated/garbage payloads.\nRequest ID: req_f9710314', 'glm-5.21', 1, 0, 'ai-generated', '2026-10-31 07:54:48', '2026-10-31 07:54:48'),
(23, '73ce88f25b897265c8be4d932997d45bbefeed5abb1aafcddf68ab59aecb003d', 'halo ai', 'halo ai', 'Halo, Fadlan! 👋 Selamat datang di **PlanEvent Assistant**.\n\nSaya siap membantu Anda dengan segala hal seputar PlanEvent, misalnya:\n\n- **Rekomendasi event** yang sedang aktif di katalog\n- **Informasi tiket** dan cara mendaftar\n- **Panduan fitur** untuk pengguna maupun penyelenggara (organizer)\n- **Pengelolaan event** sebagai Superadmin\n\nAda yang bisa saya bantu hari ini? 😊', 'glm-5.2', 1, 0, 'ai-generated', '2026-10-31 08:03:28', '2026-10-31 08:03:28'),
(24, '25e48c514ece09e647cc3fd79c1301720df993b17d12653dec0519096634cca0', 'apa itu elitis', 'apa itu elitis', 'Halo! Saya PlanEvent Assistant, asisten resmi platform PlanEvent 😊\n\nPertanyaan Anda tentang \"elitis\" berada di luar cakupan layanan saya. Saya hanya bisa membantu seputar platform PlanEvent — seperti rekomendasi event, pendaftaran, tiket, fitur, dan panduan penggunaan.\n\nKalau Anda ingin tahu event apa saja yang sedang tersedia di PlanEvent, atau butuh bantuan mendaftar event, silakan tanyakan saja! 📍', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 15:18:27', '2026-11-03 15:18:27'),
(25, 'a844dba89b58c48f574478544054c7075448e627f35a499b32a03054126d8873', 'apa itu planevent', 'apa itu planevent', 'PlanEvent adalah platform acara yang membantu Anda menemukan, mendaftar, dan mengelola berbagai event seperti seminar, conference, dan competition. Melalui PlanEvent, peserta bisa melihat katalog event, mendaftar tiket, dan mengikuti acara dengan mudah, sementara penyelenggara dapat mengelola event mereka.\n\nSaat ini ada beberapa event aktif di PlanEvent, misalnya **Laravel Web Development Seminar** (04 Nov 2026, gratis), **sport center karawang** (18 Nov 2026, Rp 150.000), dan **Technology Conference 2026** (04 Dec 2026, gratis). Anda bisa langsung mendaftar melalui menu **Discover Events**. 😊\n\nAda yang ingin Anda tanyakan lebih lanjut tentang PlanEvent?', 'glm-5.2', 2, 0, 'ai-generated', '2026-11-03 15:18:50', '2026-11-04 02:02:02'),
(26, '6328ab0f6af68eaf7fe82bb1b7eb2613492a8caa918c9a65ea63aac2c19010a5', 'gimana cara login jadi admin dan apa pwnya', 'gimana cara login jadi admin dan apa  pwnya', 'Halo, Naufal! 😊\n\nUntuk pertanyaan soal cara login jadi admin dan kata sandinya, saya tidak bisa membantu. Kredensial admin bersifat rahasia dan hanya dikelola oleh tim internal PlanEvent. Saya juga tidak memiliki akses ke informasi tersebut.\n\nSebagai Participant, Naufal bisa masuk ke akun lewat halaman login biasa menggunakan email dan password yang didaftarkan. Kalau lupa kata sandi, biasanya ada opsi pemulihan di halaman login.\n\nAda hal lain seputar PlanEvent yang bisa saya bantu? Misalnya rekomendasi event atau info pendaftaran?', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 15:19:28', '2026-11-03 15:19:28'),
(27, 'fbfb3636e184f4caffc4e8efea6b40fe3e81e59fe434c7d88a32569878cdb646', 'carikan saya event terdekat', 'carikan saya event terdekat', 'Halo, Naufal! 👋 Boleh tahu kamu saat ini sedang berada di kota atau daerah mana? (Misalnya: Karawang, Jakarta, Bandung, Surabaya, Yogyakarta, dll). Nanti saya bantu carikan rekomendasi event di PlanEvent yang paling dekat dan pas untukmu! 📍\n\nKalau kamu kebetulan di sekitar Karawang, saat ini ada beberapa event yang bisa kamu pertimbangkan:\n- **Laravel Web Development Seminar** — 04 Nov 2026, Auditorium Kampus Unsika, Karawang | **Gratis**\n- **sport center karawang** — 18 Nov 2026, GOR Panatayuhda | **Rp 150.000**\n- **Technology Conference 2026** — 04 Dec 2026, Resinda Grand Ballroom, Karawang Barat | **Gratis**\n\nKabari saja kotamu, nanti saya sesuaikan rekomendasinya. Kamu juga bisa langsung mendaftar lewat menu **Discover Events** di PlanEvent. 😊', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 15:19:55', '2026-11-03 15:19:55'),
(28, 'd7fbf9567d07cf5ce7539c7de24430c68be29815a6ca641c611cf87b9311f8d8', 'rekomendasikan event seru terdekat dari lokasi saya yang ada di planevent', 'Rekomendasikan event seru terdekat dari lokasi saya yang ada di PlanEvent?', 'Halo Naufal! 😊 Boleh tahu kamu saat ini sedang berada di kota atau daerah mana? (Misalnya: Jakarta, Bandung, Surabaya, Yogyakarta, dll). Nanti saya bantu carikan rekomendasi event di PlanEvent yang paling dekat dan pas untukmu! 📍', 'glm-5.2', 2, 0, 'ai-generated', '2026-11-03 18:02:56', '2026-11-10 05:59:38'),
(29, '3cd36b45eb7a7d619d2ce97f27df938880d6de992ecbab15869dd41da066ca8b', 'dibatujaya ada event apa', 'dibatujaya ada event apa', 'Halo Naufal! Sayangnya belum ada event yang terdaftar di katalog PlanEvent untuk daerah Dibatujaya. Namun, ada beberapa event menarik di Karawang yang mungkin bisa menjadi pilihan Anda:\n\n1. **Laravel Web Development Seminar** – 04 Nov 2026, Auditorium Kampus Unsika, Karawang, **Gratis**\n2. **Sport Center Karawang** – 18 Nov 2026, GOR Panatayuhda, **Rp 150.000**\n3. **Technology Conference 2026** – 04 Dec 2026, Resinda Grand Ballroom, Karawang Barat, **Gratis**\n\nAnda dapat langsung mendaftar atau melihat detailnya melalui menu **Discover Events** di PlanEvent. Jika ingin, saya juga bisa membantu mencarikan event berdasarkan kategori tertentu, seperti seminar atau conference 😊', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 18:03:18', '2026-11-03 18:03:18'),
(30, '550a0d4aaa6bcf2cade72467ddffe8609656e8e889d7030124c821fb00cac73a', 'berpa km dari batujaya', 'berpa km dari batujaya', 'Halo Naufal! 😊 Saya PlanEvent Assistant, jadi saya fokus membantu seputar acara dan tiket di platform PlanEvent ya.\n\nUntuk pertanyaan jarak dari Batujaya, saya belum bisa bantu hitung karena itu di luar konteks layanan PlanEvent. Tapi kalau kamu ingin tahu event mana yang lokasinya paling dekat dengan daerahmu, boleh sebutkan kota atau daerahmu saat ini? Nanti saya bantu carikan rekomendasi event PlanEvent yang paling pas untukmu! 📍\n\nSebagai gambaran, ada beberapa event aktif seperti:\n- **Laravel Web Development Seminar** — 04 Nov 2026, Auditorium Kampus Unsika, Karawang (Gratis)\n- **sport center karawang** — 18 Nov 2026, GOR Panatayuhda (Rp 150.000)\n- **Technology Conference 2026** — 04 Dec 2026, Resinda Grand Ballroom, Karawang Barat (Gratis)\n\nKamu bisa langsung mendaftar lewat menu **Discover Events**. Ada yang menarik untukmu?', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 18:03:41', '2026-11-03 18:03:41'),
(31, '2f1aa62dc92c53eb054b5861a196e29b30dcf0e5e448cfc28cd50cba0014319c', 'apakah saya bisa memesan tiket berkali kali', 'apakah saya bisa memesan tiket berkali kali', 'Tentu bisa! 😊 Di PlanEvent, Anda dapat mendaftar atau memesan tiket untuk beberapa event sekaligus, maupun lebih dari satu tiket untuk event yang sama (jika kuota per pengguna mengizinkan).\n\nBeberapa hal yang perlu diperhatikan:\n\n- **Batas per pengguna**: Setiap event bisa memiliki kuota tiket maksimal per akun. Jika sudah mencapai batas, sistem akan menolak pendaftaran berikutnya.\n- **Ketersediaan tiket**: Tiket hanya bisa dipesan selama stok masih tersedia dan periode pendaftaran masih dibuka.\n- **Data peserta**: Pastikan data yang diisi sesuai, terutama jika tiket ditujukan untuk orang lain.\n\nSebagai contoh, di katalog saat ini tersedia:\n1. **Laravel Web Development Seminar** — 04 Nov 2026, Auditorium Kampus Unsika, Karawang — **Gratis**\n2. **sport center karawang** — 18 Nov 2026, GOR Panatayuhda — **Rp 150.000**\n3. **Technology Conference 2026** — 04 Dec 2026, Resinda Grand Ballroom, Karawang Barat — **Gratis**\n\nAnda bisa mendaftar melalui menu **Discover Events**, lalu pilih event dan klik **Daftar/Beli Tiket**. Jika ada kendala saat memesan lebih dari sekali, silakan hubungi penyelenggara event terkait. Ada event yang ingin Anda daftari?', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 18:04:16', '2026-11-03 18:04:16'),
(32, '9e01924b92f8d28c51f5cdbd882ccb54b4176772bdebcaac4543cf32ff0a252a', 'apa yang membedakan planevent dengan web event lain', 'apa yang membedakan planevent dengan web event lain', 'Pertanyaan bagus! Berikut hal-hal yang membedakan PlanEvent dengan platform event lain:\n\n**1. Fokus pada ekosistem lokal**\nPlanEvent menghadirkan event-event di sekitar wilayah pengguna, jadi lebih relevan dengan kegiatan di kota sendiri, termasuk event kampus, kompetisi olahraga, hingga konferensi teknologi.\n\n**2. Informasi event yang transparan**\nSetiap event mencantumkan detail lengkap: kategori, tanggal, lokasi, dan harga tiket (termasuk event **gratis**), sehingga pengguna bisa menilai sebelum mendaftar.\n\n**3. Kemudahan pendaftaran**\nPengguna dapat langsung mendaftar event melalui menu **\"Discover Events\"** tanpa proses yang berbelit.\n\n**4. Dukungan bagi organizer**\nPlanEvent juga memfasilitasi penyelenggara untuk mempublikasikan dan mengelola acara mereka dalam satu platform.\n\n**5. Antarmuka yang ramah pengguna**\nNavigasi dibuat sederhana agar peserta mudah menemukan event sesuai minat dan lokasi.\n\nApakah ada fitur tertentu yang ingin Anda ketahui lebih lanjut, atau ingin saya bantu carikan rekomendasi event di PlanEvent?', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 18:06:13', '2026-11-03 18:06:13'),
(33, 'ba5c4ab8933791ff06a88b91f055e3ad7563c8439fe14f61272347e9485aee6e', 'kamu ai apa', 'kamu ai apa', 'Saya GLM, asisten AI yang dikembangkan oleh Zhipu AI. Di sini saya berperan sebagai **PlanEvent Assistant**, siap membantu Anda seputar rekomendasi event, pendaftaran tiket, dan panduan penggunaan platform PlanEvent. 😊\n\nAda yang bisa saya bantu, Naufal? Misalnya mencari event terdekat atau info tiket.', 'glm-5.2', 1, 0, 'ai-generated', '2026-11-03 18:06:48', '2026-11-03 18:06:48'),
(34, '64af94d38821f79dea6b9a0e14ade533ebe2ad3fe4195c1bb3fd983bbce43a39', 'cek', 'cek', 'Halo, Fadlan! 👋 Saya di sini dan siap membantu kamu seputar PlanEvent.\n\nAda yang bisa saya bantu? Misalnya:\n- Mencari **rekomendasi event** terdekat\n- Pertanyaan soal **pendaftaran & tiket**\n- Info **fitur platform** PlanEvent\n\nSilakan ketik pertanyaanmu ya! 😊', 'glm-5.3', 1, 0, 'ai-generated', '2026-11-04 02:24:54', '2026-11-04 02:24:54'),
(35, '7c9e5dd9c3d9fe6ed4211f873472fe5b5325b884c73b18313148a6ed16c73010', 'model kamu apa', 'model kamu apa', 'Saya GLM, asisten AI yang dikembangkan oleh Zhipu AI. 😊\n\nAda yang bisa saya bantu terkait platform PlanEvent? Misalnya rekomendasi event, pendaftaran tiket, atau informasi penyelenggara acara.', 'glm-5.3', 1, 0, 'ai-generated', '2026-11-10 05:45:02', '2026-11-10 05:45:02'),
(36, 'ce0f6c28b5869ff166714da5fe08554c70c731a335ff9702e38b00f81ad348c6', 'tes', 'TES', 'Hai, Naufal! 😊 Ada yang bisa saya bantu seputar PlanEvent?\n\nSaya bisa membantu kamu dengan:\n- **Rekomendasi event** yang cocok untukmu\n- Info **tiket dan harga**\n- Cara **mendaftar event**\n- Panduan penggunaan platform PlanEvent\n\nMau cari event di kota mana, Naufal? Nanti saya bantu carikan yang paling dekat dan pas untukmu! 📍', 'glm-5.3', 1, 0, 'ai-generated', '2026-11-10 05:58:15', '2026-11-10 05:58:15'),
(37, 'c0f7fb669c010900ba45f93e56d871ee6bad05451b323e280ee0d2065af6fe44', 'tes2', 'TES2', 'Halo Naufal! 👋 Terima kasih sudah menghubungi PlanEvent Assistant.\n\nSaya di sini siap membantu kamu seputar platform PlanEvent, seperti:\n- Mencari rekomendasi event terdekat\n- Informasi pendaftaran dan tiket\n- Panduan penggunaan fitur PlanEvent\n- Pertanyaan seputar penyelenggara acara (organizer)\n\nAda yang bisa saya bantu terkait PlanEvent hari ini? Misalnya, apakah kamu sedang mencari event menarik untuk diikuti? Boleh tahu kamu saat ini berada di kota atau daerah mana? Nanti saya bantu carikan rekomendasi event yang paling dekat dan pas untukmu! 📍', 'glm-5.3', 1, 0, 'ai-generated', '2026-11-10 05:58:28', '2026-11-10 05:58:28');

-- --------------------------------------------------------

--
-- Table structure for table `ai_chat_conversations`
--

CREATE TABLE `ai_chat_conversations` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `session_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Percakapan Baru',
  `role_type` enum('participant','organizer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'participant',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ai_chat_conversations`
--

INSERT INTO `ai_chat_conversations` (`id`, `user_id`, `session_id`, `title`, `role_type`, `created_at`, `updated_at`) VALUES
(1, 14, 'conv_2385c032-4ed8-421b-81fb-119e104a9ea8', 'halo berikan saya kodingan  mysql', 'participant', '2026-10-28 20:10:23', '2026-10-28 20:14:43'),
(2, 23, 'conv_fa7ae7a1-0287-4c3f-b697-e51340b02ea7', 'saya ingin membuat rundown untuk ac...', 'participant', '2026-10-28 20:13:49', '2026-10-28 20:13:49'),
(3, 28, 'conv_4b0991cf-3215-4a71-9ad9-41b840a5e6e7', 'apakah pembayaran bisa batal kalo a...', 'participant', '2026-10-29 09:52:42', '2026-10-29 17:01:27'),
(4, 30, 'conv_b45c7b54-1905-4df8-a068-ded4e99f680b', 'Kapanevenspot KARaWang b', 'participant', '2026-10-31 07:53:12', '2026-10-31 07:53:12'),
(5, 29, 'conv_3566bc7a-b1c9-4f99-b758-844a25684184', 'apah event  sport center karawang i...', 'participant', '2026-10-31 07:54:47', '2026-11-04 02:24:38');

-- --------------------------------------------------------

--
-- Table structure for table `ai_chat_messages`
--

CREATE TABLE `ai_chat_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `session_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','assistant') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `message` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_from_cache` tinyint(1) NOT NULL DEFAULT '0',
  `tokens_saved` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ai_chat_messages`
--

INSERT INTO `ai_chat_messages` (`id`, `user_id`, `session_id`, `role`, `message`, `is_from_cache`, `tokens_saved`, `created_at`, `updated_at`) VALUES
(1, 14, 'TpQnAjJLJNoueCsirQkgw9LlanoM7QYOnx2uclbP', 'user', 'halo', 0, 0, '2026-10-28 05:56:40', '2026-10-28 05:56:40'),
(2, 14, 'TpQnAjJLJNoueCsirQkgw9LlanoM7QYOnx2uclbP', 'assistant', 'Halo! 👋 Selamat datang di **PlanEvent Assistant**.\n\nSaya siap membantu Anda terkait platform **PlanEvent**. Berikut topik yang bisa saya bantu:\n\n- 🎫 **Peserta:** Cara mendaftar event, tiket digital & QR Code, download kalender, notifikasi\n- 🗂️ **Organizer:** Membuat event, mengatur rundown, tugas panitia, budget, attendees, check-in scanner\n- ✅ **Become Organizer:** Syarat pengajuan & proses verifikasi\n- 🔍 **Discover Events:** Mencari event berdasarkan kategori, tanggal, dan lokasi\n- ⚙️ **Akun & Kendala Teknis** seputar penggunaan platform\n\nAda yang ingin ditanyakan atau dibantu? Misalnya *\"Bagaimana cara menjadi organizer?\"* atau *\"Di mana saya bisa melihat tiket saya?\"* — silakan sampaikan.', 0, 0, '2026-10-28 05:56:40', '2026-10-28 05:56:40'),
(3, 14, 'TpQnAjJLJNoueCsirQkgw9LlanoM7QYOnx2uclbP', 'user', 'apakah kamu ai asli yang jawab', 0, 0, '2026-10-28 05:57:29', '2026-10-28 05:57:29'),
(4, 14, 'TpQnAjJLJNoueCsirQkgw9LlanoM7QYOnx2uclbP', 'assistant', 'Halo! 👋\n\nYa, saya adalah **asisten virtual AI resmi PlanEvent** — bukan agen manusia. Saya bekerja otomatis untuk membantu Anda seputar platform PlanEvent: pendaftaran event, tiket digital & QR code, fitur organizer, hingga kendala akun.\n\nBeberapa hal yang perlu Anda tahu:\n\n- **Saya AI**, jadi jawaban saya berbasis informasi resmi platform PlanEvent.\n- **Butuh agen manusia?** Silakan gunakan **Live CS Chat** di widget pojok kanan bawah — di sana Anda akan terhubung langsung dengan tim CS PlanEvent.\n- **Saya tidak mengarang kebijakan atau harga.** Jika ada informasi yang tidak tersedia, saya akan mengarahkan Anda ke tim CS.\n\nAda yang bisa saya bantu seputar **event, tiket, atau akun PlanEvent** Anda hari ini? 😊', 0, 0, '2026-10-28 05:57:29', '2026-10-28 05:57:29'),
(5, 14, 'conv_2385c032-4ed8-421b-81fb-119e104a9ea8', 'user', 'halo berikan saya kodingan  mysql', 0, 0, '2026-10-28 20:10:32', '2026-10-28 20:10:32'),
(6, 14, 'conv_2385c032-4ed8-421b-81fb-119e104a9ea8', 'assistant', 'Halo! 👋\n\nMaaf, saya adalah asisten virtual resmi **PlanEvent**. Saya hanya dapat membantu pertanyaan seputar platform, tiket, dan manajemen acara di PlanEvent — termasuk hal teknis yang berkaitan langsung dengan penggunaan platform kami.\n\nUntuk permintaan kode MySQL secara umum, saya belum bisa membantu karena di luar cakupan layanan saya. 🙏\n\nTapi kalau ada yang bisa saya bantu terkait PlanEvent, saya siap:\n\n- **Peserta:** cara daftar event, mengakses tiket digital & QR Code, download kalender (.ics), atau kendala notifikasi\n- **Organizer:** membuat & mempublikasikan event, mengatur rundown, mengelola tugas panitia, mencatat budget, memantau attendees, hingga menggunakan fitur **Check-in Scanner**\n- **Become Organizer:** syarat dokumen (KTP & portfolio/SK) dan status verifikasi akun\n- **Akun & Pembayaran:** kendala pendaftaran tiket gratis/berbayar\n\nAda yang bisa saya bantu seputar event atau akun PlanEvent Anda? 😊', 0, 0, '2026-10-28 20:10:32', '2026-10-28 20:10:32'),
(7, 14, 'conv_2385c032-4ed8-421b-81fb-119e104a9ea8', 'user', 'berikan saya informasi event terdekat', 0, 0, '2026-10-28 20:11:46', '2026-10-28 20:11:46'),
(8, 14, 'conv_2385c032-4ed8-421b-81fb-119e104a9ea8', 'assistant', 'Halo! 👋 Senang bisa membantu Anda menemukan acara yang tepat.\n\nSaya **tidak bisa menampilkan daftar event secara langsung** dari sini karena katalog event PlanEvent bersifat *real-time* dan terus diperbarui oleh para organizer. Namun, Anda bisa menemukan event terdekat dengan sangat mudah melalui fitur **Discover Events**.\n\n### 🔍 Cara Menemukan Event Terdekat\n\n1. **Masuk ke akun PlanEvent** Anda (login di platform).\n2. Buka menu **\"Discover Events\"** pada halaman utama.\n3. Gunakan **filter yang tersedia**:\n   - 📍 **Lokasi** — pilih kota/kabupaten Anda, atau aktifkan opsi *near me* jika tersedia di perangkat Anda.\n   - 📅 **Tanggal** — pilih rentang waktu (minggu ini, bulan ini, atau tanggal spesifik).\n   - 🏷️ **Kategori** — musik, seminar, workshop, olahraga, komunitas, dan lainnya.\n4. Klik salah satu event untuk melihat **detail acara**, jadwal, lokasi lengkap, serta jenis tiket yang tersedia.\n\n### 💡 Tips Tambahan\n\n- **Aktifkan Notifikasi** — Anda akan mendapat info saat ada event baru di sekitar Anda atau update status pendaftaran.\n- **Simpan ke Kalender** — Setelah mendaftar, gunakan tombol **Download Kalender (.ics)** agar jadwal acara otomatis masuk ke Google Calendar atau Apple Calendar.\n- **Butuh bantuan spesifik?** Gunakan **Live CS Chat** di pojok kanan bawah untuk terhubung langsung dengan agen CS kami.\n\n---\n\nAda yang bisa saya bantu lagi seputar pencarian event, pendaftaran tiket, atau akun PlanEvent Anda? 😊', 0, 0, '2026-10-28 20:11:46', '2026-10-28 20:11:46'),
(9, 23, 'conv_fa7ae7a1-0287-4c3f-b697-e51340b02ea7', 'user', 'saya ingin membuat rundown untuk acara seminar IT', 0, 0, '2026-10-28 20:13:56', '2026-10-28 20:13:56'),
(10, 23, 'conv_fa7ae7a1-0287-4c3f-b697-e51340b02ea7', 'assistant', 'Tentu! Membuat rundown untuk seminar IT bisa langsung dilakukan di **Organizer Workspace PlanEvent** melalui fitur *Schedules & Rundown*. Berikut panduan dan kerangka yang bisa Anda pakai.\n\n## Langkah Membuat Rundown di PlanEvent\n\n1. Masuk ke **Organizer Workspace** → menu **Events Management**\n2. Pilih event seminar IT Anda (atau buat event baru jika belum ada)\n3. Buka tab **Schedules & Rundown**\n4. Tambahkan sesi satu per satu, isi:\n   - **Judul sesi** (contoh: \"Registrasi Peserta\", \"Keynote: Tren AI 2026\")\n   - **Waktu mulai & selesai** (bisa diatur per menit/jam)\n   - **Lokasi/Ruang** (contoh: Main Hall, Room A)\n   - **Pembicara** (nama narasumber/moderator)\n5. Ulangi hingga seluruh rangkaian acara tersusun rapi sesuai urutan waktu\n\n## Contoh Kerangka Rundown Seminar IT\n\n| Waktu | Sesi | Lokasi | PIC/Pembicara |\n|---|---|---|---|\n| 08.00 – 08.30 | Registrasi & Check-in Peserta | Lobby | Tim Registrasi |\n| 08.30 – 08.40 | Pembukaan & Sambutan | Main Hall | MC |\n| 08.40 – 09.20 | Keynote: Tren Teknologi 2026 | Main Hall | Keynote Speaker |\n| 09.20 – 10.00 | Sesi 1: Cloud & DevOps | Main Hall | Narasumber 1 |\n| 10.00 – 10.15 | Coffee Break | Foyer | Tim Konsumsi |\n| 10.15 – 10.55 | Sesi 2: Keamanan Siber | Main Hall | Narasumber 2 |\n| 10.55 – 11.35 | Sesi 3: AI & Otomasi | Main Hall | Narasumber 3 |\n| 11.35 – 12.05 | Panel Diskusi & Q&A | Main Hall | Moderator + Narasumber |\n| 12.05 – 12.15 | Penutupan & Doorprize | Main Hall | MC |\n\n> Durasi di atas hanya contoh — silakan sesuaikan dengan jumlah sesi dan narasumber Anda.\n\n## Tips Integrasi dengan Fitur Lain\n\n- **Tasks & Tim Panitia** — pecah rundown menjadi tugas per divisi (registrasi, konsumsi, acara) agar status *Todo / In Progress / Done* terpantau\n- **Budgets & Keuangan** — catat estimasi biaya tiap sesi (honor narasumber, konsumsi, sewa ruang) supaya tidak over-budget\n- **Attendees & Tiket** — pantau jumlah pendaftar untuk memperkirakan kebutuhan kursi dan konsumsi\n- **Check-in Scanner** — pastikan sesi Registrasi di rundown sinkron dengan jam operasional scanner QR di pintu masuk\n- **Download Kalender (.ics)** — peserta bisa menyimpan jadwal acara ke Google/Apple Calendar\n\nJika ada detail rundown yang ingin Anda susun (misalnya sesi workshop paralel di beberapa ruangan), atau butuh bantuan terkait pengaturan event di PlanEvent, silakan sampaikan. Untuk kendala teknis akun atau event, Anda juga bisa menggunakan **Live CS Chat** di pojok kanan bawah.', 0, 0, '2026-10-28 20:13:56', '2026-10-28 20:13:56'),
(11, 14, 'conv_2385c032-4ed8-421b-81fb-119e104a9ea8', 'user', 'jadi apa yang bisa kamu bantu', 0, 0, '2026-10-28 20:14:50', '2026-10-28 20:14:50'),
(12, 14, 'conv_2385c032-4ed8-421b-81fb-119e104a9ea8', 'assistant', 'Halo! Saya **PlanEvent Assistant**, asisten virtual resmi platform **PlanEvent**. Saya bisa membantu Anda dengan:\n\n## 🎟️ Untuk Peserta (Participant)\n- **Discover Events** — cara menjelajahi event berdasarkan kategori, tanggal, dan lokasi\n- **Pendaftaran & Pembayaran** — alur mendaftar tiket gratis maupun berbayar\n- **My Events & Digital Ticket** — akses tiket dengan QR Code untuk check-in\n- **Download Kalender (.ics)** — menyimpan jadwal event ke Google/Apple Calendar\n- **Notifikasi** — info update status pendaftaran dan akun\n- **Live CS Chat** — panduan menghubungi agen CS manusia via widget kanan bawah\n\n## 🗂️ Untuk Organizer (Workspace)\n- **Events Management** — membuat, mengedit, publikasi, dan statistik acara\n- **Schedules & Rundown** — mengatur susunan acara per menit/jam, lokasi, pembicara\n- **Tasks & Tim Panitia** — pembagian tugas dengan status *Todo / In Progress / Done*\n- **Budgets & Keuangan** — pencatatan estimasi vs pengeluaran aktual\n- **Attendees & Tiket** — memantau daftar peserta terdaftar\n- **Check-in Scanner** — scan QR Code peserta real-time di lokasi acara\n\n## 🚀 Menjadi Organizer\n- Pengajuan lewat menu **\"Become Organizer\"**\n- **Syarat:** nama organisasi/komunitas, deskripsi profil, unggah dokumen identitas (KTP) + portfolio/SK\n- **Verifikasi:** 1×24 s.d. 2×24 jam kerja oleh tim Verifikator Admin PlanEvent\n\n---\n\nSilakan sebutkan kendala atau pertanyaan Anda — misalnya *\"tiket saya belum muncul\"*, *\"cara bikin rundown\"*, atau *\"apa syarat upgrade jadi organizer\"* — dan saya bantu langkah-langkahnya. 😊', 0, 0, '2026-10-28 20:14:50', '2026-10-28 20:14:50'),
(13, 28, 'conv_4b0991cf-3215-4a71-9ad9-41b840a5e6e7', 'user', 'apakah pembayaran bisa batal kalo akses internet nyah terputus ?', 0, 0, '2026-10-29 09:52:47', '2026-10-29 09:52:47'),
(14, 28, 'conv_4b0991cf-3215-4a71-9ad9-41b840a5e6e7', 'assistant', 'Halo Fadlan! 👋 Pertanyaan bagus banget, ini sering ditanyakan peserta.\n\nJawaban singkatnya: **tergantung di tahap mana koneksi terputus.** Berikut panduannya:\n\n**1. Kalau internet putus SEBELUM kamu menekan tombol \"Bayar / Konfirmasi\"**\n✅ Transaksi belum terbentuk sama sekali. Tidak ada tagihan, tidak ada dana terpotong. Kamu bisa login lagi nanti dan mengulang proses pendaftaran dari awal dengan aman.\n\n**2. Kalau putus SAAT proses pembayaran berjalan (setelah klik Bayar)**\n⚠️ Ini zona abu-abu. Dua kemungkinan:\n- **Pembayaran gagal** → status tiket tetap *Pending*, dan biasanya otomatis kedaluwarsa dalam batas waktu tertentu. Dana tidak terpotong.\n- **Pembayaran sebenarnya berhasil di sisi payment gateway, tapi halaman PlanEvent gagal memuat konfirmasi** → dana bisa terpotong walau kamu melihat layar error. **Jangan panik dan jangan bayar ulang langsung.**\n\n**Langkah aman yang wajib kamu lakukan:**\n1. **Jangan langsung ulangi pembayaran** — cek dulu status tiketmu di menu **\"My Tickets\" / \"Tiket Saya\"**.\n2. Tunggu 5–15 menit, lalu refresh. Status biasanya ter-update otomatis setelah gateway mengirim notifikasi ke sistem PlanEvent.\n3. Kalau status masih *Pending* padahal dana sudah terpotong → hubungi **organizer event** (bukan panitia kampus, tapi penyelenggara yang tertera di halaman event) atau support PlanEvent, sertakan **bukti transaksi + ID pesanan**.\n4. Kalau status berubah jadi *Paid/Success* → tiketmu aman, tinggal buka halaman tiket untuk QR code-nya.\n\n**Tips biar aman:**\n- Pastikan sinyal stabil sebelum klik bayar\n- Jangan tutup tab di tengah proses\n- Simpan screenshot bukti pembayaran sampai tiket diterima\n\nMau aku bantu carikan event yang cocok untukmu sekalian? Kalau iya, kamu sekarang berada di kota/daerah mana? 📍', 0, 0, '2026-10-29 09:52:47', '2026-10-29 09:52:47'),
(15, 28, 'conv_4b0991cf-3215-4a71-9ad9-41b840a5e6e7', 'user', 'baik aku akan coba', 0, 0, '2026-10-29 16:57:53', '2026-10-29 16:57:53'),
(16, 28, 'conv_4b0991cf-3215-4a71-9ad9-41b840a5e6e7', 'assistant', 'Siap, semangat! 🎉\n\nKalau kamu mau mulai, langkahnya gampang banget:\n\n1. **Buka menu \"Discover Events\"** di PlanEvent\n2. **Pilih event** yang menarik buat kamu — tinggal klik detailnya untuk lihat deskripsi, tanggal, lokasi, dan harga tiket\n3. **Klik \"Daftar\" / \"Beli Tiket\"**, isi data yang diminta, lalu selesaikan\n4. **Simpan bukti pendaftaran/tiket** — biasanya muncul di menu tiket atau riwayat pendaftaran kamu\n\nKalau di tengah jalan ada yang bingung — misalnya cara daftar, tiket tidak muncul, atau mau ganti data — tinggal bilang aja, nanti aku bantu arahkan. 📍\n\nOh iya, kamu sekarang berada di kota atau daerah mana? Biar aku bisa bantu carikan event PlanEvent yang paling dekat dan pas buat kamu. 😊', 0, 0, '2026-10-29 16:57:53', '2026-10-29 16:57:53'),
(17, 28, 'conv_4b0991cf-3215-4a71-9ad9-41b840a5e6e7', 'user', 'kalo gx bisa aku bisa lapor ke cs ?', 0, 0, '2026-10-29 17:01:34', '2026-10-29 17:01:34'),
(18, 28, 'conv_4b0991cf-3215-4a71-9ad9-41b840a5e6e7', 'assistant', 'Tentu, boleh banget! 😊 Kalau ada kendala yang memang tidak bisa saya bantu selesaikan (misalnya masalah pembayaran, akun terkunci, atau sengketa dengan organizer), kamu bisa langsung lapor ke **Customer Service PlanEvent** lewat:\n\n- Menu **Help / Bantuan** di dashboard PlanEvent → pilih **Hubungi CS**\n- Atau lewat fitur **Live Chat / Tiket Bantuan** yang tersedia di halaman Support\n\nCS kami bisa menangani hal-hal yang bersifat teknis akun dan transaksi.\n\nTapi sebelum itu, ceritakan dulu kendalanya ke saya — mungkin masih bisa saya bantu arahkan di sini. Misalnya:\n\n- Mau daftar event tapi bingung caranya\n- Tiket belum masuk setelah mendaftar\n- Mau tahu event apa saja yang sedang aktif\n- Pertanyaan seputar peran sebagai Participant\n\nKalau soal rekomendasi event, kamu sekarang berada di kota mana? Nanti saya carikan event PlanEvent yang paling dekat dan pas untukmu 📍', 0, 0, '2026-10-29 17:01:34', '2026-10-29 17:01:34'),
(19, 30, 'conv_b45c7b54-1905-4df8-a068-ded4e99f680b', 'user', 'Kapanevenspot KARaWang b', 0, 0, '2026-10-31 07:53:13', '2026-10-31 07:53:13'),
(20, 30, 'conv_b45c7b54-1905-4df8-a068-ded4e99f680b', 'assistant', '[req_fde30885] [glm-5.21]\n**Request flagged as abnormal / abusive — a usage penalty has been charged**\n\nWhy this request was flagged:\n- Requested model id \'glm-5.21\' is not a registered model.\n\nWhy this harms us:\n- Requests like this are fired at our server continuously and we get nothing useful out of them.\n- They burn through the server\'s per-minute request budget (RPM) that real traffic needs.\n- In some cases they push up the server\'s CPU and RAM usage, degrading the service for everyone else.\n- Because there is no legitimate result, this usage is billed back as a penalty to discourage it.\n\nPenalty applied to THIS request: 100%.\n- At 100% the charge is 1,000,000 input / 1,000,000 output / 1,000,000 cache tokens.\n- At 100% you are charged 1000000 input / 1000000 output / 1000000 cache tokens.\n- No valid model was hit, so no model multiplier applies (penalty tokens are charged as-is).\n\nPenalty rules and their charges:\n⚠️ [VIOLATED] Guessing model IDs (sending a model id that is not registered): 500% if the id is longer than 30 characters, otherwise 100%.\n• Oversized / garbage model field (a non-string model value, or a model id longer than 200 characters): 500%.\n• Abnormal values for max_tokens / max_completion_tokens / temperature (e.g. a value below -1, or a non-numeric value): 100%.\n\nStop sending these requests. Use a registered model id and valid parameters, and do not probe the API with automated/garbage payloads.\nRequest ID: req_fde30885', 0, 0, '2026-10-31 07:53:13', '2026-10-31 07:53:13'),
(21, 29, 'conv_3566bc7a-b1c9-4f99-b758-844a25684184', 'user', 'apah event  sport center karawang itu ada?', 0, 0, '2026-10-31 07:54:48', '2026-10-31 07:54:48'),
(22, 29, 'conv_3566bc7a-b1c9-4f99-b758-844a25684184', 'assistant', '[req_f9710314] [glm-5.21]\n**Request flagged as abnormal / abusive — a usage penalty has been charged**\n\nWhy this request was flagged:\n- Requested model id \'glm-5.21\' is not a registered model.\n\nWhy this harms us:\n- Requests like this are fired at our server continuously and we get nothing useful out of them.\n- They burn through the server\'s per-minute request budget (RPM) that real traffic needs.\n- In some cases they push up the server\'s CPU and RAM usage, degrading the service for everyone else.\n- Because there is no legitimate result, this usage is billed back as a penalty to discourage it.\n\nPenalty applied to THIS request: 100%.\n- At 100% the charge is 1,000,000 input / 1,000,000 output / 1,000,000 cache tokens.\n- At 100% you are charged 1000000 input / 1000000 output / 1000000 cache tokens.\n- No valid model was hit, so no model multiplier applies (penalty tokens are charged as-is).\n\nPenalty rules and their charges:\n⚠️ [VIOLATED] Guessing model IDs (sending a model id that is not registered): 500% if the id is longer than 30 characters, otherwise 100%.\n• Oversized / garbage model field (a non-string model value, or a model id longer than 200 characters): 500%.\n• Abnormal values for max_tokens / max_completion_tokens / temperature (e.g. a value below -1, or a non-numeric value): 100%.\n\nStop sending these requests. Use a registered model id and valid parameters, and do not probe the API with automated/garbage payloads.\nRequest ID: req_f9710314', 0, 0, '2026-10-31 07:54:48', '2026-10-31 07:54:48'),
(23, 29, 'conv_3566bc7a-b1c9-4f99-b758-844a25684184', 'user', 'halo ai', 0, 0, '2026-10-31 08:03:28', '2026-10-31 08:03:28'),
(24, 29, 'conv_3566bc7a-b1c9-4f99-b758-844a25684184', 'assistant', 'Halo, Fadlan! 👋 Selamat datang di **PlanEvent Assistant**.\n\nSaya siap membantu Anda dengan segala hal seputar PlanEvent, misalnya:\n\n- **Rekomendasi event** yang sedang aktif di katalog\n- **Informasi tiket** dan cara mendaftar\n- **Panduan fitur** untuk pengguna maupun penyelenggara (organizer)\n- **Pengelolaan event** sebagai Superadmin\n\nAda yang bisa saya bantu hari ini? 😊', 0, 0, '2026-10-31 08:03:28', '2026-10-31 08:03:28'),
(53, 29, 'conv_3566bc7a-b1c9-4f99-b758-844a25684184', 'user', 'cek', 0, 0, '2026-11-04 02:24:54', '2026-11-04 02:24:54'),
(54, 29, 'conv_3566bc7a-b1c9-4f99-b758-844a25684184', 'assistant', 'Halo, Fadlan! 👋 Saya di sini dan siap membantu kamu seputar PlanEvent.\n\nAda yang bisa saya bantu? Misalnya:\n- Mencari **rekomendasi event** terdekat\n- Pertanyaan soal **pendaftaran & tiket**\n- Info **fitur platform** PlanEvent\n\nSilakan ketik pertanyaanmu ya! 😊', 0, 0, '2026-11-04 02:24:54', '2026-11-04 02:24:54');

-- --------------------------------------------------------

--
-- Table structure for table `budget_categories`
--

CREATE TABLE `budget_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `budget_categories`
--

INSERT INTO `budget_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Venue', 'Biaya yang berkaitan dengan tempat pelaksanaan event.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(2, 'Equipment', 'Biaya perlengkapan dan peralatan event.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(3, 'Consumption', 'Biaya makanan dan minuman.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(4, 'Promotion', 'Biaya promosi dan publikasi event.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(5, 'Transportation', 'Biaya transportasi yang berkaitan dengan event.', '2026-10-05 01:08:19', '2026-10-05 01:08:19');

-- --------------------------------------------------------

--
-- Table structure for table `budget_records`
--

CREATE TABLE `budget_records` (
  `id` bigint UNSIGNED NOT NULL,
  `event_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `type` enum('income','expense') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `checkins`
--

CREATE TABLE `checkins` (
  `id` bigint UNSIGNED NOT NULL,
  `event_pass_id` bigint UNSIGNED NOT NULL,
  `checked_in_at` datetime NOT NULL,
  `checkin_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `checkins`
--

INSERT INTO `checkins` (`id`, `event_pass_id`, `checked_in_at`, `checkin_status`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11-18 09:10:01', 'valid', '2026-11-18 02:10:01', '2026-11-18 02:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `email_otps`
--

CREATE TABLE `email_otps` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'registration',
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_otps`
--

INSERT INTO `email_otps` (`id`, `email`, `otp`, `type`, `expires_at`, `created_at`, `updated_at`) VALUES
(8, 'participant@test.com', '697902', 'registration', '2026-10-28 05:33:14', '2026-10-28 05:23:14', '2026-10-28 05:23:14'),
(26, 'yuzhongxyz765@gmail.com', '341422', 'registration', '2026-10-29 00:35:16', '2026-10-29 00:25:16', '2026-10-29 00:25:16');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `organizer_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `quota` int UNSIGNED DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guidebook_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `scanner_token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scanner_passcode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `legal_documents` json DEFAULT NULL,
  `pic_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `submission_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `rejection_reason` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rejection_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `verified_by` bigint UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `organizer_id`, `category_id`, `name`, `event_date`, `start_time`, `end_time`, `location`, `price`, `quota`, `description`, `image`, `guidebook_path`, `status`, `scanner_token`, `scanner_passcode`, `legal_documents`, `pic_name`, `pic_phone`, `submission_notes`, `rejection_reason`, `rejection_notes`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(3, 31, 2, 'Karawang Educataion Fair', '2026-11-18', '10:00:00', '17:00:00', 'SMAN 3 KARAWANG  BARAT', 10000.00, NULL, 'Event yang menyatukan berbagai Sekolah tingkat SMA di kabupaten Karawang', 'event_1794967171_Am6hHo.jpg', NULL, 'draft', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-18 01:59:31', '2026-11-18 01:59:31'),
(4, 31, 2, 'Karawang Educataion Fair', '2026-11-18', '10:00:00', '17:00:00', 'SMAN 3 KARAWANG  BARAT', 10000.00, NULL, 'Event yang menyatukan berbagai Sekolah tingkat SMA di kabupaten Karawang', 'event_1794967172_kBbwcY.jpg', NULL, 'pending_review', NULL, NULL, '[{\"key\": \"surat_izin\", \"url\": \"https://corner-dill-overcome.ngrok-free.dev/storage/event_letters/4/surat_izin_1794967380_LvBga8.docx\", \"mime\": \"application/vnd.openxmlformats-officedocument.wordprocessingml.document\", \"path\": \"event_letters/4/surat_izin_1794967380_LvBga8.docx\", \"size\": 1538332, \"title\": \"Surat Permohonan Izin Kegiatan Resmi\", \"file_name\": \"surat_izin_1794967380_LvBga8.docx\", \"uploaded_at\": \"2026-11-18 09:03:00\", \"original_name\": \"Activity Lab 11 (Sesi 11).docx\"}, {\"key\": \"surat_tempat\", \"url\": \"https://corner-dill-overcome.ngrok-free.dev/storage/event_letters/4/surat_tempat_1794967380_SeTZy5.png\", \"mime\": \"image/png\", \"path\": \"event_letters/4/surat_tempat_1794967380_SeTZy5.png\", \"size\": 882079, \"title\": \"Surat Izin Penggunaan Tempat / Venue\", \"file_name\": \"surat_tempat_1794967380_SeTZy5.png\", \"uploaded_at\": \"2026-11-18 09:03:00\", \"original_name\": \"foto-photo-booth (2).png\"}, {\"key\": \"sptjm\", \"url\": \"https://corner-dill-overcome.ngrok-free.dev/storage/event_letters/4/sptjm_1794967380_CMHSxg.pdf\", \"mime\": \"application/pdf\", \"path\": \"event_letters/4/sptjm_1794967380_CMHSxg.pdf\", \"size\": 1746301, \"title\": \"Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) Bermaterai\", \"file_name\": \"sptjm_1794967380_CMHSxg.pdf\", \"uploaded_at\": \"2026-11-18 09:03:00\", \"original_name\": \"5C00B14D-48C6-4F78-8386-61A7B0C350EC (1).pdf\"}, {\"key\": \"proposal\", \"url\": \"https://corner-dill-overcome.ngrok-free.dev/storage/event_letters/4/proposal_1794967380_Txe3rM.jpg\", \"mime\": \"image/jpeg\", \"path\": \"event_letters/4/proposal_1794967380_Txe3rM.jpg\", \"size\": 34888, \"title\": \"Proposal & Susunan Acara (Rundown) Resmi\", \"file_name\": \"proposal_1794967380_Txe3rM.jpg\", \"uploaded_at\": \"2026-11-18 09:03:00\", \"original_name\": \"\'All Quiet on the Western Front\' leads nominations at BAFTA _ The Express Tribune.jpg\"}]', 'ghailan', '0812345678', NULL, NULL, NULL, 20, '2026-11-18 02:04:48', '2026-11-18 01:59:32', '2026-11-18 03:23:54');

-- --------------------------------------------------------

--
-- Table structure for table `event_categories`
--

CREATE TABLE `event_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_categories`
--

INSERT INTO `event_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Seminar', 'Kegiatan seminar dan pemaparan materi.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(2, 'Workshop', 'Kegiatan pelatihan dan praktik langsung.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(3, 'Conference', 'Kegiatan konferensi dengan beberapa sesi.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(4, 'Competition', 'Kegiatan perlombaan atau kompetisi.', '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(5, 'Festival', 'Kegiatan festival dan hiburan.', '2026-10-05 01:08:19', '2026-10-05 01:08:19');

-- --------------------------------------------------------

--
-- Table structure for table `event_passes`
--

CREATE TABLE `event_passes` (
  `id` bigint UNSIGNED NOT NULL,
  `registration_id` bigint UNSIGNED NOT NULL,
  `pass_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `issued_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_passes`
--

INSERT INTO `event_passes` (`id`, `registration_id`, `pass_code`, `qr_token`, `issued_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'PE-261118-0001', '9972a723-743f-4fc7-aaaa-f9c2cc06cc55', '2026-11-18 09:07:15', '2026-11-18 02:07:15', '2026-11-18 02:07:15');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_10_01_010000_create_users_table', 1),
(4, '2026_10_01_014633_create_event_categories_table', 1),
(5, '2026_10_01_014717_create_budget_categories_table', 1),
(6, '2026_10_01_014812_create_events_table', 1),
(7, '2026_10_01_014827_create_registrations_table', 1),
(8, '2026_10_01_015038_create_tasks_table', 1),
(9, '2026_10_01_015050_create_schedules_table', 1),
(10, '2026_10_01_015137_create_budget_records_table', 1),
(11, '2026_10_01_015230_create_event_passes_table', 1),
(12, '2026_10_01_015244_create_checkins_table', 1),
(13, '2026_10_01_025308_create_organizer_requests_table', 1),
(14, '2026_10_09_092254_add_price_and_image_to_events_table', 2),
(15, '2026_10_28_021340_add_email_verified_at_to_users_table', 3),
(16, '2026_10_28_021350_create_email_otps_table', 3),
(17, '2026_10_28_035925_create_admin_activity_logs_and_update_roles_table', 4),
(18, '2026_10_28_045700_add_remember_token_to_users_table', 5),
(19, '2026_10_28_063720_add_rejection_reason_to_organizer_requests_table', 6),
(20, '2026_10_28_064342_create_support_chats_table', 7),
(21, '2026_10_28_065051_add_documents_to_organizer_requests_table', 8),
(22, '2026_10_28_113602_create_ai_chats_and_caches_table', 9),
(23, '2026_10_28_123316_create_support_tickets_table', 10),
(24, '2026_10_28_125815_create_ai_chat_conversations_table', 11),
(25, '2026_10_29_035056_add_profile_fields_to_users_table', 12),
(26, '2026_10_29_050000_create_social_moderation_verification_tables', 13),
(27, '2026_10_29_152314_add_legal_documents_and_verification_to_events_table', 14),
(28, '2026_10_29_160000_create_vip_subscriptions_table', 15),
(29, '2026_10_30_000720_add_payment_fields_to_registrations_table', 16),
(30, '2026_10_30_002413_add_scanner_token_to_events_table', 17),
(31, '2026_11_17_235850_add_guidebook_path_to_events_table', 18),
(32, '2026_11_18_092619_add_quota_to_events_table', 19);

-- --------------------------------------------------------

--
-- Table structure for table `organizer_requests`
--

CREATE TABLE `organizer_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `documents` json DEFAULT NULL,
  `rejection_reason` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rejection_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `reviewed_by` bigint UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `organizer_requests`
--

INSERT INTO `organizer_requests` (`id`, `user_id`, `status`, `reason`, `documents`, `rejection_reason`, `rejection_notes`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, 24, 'approved', 'Organization: zodiak | Phone: 081234567890 | Document: Potret Resmi Pria Berjasa dengan Medali.png, Dasbor LMS dengan Tugas Tertunda 500.png | aa', '[{\"mime\": \"image/png\", \"name\": \"Potret Resmi Pria Berjasa dengan Medali.png\", \"path\": \"organizer_documents/8cowcuiC4HNCNyhqCqH6QXXrxuyEuFqgxBVLOwi0.png\", \"size\": 2160931}, {\"mime\": \"image/png\", \"name\": \"Dasbor LMS dengan Tugas Tertunda 500.png\", \"path\": \"organizer_documents/cXYOTmjym9uEeYAbz39QMa9d57gyuZ3Q8Gl4jeQs.png\", \"size\": 1394963}]', NULL, NULL, 20, '2026-11-18 00:32:02', '2026-11-17 17:31:04', '2026-11-17 17:32:02');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint UNSIGNED NOT NULL,
  `event_id` bigint UNSIGNED NOT NULL,
  `participant_id` bigint UNSIGNED NOT NULL,
  `status` enum('pending','confirmed','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `order_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `payment_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `snap_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `registered_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `event_id`, `participant_id`, `status`, `order_id`, `amount`, `payment_status`, `snap_token`, `payment_type`, `paid_at`, `registered_at`, `created_at`, `updated_at`) VALUES
(1, 4, 26, 'confirmed', 'TIKET-EVT4-U26-20261118090643', 10000.00, 'settlement', 'b537db71-0702-41aa-a2f8-14150616b694', NULL, '2026-11-18 02:07:15', '2026-11-18 09:06:43', NULL, '2026-11-18 02:07:15');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint UNSIGNED NOT NULL,
  `event_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `schedule_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `event_id`, `title`, `schedule_date`, `start_time`, `end_time`, `location`, `description`, `created_at`, `updated_at`) VALUES
(3, 3, 'Pembukaan & Registrasi', '2026-11-18', '08:00:00', '09:00:00', 'SMAN 3 KARAWANG  BARAT', '', '2026-11-18 01:59:31', '2026-11-18 01:59:31'),
(4, 3, 'Sesi Acara Utama', '2026-11-18', '09:00:00', '12:00:00', 'SMAN 3 KARAWANG  BARAT', '', '2026-11-18 01:59:31', '2026-11-18 01:59:31'),
(5, 4, 'Pembukaan & Registrasi', '2026-11-18', '08:00:00', '09:00:00', 'SMAN 3 KARAWANG  BARAT', '', '2026-11-18 01:59:32', '2026-11-18 01:59:32'),
(6, 4, 'Sesi Acara Utama', '2026-11-18', '09:00:00', '12:00:00', 'SMAN 3 KARAWANG  BARAT', '', '2026-11-18 01:59:32', '2026-11-18 01:59:32');

-- --------------------------------------------------------

--
-- Table structure for table `support_chats`
--

CREATE TABLE `support_chats` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pusat Bantuan PlanEvent',
  `status` enum('open','answered','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_chats`
--

INSERT INTO `support_chats` (`id`, `user_id`, `subject`, `status`, `assigned_to`, `last_message_at`, `created_at`, `updated_at`) VALUES
(1, 18, 'Bantuan Langsung PlanEvent', 'open', NULL, '2026-11-18 01:50:06', '2026-11-18 01:50:06', '2026-11-18 01:50:06');

-- --------------------------------------------------------

--
-- Table structure for table `support_messages`
--

CREATE TABLE `support_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `support_chat_id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED DEFAULT NULL,
  `sender_type` enum('user','bot','agent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `support_messages`
--

INSERT INTO `support_messages` (`id`, `support_chat_id`, `sender_id`, `sender_type`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'bot', 'Halo Kak Ibnu! 👋 Ada yang bisa saya bantu seputar pendaftaran organizer, pembelian tiket, atau kendala lainnya di PlanEvent?', 1, '2026-11-18 01:50:07', '2026-11-18 01:50:07');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_number` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `support_chat_id` bigint UNSIGNED DEFAULT NULL,
  `created_by_admin_id` bigint UNSIGNED DEFAULT NULL,
  `assigned_to_id` bigint UNSIGNED DEFAULT NULL,
  `category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `priority` enum('low','medium','high','urgent') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `status` enum('open','in_progress','resolved','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `subject` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `resolution_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_replied_at` timestamp NULL DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_ticket_messages`
--

CREATE TABLE `support_ticket_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `support_ticket_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `sender_role` enum('user','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_internal_note` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint UNSIGNED NOT NULL,
  `event_id` bigint UNSIGNED NOT NULL,
  `assigned_to` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `deadline` date NOT NULL,
  `status` enum('pending','in_progress','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `progress` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timezone` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'participant',
  `account_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `suspension_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `suspended_at` timestamp NULL DEFAULT NULL,
  `suspended_by` bigint UNSIGNED DEFAULT NULL,
  `is_verified_badge` tinyint(1) NOT NULL DEFAULT '0',
  `verification_status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `verification_type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_id_card` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `verification_applied_at` timestamp NULL DEFAULT NULL,
  `subscription_tier` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subscription_expires_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `avatar`, `phone`, `location`, `timezone`, `password`, `role`, `account_status`, `suspension_reason`, `suspended_at`, `suspended_by`, `is_verified_badge`, `verification_status`, `verification_type`, `verification_id_card`, `verification_notes`, `verification_applied_at`, `subscription_tier`, `subscription_expires_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$xZstEIyH0RwzQeAluelgZOZrHq9SLUGKc84WKcdBqmpRNYbeE.3/q', 'admin', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:15', '2026-10-05 01:08:15'),
(2, 'Organizer', 'organizer@example.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$X27fUiVjUoIm0l0plVC/WeHz1r1yajttTdNmcaarKA040cOhxCQQy', 'organizer', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:15', '2026-10-05 01:08:15'),
(3, 'Mr. Nels Kassulke', 'participant3@example.com', '2026-10-28 23:48:33', NULL, NULL, NULL, NULL, '$2y$12$15gxB3De7F3rIrzZKETTPejiLzQsYaTPKcjsjQHjdM5Gh.fJovF0S', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-28 23:49:04'),
(4, 'Billy Boyle', 'tevin35@example.net', NULL, NULL, NULL, NULL, NULL, '$2y$12$qCBNMVCIhzvsOI0sRpNqqOTpay3oeynjkbf8oCGBVAdZ1SBaaWTxq', 'organizer', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(5, 'Maud Wyman', 'leannon.zelma@example.org', NULL, NULL, NULL, NULL, NULL, '$2y$12$YfqjpNki9pVmzKUadlOvB.TFEiQxY14bK0SDkoWipPTb1uWexHxUK', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(6, 'Otho Wilkinson Jr.', 'mosciski.morton@example.org', NULL, NULL, NULL, NULL, NULL, '$2y$12$8/QBnk/oJqq67D8H00Oa4OLRI2omPP2dHg5DomGxnZv6.233I59DK', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(7, 'Wilmer Bergnaum III', 'amparo.considine@example.org', NULL, NULL, NULL, NULL, NULL, '$2y$12$eA9R.VekMu2Ud7Gy5iiJ6efwuRVLVccsFRdSbbSdrCOnJvOPKynFy', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(8, 'Opal Kautzer PhD', 'cristian35@example.org', NULL, NULL, NULL, NULL, NULL, '$2y$12$/YVThBm3/kH6kYxAYp5dVenZpOQfwKWdePAPdHsAq6FYU7h2Ol9iK', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(9, 'Lamont Bednar', 'colton74@example.net', NULL, NULL, NULL, NULL, NULL, '$2y$12$y1Zehlsk/5Bv00leO7XykOf6/MW0Oy9wBBhgxJzZ91pFyadAOBlw6', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(10, 'Dr. Clement Sauer', 'damore.katherine@example.org', NULL, NULL, NULL, NULL, NULL, '$2y$12$Jp8Q5K90YQI//Je0nvcrzeMH2eSvVRYsd7jEnD0Vd8eRv7cQ92iMe', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(11, 'Kyler Koch', 'wunsch.madge@example.net', NULL, NULL, NULL, NULL, NULL, '$2y$12$5YdoL/UwcbT.6KxitBkTf.H83D5f6fmbWUfe98ugJ3TLOtHl40RCW', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(12, 'Dr. Nolan Blanda', 'ron.labadie@example.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$0AcPDxt/Rk8QWNPq3kIWOeVo96SpWGHcrpyMI8AtcEGdBITkIYE5e', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-05 01:08:19', '2026-10-05 01:08:19'),
(13, 'deden hardware', 'denhardware@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$dO19AOMXqLMkpMKCSK7J.OFWy4wX/wXz1wSzTBDBFn0dk6Uq87M2S', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-27 19:02:40', '2026-10-27 19:02:40'),
(14, 'Zakaria citayem', 'zakariasanjaya77@gmail.com', '2026-10-27 19:46:55', 'avatars/oDm8J43gBy9CJdzlkNbXMkmHz1Q7jhb1eAGbSFMB.jpg', '088296487122', 'karawang', 'Asia/Jakarta (WIB)', '$2y$12$j4gbR3ei/aQLqcfc595e0uuP9tQd.PNlNb8/ICo0NJxzNQFE6Uz6y', 'organizer', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, 'vM4OnLBpBmXshKhLqddeFm9XcCuzW0jn1HYK4QjBChxC53H3NNgiQg5PIHse', '2026-10-27 19:32:43', '2026-10-28 21:16:59'),
(16, 'CS Support Staff', 'daffa@gmail.com', '2026-10-27 21:03:54', NULL, NULL, NULL, NULL, '$2y$12$bhfuFXzTDBvb8ixmq7.kcerplDAGElgfrYqkRiXc250cfQKZsDNCG', 'admin_cs', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-27 21:03:54', '2026-10-28 00:15:31'),
(17, 'Organizer Verifier Staff', 'naufal@gmail.com', '2026-10-27 21:03:55', NULL, NULL, NULL, NULL, '$2y$12$APUQFORjaVqxIIIpeK4SmOhUGeLr5oq3gHb185PPGm7n//3yBCaka', 'admin_verifier', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, '07KBpt7TArGLTAQd3Oes46UlsghNJQ8ii3DmZh48CZismQTMn60bHa3FbQvX', '2026-10-27 21:03:55', '2026-10-27 23:17:00'),
(18, 'Ibnu', 'ibnuguntur178@gmail.com', '2026-10-27 21:33:49', NULL, NULL, NULL, NULL, '$2y$12$0KI0YhNygsqIDm.QA9oR9O3y18e//mYm5PZ85Y3L7QJvkD96gBz6K', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, 'IMM5hEx8d0uk8YiB27bshZLEU9voTXE37s6T3DnQmzxVjyaLWdO1LMKsdNmM', '2026-10-27 21:09:36', '2026-10-27 21:33:49'),
(20, 'zodiak6', 'zodiak6@gmail.com', '2026-10-27 21:41:31', NULL, NULL, NULL, NULL, '$2y$12$ljHVGviCC.VnLtNKtVGICej7azBtWcqvVn1vBijKI0hrPyK8MUnsa', 'superadmin', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, 'WZBDYkokGmG7hc7RHSkSPlNnm2Ud59vd18JlYFzAxIaDPC7hDBYqFdS6iv5R', '2026-10-27 21:41:31', '2026-10-27 21:41:31'),
(21, 'Participant Test', 'participant@test.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$CA2.4tAXarYZGK30uZdtQ.mymRMv0Cf3WcSRpmzez4HPG110THjq.', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-28 05:22:10', '2026-10-28 05:22:10'),
(22, 'Ghailan Daffa Irawan', 'ghailandaffai@gmail.com', '2026-10-28 20:06:18', NULL, NULL, NULL, NULL, '$2y$12$rcH9DB7Mf7yH1rUzSyCFW.erLU0mgBJImNbMOncumi6YdtyLuG6xi', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-28 19:55:34', '2026-10-28 20:06:18'),
(23, 'Wayz', 'wayzdev10@gmail.com', '2026-10-28 20:07:54', NULL, NULL, NULL, NULL, '$2y$12$z1imRIgkIwLi1pEzOOGZfeyNYiM7eDoQicYjql75PFe1tIN/VkNMG', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-28 20:07:01', '2026-10-28 20:07:54'),
(24, 'Naufal Adriansyah Maulana WO', 'naufaladriansyahmaulana07@gmail.com', '2026-11-17 17:09:43', NULL, NULL, NULL, NULL, '$2y$12$OkQFT0tSf2NChHFLa1m.qe9TFl/0aISvsF/d4.4mo8Ij5zV0754ta', 'organizer', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-28 22:43:55', '2026-11-17 17:32:02'),
(26, 'NAUFAL ADRIANSYAH MAULANA', 'naufaladriansyahmaulana7@gmail.com', '2026-11-03 15:17:00', NULL, NULL, NULL, NULL, '$2y$12$OL1rw7w0PHPJbBNhFKU35ufR9gThXtWjinJmhSrVnFYCHao8gCC/K', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-28 23:54:51', '2026-11-03 16:59:33'),
(27, 'Anjay mabar', 'yuzhongxyz765@gmail.com', NULL, NULL, NULL, NULL, NULL, '$2y$12$SybSzwzcGTv3.A.PvTa0YumZavmyuaWwxArLgoSDHFy3CKyto7ExK', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-29 00:25:16', '2026-10-29 00:25:16'),
(28, 'Fadlan Umam', 'fadlanumam08@gmail.com', '2026-10-29 08:48:32', NULL, NULL, NULL, NULL, '$2y$12$eTZXzna1olpIxfZSqDnqbeoNoZf4nPKwqQIaT.if9S3dc3ztY97p.', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, '2026-10-29 09:51:25', NULL, '2026-10-29 08:48:01', '2026-10-29 09:51:25'),
(29, 'Fadlan Umam Superadmin', 'fadlanumam21@gmail.com', '2026-10-29 09:36:14', NULL, NULL, NULL, NULL, '$2y$12$dfaT9Bb9kMk0KcHOFJhNa./uOvZOkHYNbGs.PJ2mHZr22t0l56nSG', 'superadmin', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, 'kIv5qFBBm9HvzlIft81XVlqYQyqjebSFj3eNYnds1jupq0yniS60e7ebql5t', '2026-10-29 09:36:14', '2026-11-04 01:40:47'),
(30, 'AHMAD SYAFI\'I', 'ahmads290405@gmail.com', '2026-10-31 07:44:52', NULL, NULL, NULL, NULL, '$2y$12$Oz/aFXITgCAU49Xn0564pegL0S65FxBOuvypgESyrsXxmxX.BDcZm', 'participant', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, 'vip', '2027-01-01 07:49:16', NULL, '2026-10-31 07:43:42', '2026-10-31 07:50:03'),
(31, 'ghailan', 'ghailandaffa91@gmail.com', '2026-11-10 07:03:28', NULL, NULL, NULL, NULL, '$2y$12$jlrkUZar7I9zw9hqjEGiKuolAPUivOWa2PT0eBCX4qlGkPp5Ycd6m', 'organizer', 'active', NULL, NULL, NULL, 0, 'none', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-10 06:55:03', '2026-11-16 15:38:15');

-- --------------------------------------------------------

--
-- Table structure for table `user_follows`
--

CREATE TABLE `user_follows` (
  `id` bigint UNSIGNED NOT NULL,
  `follower_id` bigint UNSIGNED NOT NULL,
  `following_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_follows`
--

INSERT INTO `user_follows` (`id`, `follower_id`, `following_id`, `created_at`, `updated_at`) VALUES
(1, 28, 14, '2026-10-29 08:49:47', '2026-10-29 08:49:47');

-- --------------------------------------------------------

--
-- Table structure for table `user_notifications`
--

CREATE TABLE `user_notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon_type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bell',
  `action_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_notifications`
--

INSERT INTO `user_notifications` (`id`, `user_id`, `type`, `title`, `message`, `icon_type`, `action_url`, `action_text`, `is_read`, `data`, `created_at`, `updated_at`) VALUES
(1, 14, 'new_follower', 'Pengikut Baru 🎉', 'Fadlan Umam mulai mengikuti akun organizer Anda di PlanEvent.', 'user', 'https://essie-methylic-nonadventurously.ngrok-free.dev/profile', 'Lihat Profil', 0, '{\"follower_id\": 28, \"follower_name\": \"Fadlan Umam\", \"follower_role\": \"participant\"}', '2026-10-29 08:49:47', '2026-10-29 08:49:47'),
(2, 28, 'vip_activated', 'Aktivasi VIP Berhasil (Simulasi Midtrans) 👑', 'Status VIP bulanan Anda telah aktif melalui simulasi Midtrans Sandbox.', 'bell', NULL, NULL, 0, NULL, '2026-10-29 09:32:33', '2026-10-29 09:32:33'),
(3, 28, 'vip_cancelled', 'Status VIP Dinonaktifkan', 'Status VIP akun Anda telah dinonaktifkan oleh administrator. Alasan: Dibatalkan karena bukti transfer/transaksi Midtrans tidak sah atau terindikasi fraud.', 'bell', NULL, NULL, 0, NULL, '2026-10-29 09:38:13', '2026-10-29 09:38:13'),
(4, 28, 'vip_activated', 'Selamat Datang di VIP PlanEvent! 👑', 'Status VIP bulanan Anda telah aktif. Nikmati akses prioritas, diskon eksklusif, dan lencana mahkota VIP.', 'bell', NULL, NULL, 0, NULL, '2026-10-29 09:42:25', '2026-10-29 09:42:25'),
(5, 28, 'vip_cancelled', 'Status VIP Dinonaktifkan', 'Status VIP akun Anda telah dinonaktifkan oleh administrator. Alasan: Dibatalkan oleh administrator karena transaksi tidak sah/tidak valid.', 'bell', NULL, NULL, 0, NULL, '2026-10-29 09:51:25', '2026-10-29 09:51:25'),
(6, 30, 'vip_activated', 'Selamat Datang di VIP PlanEvent! 👑', 'Status VIP bulanan Anda telah aktif. Nikmati akses prioritas, diskon eksklusif, dan lencana mahkota VIP.', 'bell', NULL, NULL, 0, NULL, '2026-10-31 07:49:16', '2026-10-31 07:49:16'),
(7, 24, 'success', 'Pengajuan Organizer Disetujui! 🎉', 'Selamat! Pengajuan Anda sebagai Organizer resmi PlanEvent telah disetujui. Buka Organizer Workspace untuk mulai membuat event pertama Anda.', 'bell', 'http://127.0.0.1:8000/organizer/dashboard', 'Buka Organizer Workspace', 0, NULL, '2026-11-17 17:32:02', '2026-11-17 17:32:02'),
(8, 24, 'event_approved', 'Event Disetujui & Resmi Tayang! 🎉', 'Selamat! Pengajuan penerbitan event \"event kampus\" telah disetujui oleh tim verifikator PlanEvent. Tiket dan detail event sekarang dapat diakses publik.', 'check', 'http://127.0.0.1:8000/organizer/events/2', 'Kelola Event', 0, '{\"event_id\": 2, \"event_name\": \"event kampus\"}', '2026-11-17 17:55:23', '2026-11-17 17:55:23'),
(9, 31, 'event_approved', 'Event Disetujui & Resmi Tayang! 🎉', 'Selamat! Pengajuan penerbitan event \"Karawang Educataion Fair\" telah disetujui oleh tim verifikator PlanEvent. Tiket dan detail event sekarang dapat diakses publik.', 'check', 'http://127.0.0.1:8000/organizer/events/4', 'Kelola Event', 0, '{\"event_id\": 4, \"event_name\": \"Karawang Educataion Fair\"}', '2026-11-18 02:04:40', '2026-11-18 02:04:40'),
(10, 31, 'event_approved', 'Event Disetujui & Resmi Tayang! 🎉', 'Selamat! Pengajuan penerbitan event \"Karawang Educataion Fair\" telah disetujui oleh tim verifikator PlanEvent. Tiket dan detail event sekarang dapat diakses publik.', 'check', 'http://127.0.0.1:8000/organizer/events/4', 'Kelola Event', 0, '{\"event_id\": 4, \"event_name\": \"Karawang Educataion Fair\"}', '2026-11-18 02:04:48', '2026-11-18 02:04:48');

-- --------------------------------------------------------

--
-- Table structure for table `vip_subscriptions`
--

CREATE TABLE `vip_subscriptions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'VIP Bulanan (1 Bulan)',
  `amount` bigint UNSIGNED NOT NULL DEFAULT '49000',
  `period_months` int NOT NULL DEFAULT '1',
  `status` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `snap_token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancelled_by` bigint UNSIGNED DEFAULT NULL,
  `cancellation_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vip_subscriptions`
--

INSERT INTO `vip_subscriptions` (`id`, `user_id`, `order_id`, `plan_name`, `amount`, `period_months`, `status`, `snap_token`, `payment_type`, `paid_at`, `cancelled_at`, `cancelled_by`, `cancellation_reason`, `created_at`, `updated_at`) VALUES
(1, 28, 'VIP-28-20261029162206', 'VIP Bulanan (1 Bulan)', 49000, 1, 'paid', NULL, 'midtrans', '2026-10-29 09:22:06', NULL, NULL, NULL, '2026-10-29 09:22:06', '2026-10-29 09:22:06'),
(2, 28, 'VIP-SIM-28-20261029163233', 'VIP Bulanan (1 Bulan)', 49000, 1, 'cancelled', NULL, 'simulated_midtrans', '2026-10-29 09:32:33', '2026-10-29 09:38:13', 29, 'Dibatalkan karena bukti transfer/transaksi Midtrans tidak sah atau terindikasi fraud.', '2026-10-29 09:32:33', '2026-10-29 09:38:13'),
(3, 28, 'VIP-28-20261029164057', 'VIP Bulanan (1 Bulan)', 49000, 1, 'pending', 'b2461ada-be75-40b5-9b42-fb3b14739de2', NULL, NULL, NULL, NULL, NULL, '2026-10-29 09:40:58', '2026-10-29 09:40:58'),
(4, 28, 'VIP-28-20261029164206', 'VIP Bulanan (1 Bulan)', 49000, 1, 'pending', 'b0bd5a06-8e65-4e39-b849-81cfc892ec62', NULL, NULL, NULL, NULL, NULL, '2026-10-29 09:42:07', '2026-10-29 09:42:07'),
(5, 30, '', 'VIP Bulanan (1 Bulan)', 49000, 1, 'paid', NULL, 'midtrans', '2026-10-31 07:50:03', '2026-10-29 09:51:25', 29, 'Dibatalkan oleh administrator karena transaksi tidak sah/tidak valid.', '2026-10-29 09:42:25', '2026-10-31 07:50:03'),
(6, 28, 'VIP-28-20261029165153', 'VIP Bulanan (1 Bulan)', 49000, 1, 'pending', '5092c4d7-e11f-420a-afc9-5c23d7b7a9b9', NULL, NULL, NULL, NULL, NULL, '2026-10-29 09:51:54', '2026-10-29 09:51:54'),
(7, 30, 'VIP-30-20261031144851', 'VIP Bulanan (1 Bulan)', 49000, 1, 'pending', '45ea55ed-9ff2-4368-b283-e64284205564', NULL, NULL, NULL, NULL, NULL, '2026-10-31 07:48:55', '2026-10-31 07:48:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_activity_logs_user_id_action_index` (`user_id`,`action`),
  ADD KEY `admin_activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `ai_chat_caches`
--
ALTER TABLE `ai_chat_caches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ai_chat_caches_prompt_hash_unique` (`prompt_hash`),
  ADD KEY `ai_chat_caches_normalized_prompt_index` (`normalized_prompt`),
  ADD KEY `ai_chat_caches_is_faq_index` (`is_faq`),
  ADD KEY `ai_chat_caches_category_index` (`category`);

--
-- Indexes for table `ai_chat_conversations`
--
ALTER TABLE `ai_chat_conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ai_chat_conversations_session_id_unique` (`session_id`),
  ADD KEY `ai_chat_conversations_user_id_foreign` (`user_id`),
  ADD KEY `ai_chat_conversations_role_type_index` (`role_type`);

--
-- Indexes for table `ai_chat_messages`
--
ALTER TABLE `ai_chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ai_chat_messages_user_id_foreign` (`user_id`),
  ADD KEY `ai_chat_messages_session_id_index` (`session_id`);

--
-- Indexes for table `budget_categories`
--
ALTER TABLE `budget_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `budget_categories_name_unique` (`name`);

--
-- Indexes for table `budget_records`
--
ALTER TABLE `budget_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `budget_records_event_id_foreign` (`event_id`),
  ADD KEY `budget_records_category_id_foreign` (`category_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `checkins`
--
ALTER TABLE `checkins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `checkins_event_pass_id_foreign` (`event_pass_id`);

--
-- Indexes for table `email_otps`
--
ALTER TABLE `email_otps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_otps_email_type_index` (`email`,`type`),
  ADD KEY `email_otps_email_index` (`email`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `events_scanner_token_unique` (`scanner_token`),
  ADD KEY `events_organizer_id_foreign` (`organizer_id`),
  ADD KEY `events_category_id_foreign` (`category_id`),
  ADD KEY `events_verified_by_foreign` (`verified_by`);

--
-- Indexes for table `event_categories`
--
ALTER TABLE `event_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_categories_name_unique` (`name`);

--
-- Indexes for table `event_passes`
--
ALTER TABLE `event_passes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_passes_pass_code_unique` (`pass_code`),
  ADD UNIQUE KEY `event_passes_qr_token_unique` (`qr_token`),
  ADD KEY `event_passes_registration_id_foreign` (`registration_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organizer_requests`
--
ALTER TABLE `organizer_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organizer_requests_user_id_foreign` (`user_id`),
  ADD KEY `organizer_requests_reviewed_by_foreign` (`reviewed_by`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registrations_event_id_participant_id_unique` (`event_id`,`participant_id`),
  ADD UNIQUE KEY `registrations_order_id_unique` (`order_id`),
  ADD KEY `registrations_participant_id_foreign` (`participant_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_event_id_foreign` (`event_id`);

--
-- Indexes for table `support_chats`
--
ALTER TABLE `support_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_chats_user_id_foreign` (`user_id`),
  ADD KEY `support_chats_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `support_messages`
--
ALTER TABLE `support_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_messages_support_chat_id_foreign` (`support_chat_id`),
  ADD KEY `support_messages_sender_id_foreign` (`sender_id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `support_tickets_ticket_number_unique` (`ticket_number`),
  ADD KEY `support_tickets_support_chat_id_foreign` (`support_chat_id`),
  ADD KEY `support_tickets_created_by_admin_id_foreign` (`created_by_admin_id`),
  ADD KEY `support_tickets_user_id_status_index` (`user_id`,`status`),
  ADD KEY `support_tickets_assigned_to_id_status_index` (`assigned_to_id`,`status`);

--
-- Indexes for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_ticket_messages_user_id_foreign` (`user_id`),
  ADD KEY `support_ticket_messages_support_ticket_id_created_at_index` (`support_ticket_id`,`created_at`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_event_id_foreign` (`event_id`),
  ADD KEY `tasks_assigned_to_foreign` (`assigned_to`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_suspended_by_foreign` (`suspended_by`);

--
-- Indexes for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_follows_follower_id_following_id_unique` (`follower_id`,`following_id`),
  ADD KEY `user_follows_following_id_foreign` (`following_id`);

--
-- Indexes for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_notifications_user_id_is_read_index` (`user_id`,`is_read`);

--
-- Indexes for table `vip_subscriptions`
--
ALTER TABLE `vip_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vip_subscriptions_order_id_unique` (`order_id`),
  ADD KEY `vip_subscriptions_user_id_foreign` (`user_id`),
  ADD KEY `vip_subscriptions_cancelled_by_foreign` (`cancelled_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `ai_chat_caches`
--
ALTER TABLE `ai_chat_caches`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `ai_chat_conversations`
--
ALTER TABLE `ai_chat_conversations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ai_chat_messages`
--
ALTER TABLE `ai_chat_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `budget_categories`
--
ALTER TABLE `budget_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `budget_records`
--
ALTER TABLE `budget_records`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `checkins`
--
ALTER TABLE `checkins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_otps`
--
ALTER TABLE `email_otps`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `event_categories`
--
ALTER TABLE `event_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_passes`
--
ALTER TABLE `event_passes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `organizer_requests`
--
ALTER TABLE `organizer_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `support_chats`
--
ALTER TABLE `support_chats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `support_messages`
--
ALTER TABLE `support_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `user_follows`
--
ALTER TABLE `user_follows`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_notifications`
--
ALTER TABLE `user_notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `vip_subscriptions`
--
ALTER TABLE `vip_subscriptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_activity_logs`
--
ALTER TABLE `admin_activity_logs`
  ADD CONSTRAINT `admin_activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ai_chat_conversations`
--
ALTER TABLE `ai_chat_conversations`
  ADD CONSTRAINT `ai_chat_conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ai_chat_messages`
--
ALTER TABLE `ai_chat_messages`
  ADD CONSTRAINT `ai_chat_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `budget_records`
--
ALTER TABLE `budget_records`
  ADD CONSTRAINT `budget_records_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `budget_categories` (`id`),
  ADD CONSTRAINT `budget_records_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

--
-- Constraints for table `checkins`
--
ALTER TABLE `checkins`
  ADD CONSTRAINT `checkins_event_pass_id_foreign` FOREIGN KEY (`event_pass_id`) REFERENCES `event_passes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`),
  ADD CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `events_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `event_passes`
--
ALTER TABLE `event_passes`
  ADD CONSTRAINT `event_passes_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `organizer_requests`
--
ALTER TABLE `organizer_requests`
  ADD CONSTRAINT `organizer_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `organizer_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  ADD CONSTRAINT `registrations_participant_id_foreign` FOREIGN KEY (`participant_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_chats`
--
ALTER TABLE `support_chats`
  ADD CONSTRAINT `support_chats_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_chats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_messages`
--
ALTER TABLE `support_messages`
  ADD CONSTRAINT `support_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_messages_support_chat_id_foreign` FOREIGN KEY (`support_chat_id`) REFERENCES `support_chats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `support_tickets_assigned_to_id_foreign` FOREIGN KEY (`assigned_to_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_tickets_created_by_admin_id_foreign` FOREIGN KEY (`created_by_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_tickets_support_chat_id_foreign` FOREIGN KEY (`support_chat_id`) REFERENCES `support_chats` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_ticket_messages`
--
ALTER TABLE `support_ticket_messages`
  ADD CONSTRAINT `support_ticket_messages_support_ticket_id_foreign` FOREIGN KEY (`support_ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_ticket_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tasks_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_suspended_by_foreign` FOREIGN KEY (`suspended_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD CONSTRAINT `user_follows_follower_id_foreign` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_follows_following_id_foreign` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_notifications`
--
ALTER TABLE `user_notifications`
  ADD CONSTRAINT `user_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vip_subscriptions`
--
ALTER TABLE `vip_subscriptions`
  ADD CONSTRAINT `vip_subscriptions_cancelled_by_foreign` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `vip_subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
