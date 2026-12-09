# StepUp Shoes - XAMPP

## Menjalankan website

1. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
2. Salin folder proyek `stepup` ke `C:\xampp\htdocs\stepup`.
3. Buka `http://localhost/stepup/setup.php`. Halaman setup membuat database `stepup_store`, tabel, dan katalog contoh enam brand: Nike, Adidas, Puma, New Balance, Asics, dan Salomon. Foto produk tersimpan lokal di `assets/shoes`, jadi tidak membutuhkan CDN. Jika database lama berisi katalog demo, jalankan setup kembali untuk memperbaruinya tanpa menghapus ID sepatu yang sudah terhubung ke keranjang atau pesanan.
4. Buka `http://localhost/stepup/` untuk menggunakan website.
5. Untuk panel admin, buka `http://localhost/stepup/admin/setup.php` untuk membuat akun admin pertama. Gunakan email dan password tersebut di `http://localhost/stepup/admin/login.php`.
6. Pilihan pendaftaran Pembeli/Admin tersedia pada `http://localhost/stepup/register.php`. Pendaftaran admin memerlukan kode undangan `$adminInviteCode` dari `config.php`; pendaftaran pembeli tidak memerlukan kode. Login admin tersedia di `http://localhost/stepup/admin/login.php`.

Halaman setup admin hanya dapat digunakan sebelum admin pertama dibuat. Password admin minimal 12 karakter dan disimpan sebagai hash. Akun admin dan pembeli tersimpan pada tabel terpisah.

## Koneksi database

Konfigurasi bawaan XAMPP ada di `config.php`:

- Host: `127.0.0.1`
- Database: `stepup_store`
- Username: `root`
- Password: kosong

Jika password MySQL lokal berbeda, sesuaikan `$dbPass` di `config.php` dan password pada koneksi di `setup.php`.

PHP XAMPP harus mengaktifkan ekstensi `mysqli`, `PDO`, dan `pdo_mysql`.

