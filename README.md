# Laravel Simple To-Do List & Auth System

## Nama: Devia Amanda Prameswari
## Nim: 24102007
Aplikasi To-Do List sederhana berbasis Laravel yang dilengkapi dengan sistem autentikasi (Registrasi, Login, Logout), halaman Dashboard berbasis AdminLTE v4, pencarian task, dan REST API endpoint yang aman.

## Fitur Utama

1. **Sistem Autentikasi**:
   - Registrasi akun baru (Nama, Email, Password dengan konfirmasi).
   - Login & Logout dengan proteksi middleware `auth` bawaan Laravel.
   - Menggunakan tampilan template login & register modern dari AdminLTE v4.

2. **Dashboard**:
   - Halaman utama dashboard setelah user berhasil login, menampilkan panel AdminLTE v4.

3. **Manajemen To-Do List (CRUD)**:
   - **Tambah Task**: Menyimpan task baru dengan validasi panjang karakter (5 hingga 25 karakter).
   - **Tampilkan Task**: Menampilkan daftar semua task yang telah dibuat.
   - **Edit Task**: Mengubah teks task serta memperbarui status penyelesaian (*Selesai* / *Belum*).
   - **Hapus Task**: Menghapus data task dari database.
   - **Pencarian Task**: Mencari task tertentu berdasarkan kata kunci dengan *state preservation* pada input pencarian.

4. **Endpoint API (Secure)**:
   - Endpoint `/api/todos` yang mengembalikan semua data task dalam format JSON, dilindungi oleh middleware autentikasi sehingga hanya user terdaftar yang dapat mengakses data tersebut.

## Tech Stack & Dependensi

- **Framework**: Laravel 11.x
- **Database**: SQLite / MySQL (sesuai konfigurasi `.env`)
- **Tampilan/UI**: Tailwind CSS (untuk halaman To-Do), AdminLTE v4 & Bootstrap 5 (untuk halaman Auth & Dashboard)

## Struktur Folder Penting

- `app/Http/Controllers/Todo/TodoController.php`: Controller utama untuk mengelola aksi To-Do List & endpoint API.
- `app/Http/Controllers/Auth/AuthController.php`: Controller untuk registrasi, login, dan logout.
- `app/Http/Requests/TodoRequest.php`: Form Request terpusat untuk memvalidasi input task (store & update).
- `app/Models/Todo.php`: Model Todo dengan local query scope `scopeSearch` untuk pencarian.
- `routes/web.php`: Definisi rute web dan API endpoint (semua dilindungi middleware `auth`).
- `resources/views/todo/app.blade.php`: Halaman aplikasi To-Do List.
- `resources/views/auth/`: Halaman Login & Register.

## Cara Instalasi & Menjalankan Project

1. **Clone repository ini** (atau pastikan folder project sudah berada di server lokal seperti Laragon/XAMPP).
2. **Instal dependensi PHP & JavaScript**:
   ```bash
   composer install
   npm install
   ```
3. **Konfigurasi Environment**:
   Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda:
   ```bash
   cp .env.example .env
   ```
4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```
5. **Jalankan Migrasi Database**:
   ```bash
   php artisan migrate
   ```
6. **Jalankan local development server**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser melalui URL: `http://127.0.0.1:8000` atau link virtual host Laragon Anda.
