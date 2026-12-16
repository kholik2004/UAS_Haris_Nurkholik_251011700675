# UAS Rekayasa Web - NIM akhir 5

Aplikasi Laravel untuk mengelola Jadwal Kereta Api. Fitur: halaman jadwal publik dengan pencarian, login admin, CRUD jadwal dan gambar, validasi input, serta laporan yang dapat dicetak atau disimpan sebagai PDF melalui dialog cetak browser.

## Menjalankan di Laragon

1. Pastikan PHP 8.3+ dan Composer tersedia.
2. Dari folder project, jalankan `composer install` bila dependency belum tersedia.
3. Database SQLite sudah disiapkan pada `database/database.sqlite`; `.env.example` mengatur koneksi SQLite lokal.
4. Jalankan `php artisan migrate --seed` untuk membuat tabel dan akun admin.
5. Gambar yang diunggah tersimpan langsung di `public/uploads`, jadi tidak memerlukan symbolic link.
6. Jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000`.

Login demo: username `admin`, password `password`. Ganti kredensial setelah demo bila aplikasi dipakai di luar komputer lokal.

Seeder mengisi sepuluh data contoh dengan foto kereta Indonesia. Foto dari Wikimedia Commons: Fajar Utama (Njc012, CC0), Taksaka (Hamzz P, CC0), Lodaya (Njc012, CC0), dan Gajayana (Rizal Febri Ardiansyah; gunakan dengan atribusi). Jam pada data contoh bukan jadwal operasional resmi dan dapat diubah dari panel admin.

Halaman admin: `/admin/jadwal`. Tombol **Download PDF** mengunduh laporan jadwal secara langsung.

