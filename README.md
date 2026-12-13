# FincKer — Aplikasi Pencatatan Keuangan Pribadi

FincKer adalah aplikasi web untuk mencatat pemasukan dan pengeluaran harian, memantau saldo, dan melihat ke mana uang pergi lewat grafik. Dibuat dengan **Laravel 13** dan dirancang **mobile-first**: tampilan di ponsel mengikuti desain aplikasi keuangan, sedangkan di desktop tata letaknya menyesuaikan.

> Proyek portofolio — dibuat untuk berlatih membangun aplikasi web penuh (autentikasi, CRUD, relasi database, grafik, dan desain responsif).

<p align="center">
  <img src="docs/screenshots/dashboard-mobile.png" alt="Dashboard FincKer di mobile" width="260">
  <img src="docs/screenshots/dashboard-desktop.png" alt="Dashboard FincKer di desktop" width="520">
</p>

## Fitur

**Akun**

- Registrasi dan login; setiap user hanya bisa melihat dan mengubah datanya sendiri
- Halaman profil: batas pengeluaran bulanan, mode gelap, dan pengaturan akun

**Pencatatan**

- Tambah transaksi lewat _bottom sheet_ di mobile (dengan keypad angka) dan modal di desktop
- Pemasukan dan pengeluaran dalam satu form, dengan toggle jenis transaksi
- Kategori bawaan (Makan, Minum, Belanja, Lainnya), pencarian kategori, dan **kategori buatan sendiri** (nama dan ikon)
- Ubah dan hapus transaksi (dengan konfirmasi hapus)

**Ringkasan dan laporan**

- Dashboard: saldo saat ini, pemasukan dan pengeluaran bulan ini, progress bar batas pengeluaran, filter per kategori, dan transaksi terbaru
- Halaman Transaksi: filter jenis dan kategori, dikelompokkan per tanggal, dengan pagination
- Halaman Analitik: periode minggu/bulan/tahun dengan navigasi ke periode sebelumnya, grafik donat per kategori, grafik batang, rata-rata, dan puncak pengeluaran

**Tampilan**

- Responsif (mobile dan desktop), mendukung mode terang dan gelap
- Antarmuka berbahasa Indonesia dan format Rupiah

## Tangkapan layar

|                          Tambah transaksi                           |                           Pilih kategori                            |                            Transaksi                             |
| :-----------------------------------------------------------------: | :-----------------------------------------------------------------: | :--------------------------------------------------------------: |
| <img src="docs/screenshots/add-transaction-mobile.png" width="220"> | <img src="docs/screenshots/category-picker-mobile.png" width="220"> | <img src="docs/screenshots/transactions-mobile.png" width="220"> |

|                           Analitik                            |                           Profil                            |                             Mode gelap                             |
| :-----------------------------------------------------------: | :---------------------------------------------------------: | :----------------------------------------------------------------: |
| <img src="docs/screenshots/analytics-mobile.png" width="220"> | <img src="docs/screenshots/profile-mobile.png" width="220"> | <img src="docs/screenshots/dashboard-dark-mobile.png" width="220"> |

Tampilan desktop (Analitik):

<img src="docs/screenshots/analytics-desktop.png" alt="Halaman Analitik di desktop" width="720">

## Teknologi

| Bagian           | Yang dipakai                                                                                                                                                              |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Backend          | PHP 8.4, Laravel 13                                                                                                                                                       |
| Database         | MySQL                                                                                                                                                                     |
| Autentikasi      | Starter kit Livewire bawaan Laravel (autentikasi bawaan Laravel)                                                                                                          |
| Frontend         | Blade, Tailwind CSS v4, Alpine.js, Vite                                                                                                                                   |
| Komponen         | Komponen Blade sendiri (`x-ui.*`) dan Flux UI (halaman pengaturan akun)                                                                                                   |
| Desain           | Dirancang di Google Stitch; token warna, tipografi, dan spasi diterapkan sebagai CSS variables. Font Mulish, Instrument Sans, dan Spline Sans Mono; ikon Material Symbols |
| Lingkungan lokal | Laragon, Visual Studio Code, Git dan GitHub                                                                                                                               |

## Cara menjalankan

### Kebutuhan

- PHP 8.3 atau lebih baru (dikembangkan dengan PHP 8.4)
- Composer
- Node.js (versi LTS terbaru) dan npm
- MySQL

### Langkah

```bash
# 1. Unduh proyek
git clone https://github.com/Jully05/finance-tracker.git
cd finance-tracker

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan konfigurasi
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `finance_tracker`, lalu atur koneksinya di file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finance_tracker
DB_USERNAME=root
DB_PASSWORD=
```

Aktifkan bahasa Indonesia di `.env`:

```
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
```

Lanjutkan:

```bash
# 4. Buat tabel
php artisan migrate

# 5. (Opsional) Isi data demo
php artisan db:seed --class=DemoSeeder

# 6. Jalankan aplikasi
composer run dev
```

Buka `http://localhost:8000`.

### Akun demo

Setelah menjalankan `DemoSeeder`, login dengan:

| Email               | Password   |
| ------------------- | ---------- |
| `demo@fincker.test` | `password` |

Seeder membuat kategori, sekitar 90 hari transaksi, dan batas pengeluaran bulanan agar semua halaman langsung terisi. Akun ini hanya untuk pengembangan lokal.

## Cara kerja sistem

### Struktur database

```mermaid
erDiagram
    USERS ||--o{ CATEGORIES : "punya"
    USERS ||--o{ TRANSACTIONS : "mencatat"
    CATEGORIES ||--o{ TRANSACTIONS : "mengelompokkan"

    USERS {
        bigint id PK
        string name
        string email
        bigint monthly_budget "nullable"
    }
    CATEGORIES {
        bigint id PK
        bigint user_id FK
        string name
        string icon "nullable"
    }
    TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK "nullable"
        string type "income atau expense"
        bigint amount "rupiah, bilangan bulat"
        string description "nullable"
        date transaction_date
    }
```

### Alur utama

1. **Autentikasi.** User mendaftar dan login; semua halaman aplikasi berada di balik middleware `auth`.
2. **Mencatat transaksi.** Tombol **+** membuka sheet. Form dikirim ke `POST /transaksi`, divalidasi di server (jenis, jumlah, kategori milik user, tanggal), lalu disimpan. Pengeluaran wajib punya kategori; pemasukan tidak.
3. **Saldo.** Saldo **tidak disimpan**, tetapi dihitung setiap kali dibuka: total pemasukan dikurangi total pengeluaran. Dengan begitu saldo selalu akurat, termasuk setelah transaksi diubah atau dihapus.
4. **Kategori.** Setiap user punya kategori sendiri. Kategori bawaan dibuat otomatis saat pertama dibutuhkan, dan kategori baru dibuat lewat permintaan `fetch` (JSON) tanpa memuat ulang halaman, sehingga isian di sheet tidak hilang.
5. **Analitik.** Transaksi pada periode terpilih dikelompokkan per kategori (grafik donat) dan per hari, minggu, atau bulan (grafik batang). Grafik digambar dengan SVG dan CSS, tanpa library tambahan.

### Rute utama

| Metode | URL               | Fungsi                                |
| ------ | ----------------- | ------------------------------------- |
| GET    | `/dashboard`      | Ringkasan saldo dan transaksi terbaru |
| GET    | `/transaksi`      | Daftar transaksi dengan filter        |
| POST   | `/transaksi`      | Menambah transaksi                    |
| PUT    | `/transaksi/{id}` | Mengubah transaksi                    |
| DELETE | `/transaksi/{id}` | Menghapus transaksi                   |
| POST   | `/kategori`       | Membuat kategori baru                 |
| GET    | `/analitik`       | Grafik dan ringkasan periode          |
| GET    | `/profil`         | Profil dan preferensi                 |
| PUT    | `/profil/budget`  | Mengatur batas pengeluaran bulanan    |

### Keamanan dan kualitas data

- Perlindungan CSRF pada semua form dan permintaan `fetch`
- Validasi di sisi server untuk semua input
- Data dipisahkan per user: query selalu lewat relasi user, kategori divalidasi milik user yang sama, dan ubah atau hapus transaksi orang lain ditolak (404)
- Jumlah uang disimpan sebagai bilangan bulat untuk menghindari kesalahan pembulatan

### Struktur kode penting

```
app/Http/Controllers/    Dashboard, Transaction, Category, Analytics, Account
app/Models/              User, Category, Transaction
resources/views/
  components/ui/         Komponen yang bisa dipakai ulang (card, button, chip, input, ...)
  layouts/               Kerangka halaman (sidebar desktop dan tab bar mobile)
  dashboard.blade.php, transactions/, analytics/, account/
resources/css/app.css    Design token (warna, tipografi, radius) mode terang dan gelap
database/seeders/        DemoSeeder
lang/id/                 Terjemahan pesan validasi dan autentikasi
```

## Rencana pengembangan

- [ ] Target tabungan (savings goals)
- [ ] Ekspor transaksi ke CSV
- [ ] Tes otomatis untuk fitur transaksi dan perhitungan saldo
- [ ] Deploy ke server publik

## Proses pengembangan

Proyek ini dibangun bertahap: fondasi (login, tabel, dan fitur inti), lalu redesain mengikuti desain Google Stitch, kemudian analitik dan profil. Pengerjaannya dibantu asisten AI (Claude) sebagai pendamping belajar, sementara pengujian, penyesuaian tampilan, dan keputusan akhir dilakukan sendiri.

## Penulis

**Julyana Fayumi Hidayat (July)** — [@Jully05](https://github.com/Jully05)
