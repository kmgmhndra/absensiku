# AbsensiKu - Sistem Presensi & Manajemen Karyawan Berbasis Web

**AbsensiKu** adalah aplikasi web modern, minimalis, dan *mobile-friendly* untuk manajemen kehadiran (presensi), jadwal *shift*, serta pengajuan cuti/izin karyawan. Aplikasi ini dirancang khusus dengan antarmuka pengguna (UI) yang bersih (clean) dan responsif, memudahkan penggunaan baik di layar desktop maupun perangkat *mobile*.

---

## 🌟 Fitur Utama

### 1. Multi-role Access Control (RBAC)
Sistem memiliki 3 level otoritas:
- **Admin**: Akses penuh ke seluruh fitur, konfigurasi perusahaan, manajemen karyawan (CRUD), persetujuan cuti/izin, serta kelola dan atur jadwal *shift* massal seluruh karyawan.
- **Manager**: Akses menengah; dapat melihat rekap absensi dan jadwal karyawan yang berada di **departemen yang sama** dengannya.
- **Karyawan**: Akses personal; dapat melakukan *clock in/out*, melihat *history* absensi, mengecek jadwal *shift* pribadi, serta mengajukan permohonan cuti/izin.

### 2. Presensi Berbasis Geolocation (Clock In / Clock Out)
- Merekam waktu masuk dan keluar secara *real-time*.
- Validasi radius kehadiran berbasis koordinat *latitude/longitude* perusahaan. Radius maksimal yang diperbolehkan diatur sebesar **100 Meter** dari titik kantor.
- Status absensi otomatis: `Hadir`, `Terlambat`, atau `Sangat Terlambat` beserta rekap durasi lembur (jika *clock out* lebih lama dari jam *shift*).

### 3. Manajemen Jadwal Shift Dinamis
- Mendukung berbagai jadwal *shift* (misal: Pagi, Siang, Malam).
- **Admin** dapat melakukan plotting jadwal massal (berdasarkan rentang tanggal, departemen, dsb.).
- **Kalender Responsif**: 
  - Tampilan desktop menyajikan grid tabel interaktif 7-hari untuk Admin dan kalender bulanan lengkap untuk Karyawan.
  - Tampilan *mobile* dirancang khusus menggunakan desain *cards* (kartu) 2 kolom agar sangat ramah layar sempit tanpa geser horizontal yang menyusahkan.

### 4. Pengajuan Cuti & Izin
- Karyawan bisa mengirim pengajuan cuti tahunan, sakit, atau izin dengan menyertakan alasan.
- Admin meninjau (*approve/reject*) pengajuan di satu tempat.

### 5. Laporan & Ekspor Data (*Coming Soon*)
- Rekapitulasi absensi mingguan/bulanan.
- Ekspor data ke format PDF atau Excel.

---

## 🛠 Teknologi yang Digunakan

- **Framework Backend:** Laravel 11 (PHP 8.2+)
- **Database:** SQLite / MySQL / PostgreSQL (bebas dikonfigurasi)
- **Frontend / Styling:** Blade Templating, Tailwind CSS v3, Alpine.js (untuk komponen UI interaktif).
- **Timezone System:** `Asia/Makassar` (WITA) sebagai standar sistem.

---

## 🚀 Cara Instalasi & Menjalankan secara Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan *AbsensiKu* di komputer Anda:

1. **Clone repositori ini**
   ```bash
   git clone https://github.com/kmgmhndra/absensiku.git
   cd absensiku
   ```

2. **Install Dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Install Dependensi Frontend (NPM)**
   ```bash
   npm install
   npm run build
   # Atau gunakan "npm run dev" jika sedang development
   ```

4. **Konfigurasi Environment**
   Salin file konfigurasi bawaan.
   ```bash
   cp .env.example .env
   ```
   Pastikan pengaturan *database* Anda di `.env` sudah benar. Secara *default*, Anda bisa menggunakan `DB_CONNECTION=sqlite` agar lebih praktis.

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Migrasi Database & Seeding Data Awal**
   Perintah ini akan membuat struktur tabel beserta memasukkan *dummy data* untuk langsung bisa dicoba.
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Jalankan Development Server**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di: `http://localhost:8000`

---

## 🔑 Akun Demo (Testing)

*Seeder* sudah menyiapkan beberapa akun yang bisa Anda pakai untuk mencoba *role* yang berbeda:

**1. Administrator**
- Email: `admin@hospital.com`
- Password: `password`

**2. Manager**
- Email: `manager@hospital.com`
- Password: `password`

**3. Pegawai / Karyawan (Contoh)**
- Email: `sari@hospital.com`
- Password: `password`

---

## 🎨 Konsep UI/UX Terkini

Aplikasi ini menggunakan filosofi **"Clean & Minimalist"**:
- Tidak banyak menggunakan *block-color* yang mencolok (kecuali untuk validasi status krusial).
- Tampilan difokuskan pada tipografi, *whitespace*, serta penggunaan warna netral (abu-abu/slate) agar terlihat elegan dan mudah dibaca (mata tidak cepat lelah).
- Penanda (*highlight*) yang kuat hanya digunakan untuk menyorot informasi paling esensial (seperti "Jadwal Hari Ini").

---
**AbsensiKu** - Dikembangkan dengan ❤️
