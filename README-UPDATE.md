# Lost & Found Kampus — Level 2 (update)

Paket overlay: ekstrak langsung di root proyek Laravel yang sudah ada, folder yang berisi artisan, composer.json dan package.json. Pilih replace. Tidak perlu mengulang install Breeze atau membuat project baru. Jangan timpa .env, vendor, node_modules, storage, atau .git. Paket tidak membawa data pengguna.

## Instalasi Laragon (lokal)

1. Backup database sebelum migration, khususnya jika ada laporan yang sudah tersimpan.
2. Jalankan Laragon Start All; dari terminal Laragon di root proyek jalankan:

```bat
mysql -u root -e "CREATE DATABASE IF NOT EXISTS barang_hilang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Jika database lama sudah ada dengan nama berbeda, gunakan nama lama yang ada pada .env. Jangan membuat database lain untuk data yang ingin dipertahankan. Jika root memiliki password tambahkan `-p`.

3. Jika .env belum ada, salin .env.example menjadi .env. Set APP_ENV=local; DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=barang_hilang (atau database lama), DB_USERNAME=root, DB_PASSWORD sesuai server. Buat key hanya jika APP_KEY kosong (`php artisan key:generate`).

```bat
composer install
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
npm install
npm run build
php artisan serve
```

Jika storage:link sudah ada dan mengarah benar, tidak perlu dibuat ulang. Jika Windows menolak symlink, aktifkan Developer Mode atau jalankan terminal sebagai Administrator. Aktifkan extension GD bila belum aktif. Atur upload_max_filesize >= 2M dan post_max_size > 10M untuk upload 5 foto. Jangan jalankan migrate:fresh pada database berisi data.

4. Buka http://127.0.0.1:8000. Akun demo tersedia hanya pada APP_ENV=local/testing: petugas@kampus.test dan pelapor@kampus.test, password keduanya `password`. Akun yang sudah ada tidak ditimpa oleh seeder. Untuk produksi buat akun sendiri dan ubah role sesuai otorisasi; jangan pakai password demo.

## Isi dan keputusan teknis

- Acuan: https://jisatsu092.github.io/Dokumentasi-Kehilangan-Barang/ Level 1 dan checklist Level 2. Fitur opsional bab 10 tidak ditambahkan.
- Perubahan: kategori DB 10 item, migrasi kategori lama, migrasi foto tunggal ke galeri, maksimal 5 foto, detail publik, hapus laporan beserta foto, role pelapor/petugas, middleware 403, klaim dan review, persetujuan atomik, penolakan dengan alasan, verifikasi laporan sesuai alur awal Level 2.
- Laporan Level 1 yang sudah ada dipertahankan sebagai publik, laporan baru menunggu verifikasi. Pemilik dapat melihat laporan sendiri ketika belum diverifikasi.
- Bukti klaim disimpan pada disk privat dan hanya petugas bisa mengunduh; dokumentasi mencontohkan disk publik, diubah agar bukti kepemilikan tidak tersedia pada URL publik. Foto barang mengikuti disk publik sesuai panduan. Kontak yang diisikan dalam laporan publik akan terlihat di detail; gunakan kontak yang memang diperbolehkan untuk dipublikasikan.
- Dashboard Breeze mengarahkan ke direktori laporan. Sidebar responsif, dark navy dan amber, layout auth terpisah, tidak menambah framework UI baru.
- Alias middleware ada di AppServiceProvider agar bootstrap/app.php lokal tidak ditimpa. File migration Level 1 asli dipertahankan. Seeder tidak mereset database. Konfigurasi kategori masih dipakai sebagai sumber data awal dan pemetaan migration, runtime memakai categories.
- Tidak ada perubahan repo remote atau .env. Tambahkan `/storage/app/public/*`, `!/storage/app/public/.gitkeep` dan `/public/storage` ke .gitignore lokal jika belum ada. Jangan commit foto upload atau bukti privat.

## Uji lokal

Jalankan `php artisan route:list`, `php artisan test --filter=LostFoundFlowTest` hanya pada database testing yang terisolasi (test memakai RefreshDatabase), dan tes manual: login kedua role, buat 2 foto, pastikan guest tidak melihat laporan belum diverifikasi, petugas verifikasi, pelapor lain klaim, petugas approve/reject, cek penghapusan foto, coba sidebar pada lebar HP.

Status sandbox: lint PHP dan validasi ZIP dapat dijalankan. Runtime Laravel, Blade, Vite, migration MySQL, feature test, dan browser tidak diuji karena arsip awal tidak membawa skeleton lengkap/manifest dependency/vendor dan lingkungan tidak memiliki Composer/PDO MySQL/SQLite. Hasil bukan klaim aplikasi sudah lulus E2E.
