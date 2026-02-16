# MyTugas

Aplikasi manajemen tugas berbasis PHP + MySQL dengan fitur:

- Autentikasi pengguna (login/register/logout)
- CRUD tugas
- Kategori tugas
- Filter, pencarian, dan pengurutan
- Penanda selesai/belum selesai
- Upload foto profil
- Upload bukti tugas (evidence gallery)
- Proteksi CSRF dasar pada form

## Teknologi

- PHP (native)
- MySQL / MariaDB
- Bootstrap 5 + Bootstrap Icons
- JavaScript (vanilla)

## Prasyarat

- Laragon/XAMPP/WAMP (atau stack PHP + MySQL lain)
- PHP 8.0+ (disarankan)
- MySQL/MariaDB aktif

## Konfigurasi

File konfigurasi koneksi database ada di `Config.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "todolist_db";
```

Sesuaikan jika kredensial database Anda berbeda.

## Setup Database

1. Buat database:

```sql
CREATE DATABASE IF NOT EXISTS todolist_db;
USE todolist_db;
```

2. Buat tabel `users`:

```sql
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  profile_image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

3. Buat tabel `todos`:

```sql
CREATE TABLE IF NOT EXISTS todos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  task VARCHAR(255) NOT NULL,
  category ENUM('Umum','Sekolah','Pekerjaan','Private') NOT NULL DEFAULT 'Umum',
  deadline DATE NULL,
  status TINYINT(1) NOT NULL DEFAULT 0,
  evidence_image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## Cara Menjalankan

1. Salin project ke web root, contoh:
   `C:\laragon\www\TODOLIST`
2. Import/buat database sesuai bagian setup.
3. Jalankan Apache + MySQL.
4. Buka di browser:
   `http://localhost/TODOLIST/Register.php`

## Struktur Folder Singkat

- `Index.php` - Halaman utama dashboard
- `Login.php` / `Register.php` - Autentikasi
- `components/` - Komponen UI (sidebar, topbar, modal, dll)
- `css/style.css` - Style utama
- `js/script.js` - Interaksi frontend
- `uploads/profile/` - File foto profil
- `uploads/evidence/` - File bukti tugas

## Catatan Keamanan

- CSRF token sudah digunakan untuk request penting.
- Password disimpan menggunakan hash (`password_hash`) pada proses registrasi.
- Pastikan folder `uploads/` dapat ditulis oleh web server.

## Lisensi

Gunakan bebas untuk pembelajaran dan pengembangan internal.
