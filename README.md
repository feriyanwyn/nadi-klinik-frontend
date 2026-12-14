# Nadi Klinik: Rekam Medis Elektronik

Antarmuka (frontend) sistem manajemen klinik **Nadi Klinik** untuk dua layanan: **Berobat Umum** dan **Berobat Kecantikan**. Mencakup registrasi pasien, pencatatan keluhan/perawatan, resep obat, rujukan, pembayaran, stok obat, riwayat pasien, catatan keuangan, dan struk PDF.

> **Catatan cakupan:** repositori ini berisi lapisan tampilan (Blade views, CSS, JS, aset, dan konfigurasi Vite). Routes, controller, model, migration, dan seeder harus ada di proyek Laravel tempat folder ini digabungkan (lihat [Kontrak Route](#kontrak-route-backend)).

---

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Bahasa pemrograman backend | PHP |
| Framework | Laravel |
| Frontend | HTML, CSS, JavaScript (Blade) |
| CSS Framework | Tailwind CSS v4 (`@tailwindcss/vite`) |
| Build tool | Vite 8 + `laravel-vite-plugin` |
| Database | MySQL |
| Font | Inter (via Bunny Fonts, otomatis lewat plugin Vite) |
| Code Editor | Visual Studio Code |

---

## Fitur

### Berobat
- **Dashboard Berobat** dengan dua jalur: Berobat Umum (biru) dan Berobat Kecantikan (pink), plus daftar kunjungan terbaru.
- **Alur bertahap (stepper)** dari registrasi sampai resume pengobatan:
  1. Registrasi pasien (umum / kecantikan dengan kategori Member, Non Member, atau Tambah Member)
  2. Pencatatan keluhan (umum) / pencatatan perawatan (kecantikan)
  3. Tindakan & resep obat (umum, terintegrasi dengan stok obat) / tindakan perawatan kecantikan
  4. Pembayaran
  5. Resume pengobatan + struk PDF
- **Rujukan ke Rumah Sakit** dengan lampiran surat rujukan dokter.
- **Metode pembayaran:** Cash, Transfer, QRIS, Gratis, Member, Piutang, dengan dukungan promo.

### Stok Obat
- Daftar persediaan dan harga obat (generik & kecantikan).
- Tambah stok obat umum dan kecantikan.
- **Pembelian obat bebas** dengan identitas pembeli wajib, pembayaran Cash/Transfer/QRIS, laporan, dan struk PDF.

### Riwayat Pasien
- Pencarian data pasien dan daftar riwayat kunjungan.
- Status pembayaran: **Lunas / Tidak Lunas / Nyicil**.
- Halaman informasi data pasien beserta riwayat kunjungan.

### Catatan Keuangan
- Dokumentasi pemasukan harian, bulanan, dan tahunan.
- Informasi piutang pasien dan pencatatan cicilan.

### Pengaturan
- Profil akun.
- Data klinik (header & footer struk PDF).
- Daftar promo klinik (tambah, aktif/nonaktif).
- Manajemen user & role (tambah, aktif/nonaktif).

---

## Role & Hak Akses

| Menu | Admin | Resepsionis | Dokter | Apoteker |
|---|:-:|:-:|:-:|:-:|
| Berobat | ✅ | ✅ | ✅ | ✅ |
| Stock Obat | ✅ | ✅ | ✅ | ✅ |
| Riwayat Pasien | ✅ | ✅ | ✅ | ✅ |
| Catatan Keuangan | ✅ | ✅ | ❌ | ❌ |

Visibilitas menu sidebar ditentukan oleh `auth()->user()->role->name`. Pembatasan sisi server tetap harus dipasang lewat middleware di route.

---

## Struktur Folder

```
├── public/
│   ├── build/                  # Hasil build Vite (aset + font Inter)
│   └── images/figma/           # Ikon & motif SVG dari desain Figma
├── resources/
│   ├── css/app.css             # Tailwind v4 + tema font
│   ├── js/app.js
│   └── views/
│       ├── layouts/app.blade.php        # Layout utama (sidebar, header)
│       ├── auth/login.blade.php
│       ├── berobat/
│       │   ├── index.blade.php          # Dashboard Berobat
│       │   ├── umum/registrasi.blade.php
│       │   ├── kecantikan/registrasi.blade.php
│       │   ├── keluhan.blade.php
│       │   ├── tindakan.blade.php
│       │   ├── rujukan.blade.php
│       │   ├── pembayaran.blade.php
│       │   ├── resume.blade.php
│       │   └── partials/stepper.blade.php
│       ├── medicines/                   # Stok & pembelian obat
│       ├── patients/                    # Riwayat & data pasien
│       ├── finance/index.blade.php
│       ├── settings/index.blade.php
│       └── pdf/                         # Template struk (kunjungan & pembelian)
├── package.json
└── vite.config.js
```

---

## Instalasi

### Prasyarat
- PHP dan Composer
- Node.js dan npm
- MySQL
- Proyek Laravel yang sudah berjalan (backend)

### Langkah

```bash
# 1. Salin folder ini ke proyek Laravel Anda (resources/, public/images/, package.json, vite.config.js)

# 2. Install dependensi PHP (di proyek Laravel)
composer install
composer require barryvdh/laravel-dompdf   # untuk struk PDF

# 3. Install dependensi frontend
npm install

# 4. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Atur koneksi MySQL di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nadi_klinik
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 5. Migrasi database (dan seeder bila tersedia)
php artisan migrate --seed

# 6. Jalankan aplikasi (dua terminal)
npm run dev
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Build produksi

```bash
npm run build
```

---

## Kontrak Route (Backend)

View memanggil route bernama berikut. Semuanya harus terdefinisi di `routes/web.php`:

| Area | Nama route |
|---|---|
| Auth | `login`, `login.submit`, `logout`, `register` |
| Berobat | `berobat.index`, `berobat.umum.create`, `berobat.kecantikan.create`, `berobat.storeRegistration`, `berobat.continue`, `berobat.complaint`, `berobat.complaint.store`, `berobat.treatment.store`, `berobat.referral.store`, `berobat.payment.store`, `berobat.resume`, `berobat.pdf` |
| Stok Obat | `medicines.index`, `medicines.stock.store`, `medicines.purchase.create`, `medicines.purchase.store`, `medicines.purchase.pdf` |
| Pasien | `patients.index`, `patients.show` |
| Keuangan | `finance.index`, `finance.installment.store` |
| Pengaturan | `settings.index`, `settings.profile`, `settings.clinic`, `settings.promo.store`, `settings.promo.toggle`, `settings.users.store`, `settings.users.toggle` |

Model yang dipakai view: `User` (relasi `role` dengan `name` dan `display_name`), `Visit` (`type`, `visit_code`), `Patient`, `Medicine`, dan `Purchase` (`purchase_code`).

---

## Kode Warna Alur

| Elemen | Warna |
|---|---|
| Berobat Umum | Biru |
| Berobat Kecantikan | Pink |
| Member | Kuning |
| Non Member | Orange |
| Tambah Member | Hijau |

---

## Catatan Pengembangan

- Seluruh teks antarmuka berbahasa Indonesia (`lang="id"`), tanggal memakai locale `id`.
- Layout responsif: sidebar menjadi drawer pada layar kecil (`toggleSidebar()`).
- Ikon dan motif berasal dari ekspor desain Figma di `public/images/figma/`.
- Jangan commit `node_modules/` dan `vendor/`; `public/build/` boleh diabaikan jika build dijalankan saat deploy.
