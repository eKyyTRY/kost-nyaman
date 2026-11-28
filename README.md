<div align="center">

# KostNyaman

**Satu dashboard untuk kamar, kontrak, tagihan, pengeluaran, dan laba kost.**
Dengan asisten AI yang menjawab pertanyaan dari data kost Anda sendiri.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-5-FDAE4B?style=flat-square)](https://filamentphp.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Tailwind](https://img.shields.io/badge/Tailwind-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Tests](https://img.shields.io/badge/tests-57%20passed-2EA043?style=flat-square)](#pengujian)

</div>

---

## Tentang proyek

Aplikasi manajemen kost berbasis web untuk **pemilik dan pengelola kost** — bukan marketplace, bukan situs iklan kamar.

Masalah yang diselesaikan sederhana: pemilik kost biasanya mencatat penghuni di buku, menyimpan bukti transfer di WhatsApp, lalu menghitung laba dengan tangan setiap akhir bulan. KostNyaman memindahkan semuanya ke satu dashboard, dan menambahkan satu kemampuan baru — **bertanya langsung ke data**.

> "Berapa piutang saya bulan ini?" — dijawab dari database, bukan dari ingatan.

---

## Tampilan

**Landing page**

![Landing page](docs/preview/landing.png)

**Asisten AI**

![Asisten AI](docs/preview/asisten-ai.png)

**Dashboard pemilik kost**

![Dashboard](docs/preview/dashboard.png)

---

## Fitur

| Modul | Yang bisa dilakukan |
|---|---|
| **Properti** | Kelola satu kost atau beberapa cabang, dipisah per properti |
| **Kamar** | Status kosong, terisi, booking, dan perbaikan |
| **Kontrak sewa** | Masa sewa, deposit, dan riwayat penghuni per kamar |
| **Tagihan** | Invoice, jatuh tempo, dan status lunas |
| **Pengeluaran** | Biaya operasional per properti |
| **Keluhan & perbaikan** | Keluhan penghuni diubah menjadi tiket kerja |
| **Laporan keuangan** | Pemasukan, pengeluaran, dan laba bersih otomatis |
| **Portal penyewa** | Login ber-branding per kost, lihat tagihan, unggah bukti bayar, dan kirim keluhan. Pemilik bisa menyalin link login dari menu Penghuni atau Properti |
| **Analitik** | Tabel mart okupansi, pemasukan, dan piutang; tren 6 bulan dan ARPU per kamar |
| **Digital twin** | Simulasi what-if 12 bulan (sewa, kamar, okupansi) dan riwayat skenario |
| **Jejak audit** | Log tamper-evident dengan verifikasi rantai hash |
| **Verifikasi bukti** | Halaman publik untuk memeriksa hash bukti pembayaran |
| **Asisten AI** | Chat mengambang yang menjawab dari ringkasan data properti |

**Sorotan teknis**

- Isolasi data per pemilik kost lewat pivot `property_user` — satu pemilik tidak pernah melihat properti milik orang lain
- Tiga peran terpisah: admin platform, pemilik kost, dan penyewa, dengan menu yang berbeda
- Dashboard berbeda isi untuk tiap peran (admin: statistik platform, pemilik: keuangan)
- Akun penyewa dibuat pemilik dengan nomor HP dan password langsung; penyewa tidak bisa mendaftar sendiri
- Analytics mart dipisah dari tabel transaksi dan diisi job terjadwal `analytics:build`
- Jejak audit dan bukti pembayaran memakai hash-chain SHA-256, bukan blockchain publik
- Asisten AI dibatasi per properti, dengan rate limit dan validasi panjang pesan
- Ikon brand (rumah oranye) tersedia dalam SVG, ICO multi-size, dan apple-touch-icon — dipakai konsisten di landing page, panel admin, dan portal penyewa
- 57 test otomatis, termasuk test isolasi data penyewa, verifikasi rantai audit, dan test yang memastikan admin ditolak di seluruh halaman operasional

---

## Peran & hak akses

| | Admin platform | Pemilik kost | Penyewa |
|---|:---:|:---:|:---:|
| Dashboard platform | Ya | Tidak | Tidak |
| Kelola akun pemilik kost | Ya | Tidak | Tidak |
| Properti, kamar, kontrak | Tidak | Ya (miliknya) | Tidak |
| Tagihan, pengeluaran, laporan | Tidak | Ya (miliknya) | Tidak |
| Keluhan & perbaikan | Tidak | Ya (miliknya) | Tidak |
| Portal penyewa | Tidak | Tidak | Ya (datanya sendiri) |
| Asisten AI | Ya (statistik platform) | Ya (miliknya) | Tidak |

---

## Tiga pilar teknologi

| Pilar | Implementasi |
|---|---|
| **Intelligent** | Asisten AI yang menjawab dari ringkasan data properti |
| **Data** | `fact_occupancy`, `fact_revenue`, `fact_receivables`, halaman Analitik, dan Digital Twin |
| **Security** | RBAC per properti, `audit_logs` hash-chain, `payment_proofs`, dan halaman verifikasi publik |

Data menyiapkan fakta di mart, Intelligent mengolahnya menjadi jawaban/skenario, Security memastikan fakta tetap sah dan tidak berubah diam-diam.

**Perintah terkait**

```bash
php artisan analytics:build 2026-11   # bangun ulang mart satu periode
php artisan schedule:run              # jalankan job harian (produksi: cron)
```

---

## Teknologi

| Lapisan | Dipakai |
|---|---|
| Framework | Laravel 13 |
| Panel admin | Filament 5 + Livewire 3 |
| Frontend | Tailwind CSS 3, Vite 8, Alpine.js |
| Database | MySQL 8 / MariaDB 10.4+ (SQLite untuk mencoba cepat) |
| AI | Groq API — model `openai/gpt-oss-120b` |
| Analitik | Tabel `fact_*` + Laravel Scheduler |
| Keamanan | Hash-chain SHA-256 untuk audit log dan bukti bayar |
| Pengujian | PHPUnit 12 |

---

## Persyaratan

Pastikan sudah terpasang:

- **PHP 8.3+** dengan ekstensi `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- **Composer 2**
- **Node.js 20+** dan npm
- **MySQL 8 / MariaDB** — opsional, bisa memakai SQLite

Cek versi:

```bash
php -v
composer -V
node -v
npm -v
```

---

## Instalasi

### 1. Clone repositori

```bash
git clone https://github.com/eKyyTRY/kost-nyaman.git
cd kost-nyaman
```

### 2. Pasang dependensi

```bash
composer install
npm install
```

### 3. Siapkan file environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Pilih database

**Opsi A — SQLite (paling cepat, tanpa server database)**

```bash
touch database/database.sqlite
```

Pastikan `.env` berisi:

```env
DB_CONNECTION=sqlite
```

Biarkan `DB_DATABASE` kosong atau dikomentari — Laravel otomatis memakai `database/database.sqlite`.

**Opsi B — MySQL**

Buat database terlebih dahulu:

```bash
mysql -u root -p -e "CREATE DATABASE \`manajemen-kost\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Lalu sesuaikan `.env` (baris `DB_*` di `.env.example` masih dikomentari — hapus tanda `#`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=manajemen-kost
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi dan isi data awal

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel, dua akun demo, dan satu properti contoh.

### 6. Build aset frontend

```bash
npm run build
```

### 7. Jalankan

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000**

> Untuk pengembangan dengan hot reload, jalankan `npm run dev` di terminal terpisah.

---

## Akun demo

Dibuat otomatis oleh `--seed`:

| Peran | Email | Password |
|---|---|---|
| Pemilik kost | `owner@kost.test` | `password` |
| Admin platform | `admin@kost.test` | `password` |

Halaman masuk ada di `/admin/login`. Registrasi mandiri di `/admin/register` otomatis membuat akun **pemilik kost** beserta properti pertamanya.

Seeder juga menyiapkan satu penghuni contoh (**Budi Santoso**) dengan kontrak aktif dan tagihan bulan berjalan. Untuk mencoba portal penyewa, masuk sebagai pemilik, buka menu **Penghuni**, lalu jalankan aksi **Buat akun** pada Budi Santoso — nomor HP dan password yang diisi dipakai untuk masuk di `/penyewa/kost-nyaman/masuk`. Pemilik dapat menyalin tautan login lewat aksi **Link Login**.

> Ganti password akun demo sebelum dipakai di server publik.

---

## Mengaktifkan Asisten AI

Fitur chat memakai Groq (bukan xAI Grok). Tanpa API key, aplikasi tetap berjalan normal — widget hanya menampilkan pesan bahwa asisten belum aktif.

1. Daftar di [console.groq.com](https://console.groq.com) — ada kuota gratis harian
2. Buat API key di menu **API Keys**
3. Isi `.env`:

```env
ASSISTANT_API_KEY=gsk_xxxxxxxxxxxxxxxx
ASSISTANT_BASE_URL=https://api.groq.com/openai/v1
ASSISTANT_MODEL=openai/gpt-oss-120b
```

4. Bersihkan cache konfigurasi:

```bash
php artisan config:clear
```

**Model lain yang tersedia:** `openai/gpt-oss-20b` (lebih ringan), `qwen/qwen3.8-27b`.

**Batasan yang sudah dipasang:** maksimal 500 karakter per pesan, 15 pesan per menit per pengguna, riwayat 10 pesan terakhir, dan konteks hanya dari properti milik akun yang sedang masuk.

---

## Struktur proyek

```
app/
├── Console/Commands/    analytics:build — pembangun mart analitik
├── Filament/
│   ├── Actions/         Buat akun penyewa, link login, aktif/nonaktif akun
│   ├── Auth/            Login & registrasi kustom
│   ├── Dashboard.php    Dashboard dua wajah (admin / pemilik)
│   ├── Pages/           Analitik, Simulasi Twin, laporan keuangan
│   └── Resources/       Properti, kamar, kontrak, tagihan, audit log, dll.
├── Http/Controllers/
│   ├── Penyewa/         Login & portal penyewa
│   └── PaymentProofVerificationController.php
├── Livewire/
│   └── KostChat.php     Komponen chat mengambang
├── Models/              User, Property, Room, Contract, Payment, AuditLog, ...
├── Observers/           Pencatat audit log otomatis
├── Services/
│   ├── KostAssistant.php        Integrasi Groq + penyusun konteks
│   ├── AnalyticsMart.php        Agregasi fact_* per periode
│   ├── DigitalTwin.php          Simulasi what-if 12 bulan
│   ├── AuditLogger.php          Rantai hash SHA-256
│   ├── PaymentProofService.php  Hash & verifikasi bukti bayar
│   └── TenantAccount.php        Pembuatan akun penyewa
└── Support/
    └── Access.php       Isolasi data per properti

resources/
├── css/filament/admin/theme.css      Tema panel & komponen chat
├── views/landing.blade.php           Landing page
├── views/penyewa/                    Portal penyewa
├── views/verifikasi/bukti.blade.php  Verifikasi bukti publik
├── views/filament/dashboard.blade.php
└── views/livewire/kost-chat.blade.php

public/favicon.svg, favicon.ico, apple-touch-icon.png   Ikon brand
docs/preview/            Gambar untuk README
Presentasi-Sistem-Informasi-Kost.pptx
```

---

## Pengujian

```bash
php artisan test
```

Hasil saat ini:

```
Tests:    57 passed (179 assertions)
```

Cakupan utama: isolasi data antar pemilik dan antar penyewa, penolakan akses admin ke seluruh halaman operasional, registrasi pemilik baru, alur asisten AI (termasuk penanganan API key yang ditolak), rantai hash audit beserta deteksi manipulasi, pembangunan mart analitik, simulasi digital twin, serta verifikasi bukti pembayaran.

---

## Troubleshooting

| Gejala | Penyebab & solusi |
|---|---|
| Halaman 403 setelah login | `User` harus mengimplementasikan `FilamentUser`. Sudah ditangani — pastikan `composer dump-autoload` sudah dijalankan |
| CSS/JS tidak muncul | Jalankan `npm run build`, lalu `php artisan optimize:clear` |
| `Class "Database\Seeders\DatabaseSeeder" not found` | Jalankan `composer dump-autoload` |
| Aset ter-load `http://` di belakang proxy/ngrok | Middleware `trustProxies` sudah aktif; pastikan `APP_URL` memakai `https://` |
| Asisten membalas "API key tidak valid" | Cek ulang `ASSISTANT_API_KEY`, lalu `php artisan config:clear` |
| Kuota AI habis (error 429) | Ganti ke `openai/gpt-oss-20b` atau tunggu reset kuota |

---

## Lisensi

Dirilis di bawah [MIT License](https://opensource.org/licenses/MIT).

Dibuat untuk tugas mata kuliah **Evaluasi Teknologi** — Program Studi Teknologi Rekayasa Internet, Politeknik Elektronika Negeri Surabaya.

<div align="center">
<sub>Nixon Kenji Susanto · Muhamad Rezky Ananda Putra · Radhitya Dhimas Ardyansyah</sub>
</div>
