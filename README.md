# Haris Railways

Aplikasi informasi jadwal kereta api dan panel admin untuk mengelola data perjalanan. Dibangun menggunakan Laravel.

## Fitur

- Melihat jadwal kereta, stasiun asal dan tujuan, serta waktu keberangkatan dan kedatangan.
- Mencari jadwal dan melihat detail perjalanan.
- Mengelola data jadwal melalui panel admin.
- Mengunduh laporan jadwal dalam format PDF.

## Menjalankan di lokal

1. Pasang dependency: `composer install` dan `npm install`.
2. Salin `.env.example` menjadi `.env`, lalu atur koneksi database.
3. Jalankan `php artisan key:generate`.
4. Buat tabel database dengan `php artisan migrate --seed`.
5. Build aset dengan `npm run build`, lalu jalankan `php artisan serve`.

## Deployment

Aplikasi ini dideploy dari repository GitHub ke Wasmer dengan database MySQL terkelola. Perintah startup menjalankan migrasi production menggunakan `php artisan migrate --force` sebelum server web dimulai.
