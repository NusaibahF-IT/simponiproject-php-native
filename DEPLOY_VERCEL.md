# Panduan Re-Deploy SIMPONI-BPS ke Vercel

## Ringkasan Perubahan
1. **Login as Guest (Demo Mode)** di `index.php` dan `auth/guest_login.php`:
   - Pengunjung dapat klik **Login as Guest (Demo Mode)** tanpa email/password.
   - Menggunakan data dummy BPS Kepulauan Seribu dari `config/demo_store.php` sehingga langsung berjalan di Vercel **tanpa perlu database MySQL eksternal**.
   - **Menu `Users`** disembunyikan di `dashboard/sidebar.php` dan diblokir di `users.php`, `tambah_user.php`, `edit_user.php`, dan `hapus_user.php`.
   - Seluruh aksi ubah/hapus/upload bersifat *read-only* pada mode Guest.
2. **Stateless Session (`config/session.php`)**:
   - Menggunakan cookie `simponi_auth` bertanda tangan HMAC-SHA256 (`HttpOnly`) agar status login tetap bertahan di container Vercel yang bersifat stateless.
3. **Case-Sensitive Fix & Env Vars (`config/koneksi.php`)**:
   - Nama file diperbaiki dari `Koneksi.php` menjadi `koneksi.php` agar berjalan di Linux/Docker Vercel.
   - Kredensial hardcoded InfinityFree dihapus dan diganti Environment Variables (`DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`).
4. **Konfigurasi Vercel (`Dockerfile.vercel`)**:
   - Menggunakan container image `php:8.3-apache` dengan ekstensi `mysqli`, `pdo_mysql`, `gd`, `zip`, dan `composer install` untuk `Dompdf` serta `PhpSpreadsheet`.

## Langkah Deploy ke Vercel
1. **Bersihkan folder `uploads/` sebelum push ke GitHub** (ada file CV & dokumen pribadi yang sebaiknya tidak dipublikasikan ke repo publik).
2. Push perubahan ke repository GitHub: `https://github.com/NusaibahF-IT/simponiproject-php-native`.
3. Di dashboard **Vercel** → **Add New Project** → pilih repo GitHub tersebut → klik **Deploy**.
   - Vercel otomatis mendeteksi `Dockerfile.vercel` dan men-deploy aplikasi PHP.
   - Tombol **Login as Guest (Demo Mode)** langsung bisa dipakai oleh siapa saja!
4. *(Opsional)* Jika ingin mengaktifkan login Admin/PPK/Ketua Tim dengan database MySQL cloud (mis. Aiven / TiDB Serverless / Railway), tambahkan **Environment Variables** di Project Settings Vercel:
   - `DB_HOST`
   - `DB_PORT` (umumnya `3306` atau port provider)
   - `DB_USER`
   - `DB_PASS`
   - `DB_NAME`
   - `APP_SECRET` (string acak panjang untuk signature cookie)
