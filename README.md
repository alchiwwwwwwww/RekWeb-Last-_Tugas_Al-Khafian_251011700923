# Halo Cam — Website Company Profile & Katalog Kamera

Project Laravel untuk toko kamera. Website memiliki katalog kamera dan detail spesifikasi, artikel fotografi, galeri, serta admin untuk mengelola semua konten.

## Isi fitur

- Login/logout admin memakai autentikasi dan session Laravel; password di-hash oleh model `User`. Tidak memakai Breeze, Jetstream, Fortify, atau Laravel UI.
- Admin: ringkasan jumlah kamera, artikel, dan foto galeri.
- CRUD kamera dengan merek, kategori, harga, stok, resolusi, sensor, lensa, kemampuan video, konektivitas, deskripsi, foto, dan pilihan unggulan.
- CRUD artikel/berita, termasuk draf dan tanggal publikasi.
- CRUD foto galeri.
- CRUD satu profil toko (nama, slogan, deskripsi, alamat, kontak, media sosial, logo).
- Validasi semua form dan upload gambar JPG/JPEG/PNG/WebP, maksimum 4 MB (logo 2 MB).
- Laporan katalog kamera PDF memakai DomPDF.
- Data awal enam kamera dan tiga artikel untuk demo.

Harga dan stok pada data awal adalah contoh untuk demonstrasi, bukan penawaran harga toko. Perbarui lewat dashboard sebelum memublikasikan katalog. Detail kamera awal merujuk pada spesifikasi model; cek kembali varian kit/lensa yang benar saat mengisi katalog Anda.

## Cara memasang di Laragon

1. Ekstrak folder project ke `C:\laragon\www\Halo-Cam` (atau salin seluruh isinya ke folder project yang sudah ada). Jangan menimpa project lama sebelum membuat salinan cadangan.
2. Jalankan Laragon, lalu buka Terminal pada folder project.
3. Pasang dependency PHP: `composer install`.
4. Buat file konfigurasi lokal: `copy .env.example .env`, lalu buat kunci aplikasi: `php artisan key:generate`.
5. Siapkan database MySQL bernama `halocam` melalui HeidiSQL/phpMyAdmin. Di `.env`, sesuaikan:

   ```env
   APP_NAME="Halo Cam"
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=halocam
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Jika Laragon Anda menggunakan kata sandi MySQL, isi `DB_PASSWORD` sesuai konfigurasi tersebut.
6. Pasang library PDF yang dipakai kode: `composer require barryvdh/laravel-dompdf`.
7. Buat tabel dan data demo: `php artisan migrate --seed`.
8. Aktifkan akses file upload: `php artisan storage:link`.
9. Jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`. Jika memakai Laragon Auto Virtual Hosts, buka alamat virtual host yang dibuat untuk nama folder project.

## Login demo

- URL: `/admin/login`
- Email awal: `admin@halocam.local`
- Kata sandi awal: `HaloCam123!`

Ganti kata sandi demo pada `database/seeders/AdminUserSeeder.php` sebelum menjalankan seeder jika ingin memakai kredensial sendiri. Akun seeder hanya dibuat bila email tersebut belum ada.

## Halaman utama

- `/` beranda Halo Cam
- `/kamera` katalog kamera
- `/kamera/{id}` detail kamera dan spesifikasi
- `/artikel` artikel yang sudah diterbitkan
- `/galeri` foto galeri
- `/admin/login` halaman masuk admin

## Menghasilkan file database `.sql` untuk pengumpulan

Setelah database terisi, buka HeidiSQL, pilih database `halocam`, pilih ekspor database sebagai SQL, centang struktur dan data, lalu simpan sebagai `halocam.sql`. Sertakan file tersebut bersama source code.

## Panduan rekaman demo

Rekam alur berikut: login → dashboard → tambah kamera dan unggah foto → ubah kamera → hapus data uji → kelola artikel/profil/galeri → unduh laporan PDF → logout. Pastikan data utama yang ingin dipamerkan tidak ikut terhapus.

Sebelum dikumpulkan, unggah source ke GitHub dan atur video Google Drive agar dosen yang memiliki tautan dapat melihatnya. Isi lembar identitas dengan nama, NIM, kelas, judul project, tautan repository, dan tautan video. Deployment Wasmer bersifat bonus sesuai soal.
