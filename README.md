<p align="center">
  <img src="public/assets/Img/BSI.png" alt="Logo Presma UBSI" width="140" />
</p>

<h1 align="center">Presma UBSI</h1>

<p align="center">
  Aplikasi web <b>Prestasi Mahasiswa</b> berbasis CodeIgniter 4 untuk mengelola, memverifikasi, dan menampilkan data prestasi mahasiswa.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+" />
  <img src="https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white" alt="CodeIgniter 4" />
  <img src="https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="MIT License" />
</p>

---
## Fitur Utama

- **Publik**: halaman beranda, daftar/detail prestasi, dan kontak.
- **Auth**: login, logout, lupa password, reset password lewat email (SMTP Gmail).
- **Admin**: dashboard, kelola data prestasi (tambah/edit/hapus), kelola akun admin/mahasiswa.
- **Mahasiswa**: dashboard, cek prestasi, kirim laporan/report.

## Tech Stack

- PHP `^8.2`
- CodeIgniter `^4.7`
- MySQL/MariaDB (`MySQLi`)
- Composer
- PHPUnit (testing)

## Struktur Project

```text
presma/
笏懌楳笏 app/
笏・  笏懌楳笏 Config/
笏・  笏・  笏懌楳笏 App.php              # Konfigurasi utama aplikasi (baseURL, dll.)
笏・  笏・  笏懌楳笏 Database.php         # Konfigurasi koneksi database
笏・  笏・  笏懌楳笏 Filters.php          # Registrasi filter (auth, alreadyLoggedIn, dll.)
笏・  笏・  笏披楳笏 Routes.php           # Definisi route aplikasi
笏・  笏懌楳笏 Controllers/
笏・  笏・  笏懌楳笏 Admin/
笏・  笏・  笏・  笏懌楳笏 DashboardController.php   # Dashboard & update data admin
笏・  笏・  笏・  笏懌楳笏 PrestasiController.php    # CRUD prestasi
笏・  笏・  笏・  笏披楳笏 UserController.php        # CRUD akun admin/user
笏・  笏・  笏懌楳笏 Auth/
笏・  笏・  笏・  笏懌楳笏 LoginController.php       # Login/logout
笏・  笏・  笏・  笏披楳笏 ForgotPasswordController.php # Lupa/reset password
笏・  笏・  笏懌楳笏 Mahasiswa/
笏・  笏・  笏・  笏懌楳笏 DashboardController.php   # Dashboard mahasiswa & cek prestasi
笏・  笏・  笏・  笏披楳笏 ReportController.php      # Laporan mahasiswa
笏・  笏・  笏披楳笏 Public/
笏・  笏・      笏披楳笏 HomeController.php        # Halaman publik (index/prestasi/contact/blog)
笏・  笏懌楳笏 Database/
笏・  笏・  笏懌楳笏 Migrations/          # Migration (kosong, belum ada file migration)
笏・  笏・  笏披楳笏 Seeds/               # Seeder (kosong)
笏・  笏懌楳笏 Filters/
笏・  笏・  笏懌楳笏 Auth.php             # Filter: wajib login
笏・  笏・  笏披楳笏 AlreadyLoggedIn.php  # Filter: cegah akses login saat sudah login
笏・  笏懌楳笏 Models/
笏・  笏・  笏懌楳笏 PrestasiModel.php    # Model tabel `prestasi`
笏・  笏・  笏披楳笏 UsersModel.php       # Model tabel `users`
笏・  笏披楳笏 Views/
笏・      笏懌楳笏 Admin/               # View admin
笏・      笏懌楳笏 Auth/                # View login/forgot/reset password
笏・      笏懌楳笏 Emails/              # Template email
笏・      笏懌楳笏 Errors/              # Halaman error
笏・      笏懌楳笏 Home/                # View halaman publik
笏・      笏懌楳笏 Layouts/             # Layout/template
笏・      笏懌楳笏 Mahasiswa/           # View mahasiswa
笏・      笏披楳笏 Pagination/          # Template pagination
笏懌楳笏 public/
笏・  笏懌楳笏 index.php                # Entry point aplikasi (document root)
笏・  笏披楳笏 assets/                  # Asset publik (CSS/JS/img/upload)
笏懌楳笏 tests/                       # Unit/feature tests
笏懌楳笏 writable/                    # Cache, logs, session, uploads (harus writable)
笏懌楳笏 .env                         # Konfigurasi environment lokal (jangan di-commit)
笏懌楳笏 composer.json
笏懌楳笏 phpunit.xml.dist
笏懌楳笏 spark                        # CLI CodeIgniter
笏披楳笏 README.md
```

## Prasyarat

Pastikan software berikut sudah terpasang:

- **PHP 8.2+** (disarankan 8.2 sesuai `composer.json`)
- **Composer 2+**
- **MySQL/MariaDB**
- Web server (Apache/Nginx) atau cukup PHP built-in server untuk development

Ekstensi PHP yang wajib aktif:

- `intl`
- `mbstring`
- `json` (biasanya sudah aktif)
- `mysqli` / `mysqlnd` (untuk MySQL)
- `curl` (untuk HTTP/email tertentu)

> Catatan: Project ini memakai CodeIgniter 4.7+ dan butuh PHP `^8.2`.

## Cara Instalasi (Urut, Lokal/Development)

### 1. Clone / buka project

```bash
git clone <url-repo> presma
cd presma
```

Jika project sudah ada di lokal, langsung masuk ke folder project:

```bash
cd "C:\Data\Project Web\presma"
```

### 2. Install dependency PHP

```bash
composer install
```

Tunggu sampai folder `vendor/` terbuat.

### 3. Siapkan file `.env`

Project ini sudah memakai file `.env` di root. Jika belum ada, salin dari contoh CI4 lalu sesuaikan:

```bash
copy env .env
```

Di Linux/macOS:

```bash
cp env .env
```

Lalu buka `.env` dan pastikan nilai penting ini benar:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://127.0.0.1:8080/'
app.forceGlobalSecureRequests = false

database.default.hostname = localhost
database.default.database = prestasi_db
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.port = 3306
```

> Gunakan `CI_ENVIRONMENT = development` saat instalasi/debug agar error mudah dilihat. Ubah ke `production` saat deploy.

### 4. Buat database

Buat database MySQL sesuai nama di `.env` (default: `prestasi_db`).

Contoh lewat MySQL client:

```sql
CREATE DATABASE prestasi_db CHARACTER SET utf8 COLLATE utf8_general_ci;
```

### 5. Buat tabel yang dibutuhkan

Project ini belum menyediakan file migration. Buat tabel `users` dan `prestasi` secara manual.

```sql
USE prestasi_db;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nomor INT NULL,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(150) NULL,
  nim VARCHAR(30) NULL,
  prodi VARCHAR(150) NULL,
  kampus VARCHAR(150) NULL,
  telp VARCHAR(30) NULL,
  email VARCHAR(150) NULL,
  posisi VARCHAR(100) NULL,
  role ENUM('Admin','Mahasiswa') NOT NULL DEFAULT 'Mahasiswa',
  sertifikat VARCHAR(255) NULL,
  reset_token VARCHAR(255) NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY users_username_unique (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE prestasi (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(150) NULL,
  nim VARCHAR(30) NULL,
  prodi VARCHAR(150) NULL,
  kampus VARCHAR(150) NULL,
  prestasi VARCHAR(255) NULL,
  kegiatan VARCHAR(255) NULL,
  tahun VARCHAR(10) NULL,
  kategori VARCHAR(100) NULL,
  tingkat VARCHAR(100) NULL,
  judul VARCHAR(255) NULL,
  isi TEXT NULL,
  gambar VARCHAR(255) NULL,
  nomor INT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

### 6. Buat akun admin pertama

Password harus **hash** (bukan plain text), karena login memakai `password_verify()`.

Generate hash password:

```bash
php -r "echo password_hash('Admin123!', PASSWORD_DEFAULT), PHP_EOL;"
```

Lalu insert user admin (ganti `<HASH_PASSWORD>` dengan hasil hash):

```sql
INSERT INTO users (nomor, username, password, nama, email, role, created_at, updated_at)
VALUES (1, 'admin', '<HASH_PASSWORD>', 'Administrator', 'admin@example.com', 'Admin', NOW(), NOW());
```

Contoh akun (setelah SQL di atas dijalankan dengan hash Anda sendiri):

- Username: `admin`
- Password: `Admin123!` (atau password yang Anda hash)

### 7. Pastikan folder `writable/` bisa ditulis

CodeIgniter butuh akses tulis ke `writable/` untuk cache, log, dan session.

Windows (biasanya sudah aman). Jika ada error permission, pastikan folder tidak read-only.

Linux/macOS:

```bash
chmod -R 775 writable
```

### 8. Jalankan aplikasi

Jalankan dari root project:

```bash
php spark serve
```

Buka:

- `http://127.0.0.1:8080/` (redirect ke halaman index)
- `http://127.0.0.1:8080/login` (halaman login)

## Konfigurasi Email (Lupa Password / Report)

Fitur reset password dan report memakai SMTP Gmail. Isi di `.env`:

```ini
email.fromEmail = your-gmail@gmail.com
email.fromName = "Presma UBSI"
email.protocol = smtp
email.SMTPHost = smtp.gmail.com
email.SMTPUser = your-gmail@gmail.com
email.SMTPPass = your-16-char-app-password
email.SMTPPort = 587
email.SMTPCrypto = tls
email.mailType = html
```

Langkah Gmail:

1. Aktifkan **2-Step Verification** pada akun Gmail.
2. Buat **App Password** (Google Account > Security > App passwords).
3. Pakai App Password 16 karakter sebagai `email.SMTPPass`.
4. Jangan commit `.env` ke Git.

## Route Penting

| Method | URL | Keterangan | Akses |
|---|---|---|---|
| GET | `/` | Redirect ke `/index` | Publik |
| GET | `/index` | Halaman utama | Publik |
| GET | `/prestasi` | Daftar prestasi publik | Publik |
| GET | `/contact` | Halaman kontak | Publik |
| GET | `/blog/{id}` | Detail blog/prestasi | Publik |
| GET | `/login` | Form login | Guest |
| POST | `/login_action` | Proses login | Guest |
| GET | `/forgot_password` | Form lupa password | Publik |
| GET | `/dashboard_admin` | Dashboard admin | Login (Admin) |
| GET | `/dashboard_mahasiswa` | Dashboard mahasiswa | Login (Mahasiswa) |
| GET | `/form` | Form tambah prestasi | Login |
| GET | `/table` | Tabel data prestasi | Login |
| GET | `/form_admin` | Form tambah admin/user | Login |
| GET | `/table_admin` | Tabel admin/user | Login |
| GET | `/logout` | Logout | Login |

> Definisi lengkap ada di `app/Config/Routes.php`.

## Menjalankan Test

```bash
composer test
```

atau:

```bash
php vendor/bin/phpunit
```

## Troubleshooting (Error Umum & Solusi)

### 1. `composer: command not found` / `'composer' is not recognized`
- **Penyebab:** Composer belum terpasang atau belum masuk PATH.
- **Solusi:** Install Composer dari https://getcomposer.org/download/ lalu buka terminal baru. Cek dengan `composer -V`.

### 2. `php: command not found` / `'php' is not recognized`
- **Penyebab:** PHP belum terpasang atau belum masuk PATH.
- **Solusi:** Install PHP 8.2+ (XAMPP/Laragon/manual), tambahkan folder PHP ke PATH, lalu cek `php -v`.

### 3. `composer install` gagal karena versi PHP / ekstensi
- **Error contoh:** `your php version (8.x) does not satisfy requirement ^8.2`, atau ekstensi `intl`/`mbstring` hilang.
- **Solusi:**
  - Pastikan `php -v` menunjukkan PHP 8.2+.
  - Aktifkan ekstensi di `php.ini`:
    ```ini
    extension=intl
    extension=mbstring
    extension=mysqli
    extension=curl
    ```
  - Restart terminal/web server, lalu jalankan `composer install` ulang.

### 4. Halaman blank / error 500 saat dibuka
- **Penyebab:** environment production menyembunyikan detail error, atau konfigurasi belum benar.
- **Solusi:**
  - Set `CI_ENVIRONMENT = development` di `.env`.
  - Cek log di `writable/logs/log-YYYY-MM-DD.log`.
  - Pastikan `vendor/` sudah ada (`composer install`).

### 5. `Whoops! We seem to have hit a snag` / database connection error
- **Penyebab:** Database belum dibuat, kredensial DB salah, atau MySQL belum jalan.
- **Solusi:**
  - Pastikan service MySQL/MariaDB aktif.
  - Cek `.env`: `database.default.hostname`, `database.default.database`, `database.default.username`, `database.default.password`.
  - Pastikan database `prestasi_db` sudah dibuat.
  - Cek detail error di `writable/logs/`.

### 6. `Table 'prestasi_db.users' doesn't exist` / tabel tidak ditemukan
- **Penyebab:** Tabel belum dibuat (project ini belum punya migration).
- **Solusi:** Jalankan SQL pembuatan tabel `users` dan `prestasi` pada bagian instalasi langkah 5.

### 7. Tidak bisa login admin
- **Penyebab:** Belum ada akun admin, atau password di DB masih plain text.
- **Solusi:**
  - Pastikan ada user dengan `role = 'Admin'` di tabel `users`.
  - Pastikan kolom `password` berisi hash dari `password_hash()`.
  - Generate hash baru: `php -r "echo password_hash('Admin123!', PASSWORD_DEFAULT), PHP_EOL;"` lalu update/insert ke DB.

### 8. CSS/JS/gambar tidak muncul
- **Penyebab:** `app.baseURL` salah atau asset path tidak sesuai.
- **Solusi:**
  - Pastikan `app.baseURL` di `.env` sesuai alamat yang dipakai, contoh `http://127.0.0.1:8080/`.
  - Jalankan lewat `php spark serve` dari root project.
  - Jangan buka file `public/index.php` langsung tanpa server.

### 9. `404` saat akses URL selain halaman utama
- **Penyebab:** Server tidak mengarah ke `public/` atau rewrite tidak aktif.
- **Solusi:**
  - Untuk development, gunakan `php spark serve` (paling mudah).
  - Jika pakai Apache/XAMPP, arahkan DocumentRoot ke folder `public/`.
  - Pastikan `mod_rewrite` aktif dan `.htaccess` di `public/` terbaca.

### 10. Error upload gambar prestasi
- **Penyebab:** Folder tujuan upload belum ada / tidak writable, atau ukuran/tipe file tidak valid.
- **Solusi:**
  - Pastikan folder `public/assets/Img/` ada dan bisa ditulis.
  - Gunakan file gambar `jpg`, `jpeg`, `png`, atau `gif`.
  - Cek batas upload PHP di `php.ini` (`upload_max_filesize`, `post_max_size`) lalu restart server.

### 11. Session/login tidak tersimpan
- **Penyebab:** Folder `writable/session` tidak bisa ditulis.
- **Solusi:** Pastikan folder `writable/` writable. Cek juga konfigurasi session di `.env` (`session.savePath` bisa dibiarkan `null`).

### 12. Email reset password gagal terkirim
- **Penyebab:** App Password Gmail salah, 2-Step Verification belum aktif, atau konfigurasi SMTP salah.
- **Solusi:**
  - Pastikan `email.SMTPPass` memakai **App Password** (bukan password akun Gmail biasa).
  - Pastikan `email.SMTPHost=smtp.gmail.com`, `email.SMTPPort=587`, `email.SMTPCrypto=tls`.
  - Cek log di `writable/logs/`.
  - Jangan simpan App Password di repo publik.

### 13. Port `8080` sudah dipakai
- **Penyebab:** Port default `php spark serve` sedang dipakai proses lain.
- **Solusi:** Jalankan dengan port lain:

```bash
php spark serve --port 8081
```

Lalu sesuaikan `app.baseURL` menjadi `http://127.0.0.1:8081/`.

## Catatan Keamanan

- Jangan commit `.env` (berisi kredensial database/email).
- Ganti password admin default setelah login pertama.
- Gunakan `CI_ENVIRONMENT = production` saat deploy.
- Arahkan web server ke folder `public/`, bukan root project.

## Lisensi

Project ini memakai base CodeIgniter 4 App Starter (MIT License). Lihat file `LICENSE`.
