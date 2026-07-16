Berikut adalah file `README.md` yang lengkap dan profesional untuk project blog Anda. Anda bisa menyimpannya di folder utama project dengan nama `README.md`.

```markdown
# 📝 Blog Modern - PHP Native CRUD

Aplikasi Blog modern yang dibangun menggunakan **PHP Native (Tanpa Framework)**. Aplikasi ini dilengkapi dengan sistem autentikasi (Login & Register), manajemen artikel (CRUD), keamanan tingkat lanjut, serta antarmuka (UI) yang responsif dan modern menggunakan CSS murni.

## ✨ Fitur Utama

- **Autentikasi & Otorisasi**
  - Registrasi & Login Pengguna
  - Password Hashing (Bcrypt)
  - Role-based Access Control (Admin & User biasa)
- **Manajemen Artikel (CRUD)**
  - Buat, Baca, Update, dan Hapus Artikel
  - Upload Gambar Cover dengan validasi ketat (MIME type, Ekstensi, Ukuran)
  - Auto-generate Slug URL
  - Status Artikel (Draft / Published)
- **Halaman Publik**
  - Daftar artikel dengan Pagination
  - Pencarian Artikel (Search)
  - Halaman detail artikel dengan hitungan Views
- **Keamanan (Security)**
  - **PDO Prepared Statements** untuk mencegah SQL Injection
  - **CSRF Token** pada semua form untuk mencegah Cross-Site Request Forgery
  - **XSS Protection** menggunakan `htmlspecialchars()` pada output
  - **Session Management** yang aman (HttpOnly, SameSite cookies)
- **UI/UX**
  - Desain modern, bersih, dan sepenuhnya responsif (Mobile-friendly)
  - Flash messages untuk notifikasi aksi pengguna
  - Vanilla CSS & JavaScript (Tanpa bootstrap/tailwind)

## 🛠️ Tech Stack

- **Backend:** PHP 8.x (Native)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Custom), Vanilla JavaScript
- **Font:** Google Fonts (Inter)

## 📋 Persyaratan Sistem

- PHP versi 7.4 atau 8.x
- MySQL versi 5.7 atau MariaDB 10.4 ke atas
- Ekstensi PHP aktif: `pdo_mysql`, `fileinfo`, `mbstring`

## 🚀 Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di lingkungan lokal Anda:

1. **Download/Clone Project**
   Letakkan folder proyek (`blog-app`) di dalam direktori web server Anda:
   - XAMPP: `C:\xampp\htdocs\blog-app`
   - WAMP: `C:\wamp\www\blog-app`
   - Laragon: `C:\laragon\www\blog-app`

2. **Setup Database**
   - Buka phpMyAdmin (`http://localhost/phpmyadmin`)
   - Buat database baru dengan nama `blog_db`
   - Import file `database.sql` yang ada di folder proyek ke dalam database `blog_db`

3. **Konfigurasi Koneksi**
   - Buka file `config/database.php`
   - Sesuaikan pengaturan koneksi jika berbeda:
     ```php
     private $host = "localhost";
     private $db_name = "blog_db";
     private $username = "root"; // default XAMPP
     private $password = "";     // default XAMPP kosong
     ```

4. **Buat Folder Uploads**
   - Buat folder baru bernama `uploads` di dalam folder proyek (`blog-app/uploads`).
   - Pastikan folder ini memiliki permission untuk menulis (write access).

5. **Reset Password Admin (Penting!)**
   Karena masalah hash pada SQL sebelumnya, buat file `reset-admin.php` di folder utama:
   ```php
   getConnection();
   $hash = password_hash('admin123', PASSWORD_DEFAULT);
   $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = 'admin@blog.com'");
   $stmt->execute([$hash]);
   echo "Password admin berhasil direset! Silakan hapus file ini.";
   ?>
   ```
   - Akses di browser: `http://localhost/blog-app/reset-admin.php`
   - Setelah berhasil, **HAPUS** file `reset-admin.php` tersebut.

6. **Akses Aplikasi**
   Buka browser dan ketikkan: `http://localhost/blog-app`

## 🔑 Akun Demo

Setelah melakukan reset password seperti langkah di atas, Anda bisa login menggunakan akun berikut:

- **Email:** `admin@blog.com`
- **Password:** `admin123`

*(Anda juga bisa mendaftar akun baru melalui halaman Register)*

## 📁 Struktur Folder

```
blog-app/
├── assets/             # File CSS dan JavaScript
│   ├── css/style.css
│   └── js/script.js
├── auth/               # Halaman autentikasi
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── admin/              # Halaman Dashboard (CRUD)
│   ├── index.php       # Dashboard utama
│   ├── posts.php       # List semua post
│   ├── post-create.php # Tambah post
│   ├── post-edit.php   # Edit post
│   └── post-delete.php # Hapus post
├── config/             # Konfigurasi sistem
│   ├── config.php      # Konfigurasi umum & session
│   └── database.php    # Koneksi database PDO
├── includes/           # File helper dan layout
│   ├── auth.php        # Fungsi login/role
│   ├── functions.php   # Fungsi utility (sanitize, slug, csrf, dll)
│   ├── header.php      # Layout bagian atas
│   └── footer.php      # Layout bagian bawah
├── uploads/            # Folder penyimpanan gambar upload
├── index.php           # Halaman beranda (Public)
├── post.php            # Halaman detail artikel (Public)
├── database.sql        # Struktur database
└── README.md           # Dokumentasi ini
```

## 🔒 Penjelasan Keamanan

1. **SQL Injection:** Semua query database menggunakan **PDO Prepared Statements** (`prepare()` dan `execute()`), sehingga input tidak pernah digabung langsung ke string SQL.
2. **XSS (Cross-Site Scripting):** Setiap data yang keluar dari database atau inputan user ditampilkan menggunakan fungsi `sanitize()` yang memanfaatkan `htmlspecialchars()`.
3. **CSRF (Cross-Site Request Forgery):** Setiap form HTML disisipkan token acak (`csrf_field()`) yang divalidasi di sisi server (`verify_csrf()`) sebelum data diproses.
4. **File Upload:** Validasi gambar tidak hanya melihat ekstensi, tetapi juga memvalidasi MIME Type asli menggunakan `finfo_open()` untuk mencegah upload file berbahaya yang disamarkan.
5. **Password:** Password disimpan dalam bentuk hash menggunakan algoritma default PHP (`PASSWORD_DEFAULT` / Bcrypt).

## 📄 Lisensi

Proyek ini bersifat open-source dan bebas digunakan untuk tujuan pembelajaran maupun pengembangan lebih lanjut.

---

Dibuat dengan ❤️ menggunakan PHP Native.
```