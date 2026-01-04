# Sistem Pakar Diagnosa Penyakit/Hama Tanaman Padi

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