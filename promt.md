Judul Aplikasi:
Batik Price Expert – Estimator Harga Batik Tulis Berbasis Hybrid Fuzzy Logic + Rule-Based Expert System

Gambaran Umum

Bangun aplikasi web berbasis PHP Laravel 11, database MySQL, tampilan TailwindCSS, berjalan di lingkungan Laragon, dan mendukung banyak akun UMKM (multi-user, multi-tenant sederhana).

Aplikasi ini membantu pelaku UMKM batik tulis melakukan estimasi harga berdasarkan:

jenis kain

ukuran kain

tingkat kerumitan motif

jumlah warna

jenis pewarna

lama pengerjaan

reputasi pengrajin

kondisi pasar

Aplikasi menggunakan pendekatan Hybrid Sistem Pakar: Rule-Based + Fuzzy Logic.

🎨 Tampilan & UI/UX

Gunakan TailwindCSS dengan gaya visual:

tema Ilustrasi Handmade

nuansa Batik Pesisir

warna yang disarankan:

biru pesisir (#1C4E80)

coklat sogan (#8B5E3C)

krem serat kain (#F3EDE2)

ikon/ornamen handmade (goresan brush, corak pola batik)

Tone: hangat, tradisional-modern, ringan dan bersih.

🧩 Fitur-Fitur Utama

1. Registrasi & Login UMKM

setiap UMKM memiliki akun sendiri

setiap akun hanya melihat data miliknya

tabel users + kolom umkm_name

2. Dashboard UMKM

ringkasan estimasi harga terakhir

statistik (opsional)

tombol cepat “Buat Estimasi Baru”

3. Form Input Estimasi Harga Batik

Field:

jenis_kain

ukuran_kain

kerumitan_motif

jumlah_warna

jenis_pewarna

lama_pengerjaan

reputasi_pengrajin

kondisi_pasar

Validasi lengkap.

4. Mesin Rule-Based Expert System

Gunakan aturan:

IF jenis_kain = primisima THEN base_price = 250000
IF ukuran = besar THEN +150000
IF kerumitan = rumit THEN +200000
IF jumlah_warna > 5 THEN +200000
IF pewarna = alami THEN +150000
IF lama >7 hari THEN +200000
IF reputasi = master THEN +300000
IF pasar = tinggi THEN +100000

5. Mesin Fuzzy Logic

Input fuzzy:

Kerumitan (low, medium, high)

Jumlah warna (few, medium, many)

Lama pengerjaan (short, medium, long)

Output fuzzy:

harga_low

harga_medium

harga_high

harga_very_high

Mapping ke harga akhir:

LOW = harga_rule _ 0.9
MEDIUM = harga_rule _ 1.0
HIGH = harga_rule _ 1.2
VERY_HIGH = harga_rule _ 1.4

6. Halaman Hasil Estimasi

Tampilkan:

harga dasar

penyesuaian rule-based

hasil fuzzy

harga final

breakdown per variabel

7. Riwayat Estimasi

daftar estimasi per UMKM

detail tiap estimasi

filter berdasarkan tanggal

8. Profil UMKM

nama UMKM

alamat

kontak

ganti password

🗄️ Struktur Database (MySQL)

users

id

umkm_name

name

email

password

created_at

updated_at

estimations

id

user_id

jenis_kain

ukuran_kain

kerumitan

jumlah_warna

jenis_pewarna

lama_pengerjaan

reputasi_pengrajin

kondisi_pasar

harga_rule

kategori_fuzzy

harga_final

created_at

🧠 Logika Backend
Folder Struktur:
app/Services/ExpertSystemService.php  
app/Services/FuzzyLogicService.php  
app/Http/Controllers/EstimationController.php

Alur:

User isi form

Controller panggil ExpertSystemService→generateRulePrice()

Hasilnya masuk ke FuzzyLogicService→calculate()

Kembalikan harga final

Simpan ke database

Tampilkan di UI

📌 Generate Code Requirements

AI diminta untuk:

generate full Laravel 11 project structure

controller, model, migration

service class untuk fuzzy dan rule-based

blade template dengan Tailwind

authentikasi Laravel Breeze

middleware user-based data isolation

UI tema ilustrasi handmade batik pesisir

CRUD untuk estimations

halaman dashboard

halaman hasil estimasi

buatkan juga readme untuk step penggunaan aplikasi lengkap dengan akun yang sudah ada dengan data dumy lengkap yang dapat digunakan langsung
