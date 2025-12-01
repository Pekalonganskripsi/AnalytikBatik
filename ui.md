Saya ingin Anda membantu saya mendesain tampilan UI website Laravel 11 menggunakan Tailwind CSS, dengan tema Batik Pesisir + Glassmorphism, yang sederhana, mudah digunakan, tidak berat, dan tampak modern.

🎯 Tujuan Utama

Menghasilkan tampilan UI modern, rapi, dan nyaman digunakan.

Menggabungkan background batik pesisir dengan elemen UI bergaya glassmorphism.

Mendesain komponen antarmuka yang mudah dibaca, kontras tinggi, dan responsif.

Menggunakan Tailwind CSS sebagai inti styling.

Jika diperlukan, siapkan setup Vue 3 + Vite dalam Laravel.

🔧 Instruksi Teknis yang Harus Anda Ikuti

1. Gunakan Tailwind CSS

Siapkan konfigurasi lengkap Tailwind untuk Laravel 11 (via Vite).

Tambahkan custom Tailwind config untuk:

warna-warna batik pesisir (biru laut, coral, coklat gelap, turquoise)

glassmorphism utilities (blur-xl, backdrop-blur, bg-white/20, border-white/20)

2. Background Batik Pesisir

Gunakan placeholder URL untuk gambar batik.

Terapkan opacity & overlay gradient supaya teks tetap terbaca.

Pastikan background tidak mengalahkan konten.

3. Style Glassmorphism

Elemen yang wajib tampil gaya kaca:

Navbar

Card

Sidebar (jika ada)

Container section

Button tertentu (opsional)

Glassmorphism menggunakan:

backdrop-blur-xl  
bg-white/20  
border border-white/30  
shadow-lg  
rounded-xl

4. Kontras Teks

Gunakan teks putih jika background gelap.

Gunakan teks slate/neutral jika background ringan.

Wajib memenuhi aksesibilitas minimal 4.5:1 (kontras).

Berikan aturan otomatis jika memungkinkan.

📦 Vue 3 + Vite (Jika diperlukan UI interaktif)

Tambahkan petunjuk instalasi Vue 3 di Laravel 11.

Berikan contoh komponen Vue:

Navbar interaktif

Card hover effect

Modal glassmorphism

Berikan kode lengkap:

vite.config.js

app.js atau app.ts

🧩 Output yang Harus Anda Hasilkan
A. Konfigurasi Tailwind lengkap

tailwind.config.js

postcss.config.js

Direktori/resources setup

B. Kode Blade Laravel 11 untuk layout utama

Contoh file:

resources/views/layouts/app.blade.php

Gunakan Tailwind + glassmorphism

Background batik pesisir

C. Komponen UI Tailwind

Berikan kode penuh untuk:

Navbar glassmorphism

Card glassmorphism

Button

Hero section

Footer

D. Jika menggunakan Vue

Contoh komponen Vue 3:

navbar

card interactive

modal

Lengkap dengan script + template + style

📘 Gaya Desain Batik Pesisir

Motif ombak, flora pesisir, garis organik

Warna utama:

Deep Ocean Blue

Turquoise Green

Coral Orange

Brown / Tan

UI harus tetap modern meskipun bertema tradisional

📝 Output Akhir

Berikan kode lengkap, penjelasan, dan struktur folder yang bisa langsung saya terapkan pada project Laravel 11 tanpa error.

Fokus pada:

Kesederhanaan

Kenyamanan penggunaan

Estetika modern

Integrasi Tailwind + Glassmorphism + Batik

Opsional: Vue 3 interaktif

Pastikan semua output siap digunakan tanpa harus banyak mengubah konfigurasi Laravel 11 bawaan.
