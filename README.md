# Website Konferensi + CMS (Laravel Blade)

Situs konferensi internasional dengan panel admin (CMS) untuk mengelola seluruh isinya.
Struktur halaman mengikuti referensi iconic-conference.org: beranda dengan hero & hitung mundur,
About, Call for Papers, Speakers, Registration, Agenda, Doctoral Forum, News, dan Contact.

> **Semua konten bawaan hanyalah contoh** (nama konferensi "ICITS 2027", pembicara, harga, tanggal).
> Ganti lewat CMS sebelum situs dipublikasikan.

## Teknologi

- Laravel 13, PHP 8.3+, Blade (tanpa Livewire/Inertia)
- SQLite (default; bisa diganti MySQL lewat `.env`)
- Tailwind CSS 4 + Vite, editor teks Quill

## Menjalankan

```bash
composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed      # membuat tabel + konten contoh + akun admin
npm install
npm run build                   # atau `npm run dev` saat mengembangkan
php artisan serve
```

- Situs publik: <http://localhost:8000>
- CMS: <http://localhost:8000/admin>
- Login awal: `admin@example.com` / `password`
  (diatur lewat `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sebelum `db:seed`).
  **Segera ganti** di menu *Akun Saya*.

Jika memakai Laragon, arahkan virtual host ke folder `public/` dan ubah `APP_URL` di `.env`.

## Apa yang bisa diatur di CMS

| Menu CMS | Mengatur |
|---|---|
| **Pengaturan Situs** | Nama & tanggal konferensi, waktu hitung mundur, logo, favicon, warna tema, hero & tombol CTA, bagian About/Venue, bagian mana yang tampil di beranda, kontak, media sosial, footer |
| **Halaman** | Halaman teks (About, Why Attend, Doctoral Forum, …) dengan editor teks. Bisa menambah halaman baru; URL otomatis dari judul. Halaman bertanda *sistem* (Agenda, Call for Papers, Speakers, Registration, News, Contact) hanya diubah teks pengantarnya |
| **Berita & Pengumuman** | Artikel dengan gambar, ringkasan, jadwal terbit |
| **Menu Navigasi** | Susunan menu header/footer, termasuk dropdown (satu tingkat submenu) |
| **Pembicara** | Keynote & invited speakers dengan foto dan bio |
| **Tanggal Penting** | Tabel tanggal di beranda, Registration, Call for Papers |
| **Biaya Registrasi** | Tarif per periode (Early Bird, Regular, …) dan kategori, IDR + USD |
| **Agenda Acara** | Jadwal per hari |
| **Topik / Tema** | Daftar tema di halaman Call for Papers |
| **Sponsor & Mitra** | Logo di beranda dan footer |
| **Pesan Masuk** | Pesan dari formulir Contact (dengan penanda belum dibaca) |
| **Pengguna Admin / Akun Saya** | Tambah admin, ganti password |

Gambar yang diunggah disimpan di `public/uploads` (tanpa `storage:link`).

## Struktur kode

```
app/Http/Controllers/SiteController.php      halaman publik
app/Http/Controllers/Admin/CrudController.php dasar CRUD generik; tiap modul tinggal mendefinisikan kolom, field, aturan
app/Support/SettingsSchema.php               daftar semua pengaturan situs (label, tipe, nilai awal)
resources/views/layouts/{site,admin}.blade.php
resources/views/site/                         tampilan situs publik
resources/views/admin/                        tampilan CMS (crud/index & crud/form dipakai bersama)
database/seeders/DemoContentSeeder.php        konten contoh
```

Menambah modul CMS baru: buat migrasi + model, salin salah satu controller di `Admin/` (mis. `TopicController`),
daftarkan `Route::resource` di `routes/web.php`, dan tambahkan item di array `$nav` pada `layouts/admin.blade.php`.

Menambah pengaturan baru: tambahkan satu baris di `SettingsSchema::groups()`, lalu pakai `setting('kunci')` di Blade.
Pengaturan baru langsung muncul di halaman *Pengaturan Situs*.

## Pengujian

```bash
php artisan test
```

Mencakup seluruh halaman publik, login/logout, CRUD (termasuk unggah & penghapusan gambar), validasi,
perlindungan halaman sistem, pengaturan situs, pesan masuk, dan manajemen pengguna.

## Sebelum go-live

- Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` yang benar di `.env`.
- Ganti password admin; ganti `ADMIN_*` bila perlu seed ulang.
- Atur pengiriman email bila ingin notifikasi (saat ini pesan kontak hanya disimpan di CMS).
- Pastikan `storage/`, `bootstrap/cache/`, dan `public/uploads/` dapat ditulis oleh web server.
- Jalankan `php artisan optimize` dan `npm run build`.

## Preview di Vercel

Laravel berjalan di Vercel lewat runtime komunitas [`vercel-php`](https://github.com/vercel-community/php) (PHP 8.4).
Ini cocok untuk **preview**, bukan produksi:

- Database memakai `database/preview.sqlite` yang disalin ke `/tmp` saat server menyala.
  Perubahan dari CMS dan pesan kontak hilang sendiri ketika instance di-restart.
- Upload gambar tidak berfungsi (filesystem Vercel read-only).
- Aset Vite di-build lokal dan ikut di-commit (`public/build`).

Langkah deploy:

1. Import repo ini di vercel.com → *Add New Project*. Biarkan *Framework Preset* = Other; pengaturan build diambil dari `vercel.json`.
2. Tambahkan *Environment Variables*: `APP_KEY` (hasil `php artisan key:generate --show`), `APP_ENV=production`, `APP_DEBUG=false`.
3. Deploy.

Setiap kali mengubah tampilan atau data contoh, sebelum push jalankan:

```bash
npm run build
# bila data contoh berubah:
DB_DATABASE="$(pwd)/database/preview.sqlite" ADMIN_PASSWORD="ganti-ini" php artisan migrate:fresh --seed --force
```
