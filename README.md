# Sistem Pakar Diagnosa Penyakit/Hama Tanaman Padi

## Apa itu Sistem Pakar?

Sistem Pakar adalah sistem komputer yang dirancang untuk meniru kemampuan pemecahan masalah dari seorang pakar manusia. Sistem ini menggunakan pengetahuan yang telah dikodifikasi dari para ahli dalam bidang tertentu untuk memecahkan masalah yang biasanya memerlukan keahlian manusia.

## Metode Forward Chaining

Forward Chaining adalah salah satu metode inferensi dalam sistem pakar. Metode ini bekerja dengan memulai dari sekumpulan fakta yang diketahui, kemudian menurunkan fakta baru berdasarkan aturan yang premisnya cocok dengan fakta yang diketahui. Proses ini berlanjut sampai mencapai goal atau tidak ada aturan lagi yang premisnya cocok dengan fakta yang diketahui atau diturunkan.

Dalam konteks diagnosa penyakit tanaman padi, sistem akan memulai dari gejala-gejala yang diamati (fakta), kemudian mencocokkannya dengan aturan-aturan yang ada untuk mencapai kesimpulan tentang penyakit yang mungkin menyerang tanaman.

## Fitur

- Diagnosa penyakit tanaman Padiberdasarkan gejala yang dipilih
- Database penyakit dan gejala yang dapat diperbarui
- Hasil diagnosa dengan penjelasan dan saran penanganan
- Interface yang user-friendly

## Teknologi yang Digunakan

- Laravel 11.x
- PHP 8.2+
- MySQL
- Bootstrap 5

## Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- Composer
- MySQL
- Node.js dan NPM

## Instalasi

1. Instal dependensi PHP dengan Composer:
   ```
   composer install
   ```

2. Salin file `.env.example` menjadi `.env`:
   ```
   cp .env.example .env
   ```

3. Generate key aplikasi:
   ```
   php artisan key:generate
   ```

4. Konfigurasikan database MySQL Anda di file `.env`.

5. Jalankan migrasi database:
   ```
   php artisan migrate
   ```

6. (Opsional) Jalankan seeder jika tersedia:
   ```
   php artisan db:seed
   ```

7. Instal dependensi frontend:
   ```
   npm install
   ```

8. Compile assets:
    ```
    npm run build
    ```