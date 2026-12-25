# 📱 PlanEvent Mobile (Expo Go)

Aplikasi mobile resmi **PlanEvent** dibangun menggunakan **React Native**, **Expo SDK 52**, dan **TypeScript**, siap dijalankan langsung di smartphone Anda menggunakan aplikasi **Expo Go**.

---

## 🌟 Fitur Utama Mobile

### 1. 🎟️ Mode Peserta (Participant)
- **Jelajah Event (Explore)**: Cari event kampus, seminar teknologi, konferensi, dan workshop dengan filter kategori interaktif.
- **Detail Event**: Lengkap dengan poster visual, info penyelenggara, rundown acara, jadwal pembicara, dan tombol pendaftaran langsung.
- **E-Tiket Digital (Pass)**: Menampilkan kartu tiket digital dengan kode unik pass, status gate, dan **QR Code E-Tiket** resmi.
- **AI Assistant 24/7**: Chatbot pintar untuk menjawab pertanyaan seputar jadwal acara, syarat pendaftaran, lokasi, dan bantuan CS.

### 2. 🛡️ Mode Organizer (Panitia Acara)
- **Organizer Dashboard Hub**: Ringkasan metrik statistik (Total Event Aktif, Total Peserta Terdaftar, Check-in Hari Ini, dan Persentase Kehadiran).
- **Live QR Scanner Gate**: Pemindai kamera langsung menggunakan `expo-camera` untuk scan QR code tiket peserta saat masuk lokasi acara.
- **Validasi Cepat**: Mencegah tiket ganda (*duplicate check-in*), memverifikasi keabsahan pass peserta secara instan.
- **Input Kode Manual**: Opsi cadangan untuk input kode tiket secara manual jika barcode buram atau saat pengujian tanpa kamera.
- **Pengalih Mode Instan (Role Switcher)**: Tombol di header dan profil untuk beralih mode Peserta ↔ Organizer dengan 1 klik.

---

## 🚀 Cara Menjalankan di Smartphone (Expo Go)

### Langkah 1: Install Expo Go di Handphone
- **Android**: Buka Google Play Store, cari dan install **Expo Go**.
- **iOS**: Buka App Store, cari dan install **Expo Go**.

### Langkah 2: Pastikan HP dan Laptop Terhubung ke Wi-Fi yang Sama
Laptop Anda berada di IP lokal: `192.168.1.9`. Pastikan HP Anda juga terhubung ke Wi-Fi yang sama agar dapat mengakses server lokal.

### Langkah 3: Jalankan Expo Server di Terminal
Buka terminal baru di folder `mobile`:
```bash
cd mobile
npx expo start
```
*(Atau `npm start`)*

### Langkah 4: Scan QR Code
- **Di Android**: Buka aplikasi **Expo Go**, pilih menu **"Scan QR code"** dan arahkan kamera ke QR code yang muncul di terminal laptop Anda.
- **Di iOS**: Buka aplikasi **Kamera bawaan iPhone**, scan QR code yang muncul di terminal, lalu klik notifikasi pop-up untuk membuka di Expo Go.

---

## 🌐 Koneksi Backend API Laravel
Aplikasi mobile telah terintegrasi dengan REST API Laravel PlanEvent di:
- `http://192.168.1.9:8000/api`
- File konfigurasi API: `mobile/constants/Config.ts`
- File layanan & mock offline: `mobile/services/api.ts`

*Catatan: Jika server backend Laravel belum aktif atau offline, aplikasi mobile secara cerdas akan otomatis menggunakan data lokal (offline fallback) sehingga seluruh fitur tetap dapat dicoba tanpa error.*

