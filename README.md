<img width="1220" height="587" alt="image" src="https://github.com/user-attachments/assets/2c020bec-95a9-4f73-b299-c7dee425b604" />

# Sistem Pendukung Keputusan (SAW) - Laravel 10

Proyek ini adalah aplikasi Sistem Pendukung Keputusan menggunakan metode **Simple Additive Weighting (SAW)** yang dibangun dengan Laravel 10, Livewire 3, dan Tailwind CSS.

## Prasyarat

Sebelum memulai, pastikan perangkat Anda sudah terinstall:

- **PHP** (Minimal versi 8.1)
- **Composer**
- **Node.js & NPM**
- **Database Server** (MySQL/MariaDB atau SQLite)

## Langkah-langkah Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek di perangkat baru:

### 1. Persiapan Folder Proyek

Jika Anda mendapatkan proyek ini dari Git, jalankan:

```bash
git clone <url-repository>
cd laravel10
```

### 2. Install Dependensi PHP

Jalankan perintah berikut untuk mengunduh semua library PHP yang dibutuhkan:

```bash
composer install
```

### 3. Install Dependensi Frontend

Jalankan perintah berikut untuk mengunduh library JavaScript dan CSS:

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

_Catatan: Di Windows (PowerShell), gunakan `copy .env.example .env`._

### 5. Generate Key Aplikasi

Jalankan perintah untuk membuat kunci keamanan aplikasi:

```bash
php artisan key:generate
```

### 6. Konfigurasi Database

Buka file `.env` dan sesuaikan bagian database berikut sesuai dengan pengaturan perangkat Anda:

**Contoh untuk MySQL:**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

**Contoh untuk SQLite:**

```env
DB_CONNECTION=sqlite
# Kosongkan DB_DATABASE atau biarkan default
```

### 7. Migrasi dan Seeding

Jalankan migrasi untuk membuat tabel dan mengisi data awal (seperti akun admin):

```bash
php artisan migrate --seed
```

---

## Cara Menjalankan Aplikasi

Anda perlu menjalankan dua perintah di terminal yang berbeda:

### 1. Menjalankan Server Laravel

```bash
php artisan serve
```

Akses aplikasi melalui browser di: `http://127.0.0.1:8000`

### 2. Menjalankan Vite (untuk CSS & JS)

```bash
npm run dev
```

---

## Informasi Akun Default

Setelah melakukan seeding, Anda dapat login menggunakan akun berikut:

- **Email:** `admin@gmail.com`
- **Password:** `admin`

---

## Teknologi yang Digunakan

- **Laravel 10** - Framework PHP
- **Livewire 3** - Full-stack framework untuk Laravel
- **Volt** - Functional API untuk Livewire
- **Tailwind CSS** - Styling CSS
- **Vite** - Build tool frontend
