# Aplikasi Data Mahasiswa

Aplikasi CRUD sederhana menggunakan PHP 8, MySQL, PDO, Composer, dan Dotenv.

## Kebutuhan
- PHP 8.0 atau lebih baru
- MySQL/MariaDB
- Composer
- Ekstensi PHP `pdo_mysql`

## Cara menjalankan
1. Salin folder proyek ke folder web server lokal, misalnya `C:\laragon\www\data-mahasiswa`.
2. Buat database dan tabel dengan mengimpor file `database.sql` melalui phpMyAdmin atau MySQL.
3. Salin `.env.example` menjadi `.env`.
4. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, dan `DB_PASS` di `.env`.
5. Buka terminal pada folder proyek, lalu jalankan:
   ```bash
   composer install
   ```
6. Buka `http://localhost/data-mahasiswa/` di browser.

## Penerapan tiga prinsip pada tugas

### 1. Codebase
Seluruh kode aplikasi disimpan dalam satu repository Git. Perubahan kode dapat dilacak melalui riwayat commit. File `.gitignore` mencegah folder `vendor` dan file rahasia `.env` ikut diunggah.

### 2. Dependencies
Kebutuhan aplikasi dideklarasikan pada `composer.json`, yaitu PHP, ekstensi PDO, dan paket `vlucas/phpdotenv`. Perintah `composer install` memasang dependency yang dibutuhkan.

### 3. Development Configuration
Konfigurasi lingkungan dipisahkan dari kode program melalui file `.env`. File `.env.example` menjadi contoh konfigurasi yang aman untuk dibagikan, sedangkan `.env` lokal tidak diunggah ke repository.

## Fitur
- Menampilkan data mahasiswa
- Menambahkan data mahasiswa
- Mengubah data mahasiswa
- Menghapus data mahasiswa
- Validasi input sederhana dan prepared statements PDO
