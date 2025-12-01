# Batik Price Expert

Sistem estimasi harga batik tulis terbaik yang menggunakan teknologi hybrid fuzzy logic dan sistem pakar berbasis aturan untuk membantu pelaku UMKM dalam menentukan harga produk secara akurat.

## Fitur

- Estimasi harga batik tulis yang akurat menggunakan teknologi hybrid fuzzy logic
- Antarmuka modern dengan tema Batik Pesisir + Glassmorphism
- Sistem manajemen UMKM untuk pelaku usaha batik
- Responsif dan mudah digunakan

## Teknologi yang Digunakan

- Laravel 11
- Tailwind CSS
- PHP 8.2+
- MySQL
- Node.js
- Vite

## Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js >= 18
- NPM
- MySQL

## Instalasi

1. Clone repositori ini:
   ```bash
   git clone <repository-url>
   cd batik_umkm
   ```

2. Install dependensi PHP:
   ```bash
   composer install
   ```

3. Install dependensi Node.js:
   ```bash
   npm install
   ```

4. Salin file `.env.example` ke `.env` dan sesuaikan konfigurasi database:
   ```bash
   cp .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Konfigurasi database di file `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=username_database
   DB_PASSWORD=password_database
   ```

7. Jalankan migrasi database:
   ```bash
   php artisan migrate --seed
   ```

8. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```

9. Jalankan command berikut untuk memantau perubahan CSS/JS:
   ```bash
   npm run dev
   ```
   
   Atau build untuk production:
   ```bash
   npm run build
   ```

## Tema Desain: Batik Pesisir + Glassmorphism

Aplikasi ini menggunakan desain yang menggabungkan elemen tradisional batik pesisir dengan gaya modern glassmorphism:

- Warna utama: Deep Ocean Blue (#1C4E80), Turquoise (#40BFC1), Coral (#F28C8C), Brown Dark (#8B5E3C)
- Efek glassmorphism pada navbar, card, dan container
- Background dengan pola batik pesisir
- Kontras teks yang tinggi untuk aksesibilitas
- Desain responsif untuk semua ukuran layar

## Struktur Project

```
resources/
├── css/
│   └── app.css          # Tailwind CSS + custom glassmorphism
├── js/
│   ├── app.js           # JavaScript utama
│   └── bootstrap.js     # Setup dasar
└── views/
    ├── layouts/
    │   └── app.blade.php # Layout utama dengan Tailwind
    ├── components/      # Komponen UI
    │   ├── glass-navbar.blade.php
    │   ├── glass-card.blade.php
    │   └── glass-button.blade.php
    └── ...
```

## Komponen UI

- `glass-navbar`: Navbar dengan efek glassmorphism
- `glass-card`: Card dengan efek kaca
- `glass-button`: Button dengan efek kaca

## Konfigurasi Tailwind CSS

- Warna custom sesuai tema batik pesisir
- Utilitas glassmorphism
- Background pattern batik

## Pengembangan

Untuk pengembangan lebih lanjut:

1. Untuk menyesuaikan warna, ubah di `tailwind.config.js`
2. Untuk menyesuaikan efek glassmorphism, ubah di `resources/css/app.css`
3. Untuk membuat komponen baru, gunakan struktur yang konsisten dengan komponen yang telah ada

## Lisensi

Project ini adalah bagian dari sistem Batik Price Expert untuk pengembangan UMKM batik di Indonesia."# AnalytikBatik" 
