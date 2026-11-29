# 🎬 CineTix - Sistem Pemesanan Tiket Bioskop (Laravel Framework)

Aplikasi web pemesanan tiket bioskop modern berbasis **Laravel Framework (PHP 8.3+, Eloquent ORM, Blade Views, REST API)** lengkap dengan **Sistem Autentikasi (Registrasi & Login)** dan **Panel Admin untuk Menambah Film & Mengatur Jadwal Bioskop**.

Project berlokasi di:
`C:\Users\Pongo\.gemini\antigravity\scratch\bioskop-laravel`

---

## 🌟 Fitur Unggulan

1. **Melihat Film & Tonton Trailer HD Film**:
   - Menampilkan poster film HD, sinopsis, genre, durasi, rating penonton, dan klasifikasi usia.
   - Pop-up modal video trailer YouTube responsif yang memutar video otomatis saat tombol *Trailer* diklik.
2. **Indeks Film Populer (Trending Movies)**:
   - Banner spotlight film populer nomor 1 di bagian hero dan galeri film-film terpopuler.
3. **Mengecek & Mencari Film (Live Search & Filter)**:
   - Fitur pencarian instan berdasarkan judul/sinopsis dan filter kategori genre tanpa reload halaman.
4. **Pemesanan Kursi Interaktif (Interactive Cinema Seat Picker)**:
   - Visualisasi layar bioskop melengkung (*Cinema Screen Curve Effect*).
   - Denah kursi studio interaktif (Baris A-F, Kolom 1-10 dengan lorong jalan tengah).
   - Indikator status kursi: **Tersedia** (Abu-abu), **Pilihan Anda** (Hijau), dan **Sudah Terisi** (Gelap/Silang).
   - Proteksi transaksi database (`DB::transaction` & `lockForUpdate`) untuk mencegah *double booking* pada kursi yang sama.
5. **E-Ticket Bioskop & Cek Status Tiket**:
   - Tiket digital resmi dengan kode booking unik (contoh: `TIX-XXXX-XXXX` atau `BK-CINEMA-9821`).
   - Generator **QR Code** dinamis untuk simulasi validasi tiket di pintu studio.
   - Tombol **Cetak Tiket / Simpan PDF** (*Print to PDF*).
6. **Autentikasi Akun (User & Admin)**:
   - Form pendaftaran akun baru dengan hashing Bcrypt.
   - Form login dengan auto-redirect berbasis role (User ke beranda, Admin ke dashboard).
7. **Panel Admin Pengelola Bioskop (`/admin`)**:
   - Dashboard statistik: Total film aktif, jadwal tayang, total tiket terjual, dan total omzet pendapatan.
   - **Form Tambah Film Baru**: Input data film, poster, konverter otomatis link trailer YouTube menjadi embed player, switch film populer, dan pembuatan jadwal tayang awal yang langsung aktif.
   - Hapus film dengan konfirmasi SweetAlert2.
8. **RESTful API Lengkap**:
   - Endpoint terstruktur JSON untuk integrasi aplikasi mobile atau frontend SPA.

---

## 🔑 Akun Default untuk Pengujian

Database telah di-seed dengan akun siap pakai:

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| 🛡️ **Admin** | `admin@cinetix.com` | `admin123` | Akses penuh Panel Admin, Tambah Film, Hapus Film, Statistik |
| 👤 **User** | `user@example.com` | `user123` | Nonton trailer, pesan kursi, cek e-ticket & riwayat pemesanan |

---

## 🚀 Panduan Menjalankan di Laragon (Lokal Windows)

### Opsi A: Menggunakan Artisan Server (Paling Cepat)
1. Buka Terminal Laragon (atau PowerShell).
2. Masuk ke folder project:
   ```powershell
   cd C:\Users\Pongo\.gemini\antigravity\scratch\bioskop-laravel
   ```
3. Jalankan web server Laravel:
   ```powershell
   php artisan serve
   ```
4. Buka browser di: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

### Opsi B: Menggunakan Virtual Host Laragon (`.test`)
1. Salin atau pindahkan folder `bioskop-laravel` ke direktori web root Laragon di:
   ```text
   C:\laragon\www\bioskop-laravel
   ```
2. Restart Laragon (Klik **Stop**, lalu **Start All**).
3. Laragon akan otomatis membuat virtual host di:
   ```url
   http://bioskop-laravel.test
   ```

---

### 🗄️ Menghubungkan ke Database MySQL di Laragon
Secara default project sudah terisi data menggunakan SQLite agar langsung bisa dites. Jika ingin menggunakan MySQL di Laragon:

1. Buka **phpMyAdmin** di `http://localhost/phpmyadmin`.
2. Buat database baru bernama: `db_bioskop`.
3. Buka file `.env` di folder project, sesuaikan konfigurasi berikut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_bioskop
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan migration dan seeder di terminal:
   ```powershell
   php artisan migrate:fresh --seed
   ```
   *Seluruh tabel dan data contoh film, bioskop, jadwal, dan akun akan terbuat otomatis!*

---

## 📡 Dokumentasi Endpoint REST API

| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/movies` | Mengambil seluruh katalog film (`?type=popular`, `?genre=Sci-Fi`, `?search=avatar`) |
| `GET` | `/api/movies?id=1` | Detail 1 film beserta daftar jadwal tayang |
| `GET` | `/api/showtimes?movie_id=1` | Mengambil daftar jadwal bioskop |
| `GET` | `/api/seats?showtime_id=1` | Mengambil status denah kursi (Available / Booked) |
| `GET` | `/api/bookings/{code}` | Mengecek data tiket & pemesan |
| `POST` | `/api/bookings` | Memesan tiket baru (JSON Body: *showtime_id, customer_name, email, phone, seats*) |

---

## 🌐 Panduan Hosting Gratis (Deploy ke Internet)

### Opsi 1: Render.com (Gratis & Modern untuk Laravel)
1. Buat repository di GitHub dan *push* project ini ke GitHub.
2. Daftar di [Render.com](https://render.com).
3. Buat database MySQL gratis di [Aiven.io](https://aiven.io) atau [TiDB Serverless](https://tidb.cloud).
4. Di Render, pilih **New Web Service** > Sambungkan repository GitHub Anda.
5. Set environment:
   - **Environment**: `PHP`
   - **Build Command**: `composer install --no-dev --optimize-autoloader && php artisan config:cache && php artisan route:cache && php artisan view:cache`
   - **Start Command**: `php artisan serve --host 0.0.0.0 --port $PORT`
6. Masukkan Environment Variables di Render (`APP_KEY`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
7. Klik **Deploy**!

---

### Opsi 2: InfinityFree (Shared Hosting Gratis)
1. Di cPanel InfinityFree, buat database MySQL via menu **MySQL Databases**.
2. Masukkan semua isi folder `bioskop-laravel` ke satu tingkat di atas `htdocs`, lalu pindahkan seluruh isi folder `public/` ke dalam folder `htdocs/`.
3. Buka file `htdocs/index.php`, ubah path `require` autoload dan bootstrap agar mengarah ke folder Laravel:
   ```php
   require __DIR__.'/../bioskop-laravel/vendor/autoload.php';
   $app = require_once __DIR__.'/../bioskop-laravel/bootstrap/app.php';
   ```
4. Sesuaikan kredensial database di file `.env`.
