# KAS KELAS — PHP Native + MySQL

## Fitur pada starter project
- Login role bendahara dan siswa
- Dashboard terpisah
- Data siswa dan nomor absen
- Pengumuman penarikan yang membuat tagihan per siswa
- Pembayaran tunai dan QRIS statis
- Upload bukti QRIS
- Persetujuan/penolakan bendahara
- Rekap kelas dan riwayat pribadi
- Export CSV yang dapat dibuka dengan Excel
- Import siswa dari Excel .xlsx menggunakan PhpSpreadsheet
- Notifikasi tagihan melalui Gmail SMTP menggunakan PHPMailer
- Pengaturan gambar QRIS
- Proteksi role, CSRF token, prepared statements, password hashing
- UI responsif dengan animasi ringan

## Instalasi XAMPP
1. Ekstrak folder `kas-kelas` ke `C:\xampp\htdocs\kas-kelas`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab Import dan impor `database/kas_kelas.sql`.
5. Pastikan pengaturan koneksi di `config/config.php` sesuai XAMPP.
6. Buat folder `storage/proofs` dan `storage/qris` (sudah disertakan).
7. Di CMD, masuk ke folder proyek dan jalankan: `composer require phpoffice/phpspreadsheet phpmailer/phpmailer`.
8. Salin `config/mail.example.php` menjadi `config/mail.php`.
9. Isi Gmail pengirim dan Google App Password pada `config/mail.php`, lalu ubah `enabled` menjadi `true`.
10. Aktifkan ekstensi PHP `fileinfo`, `mbstring`, `openssl`, `zip`, `gd`, dan `xml` di `php.ini` bila belum aktif.
11. Buka `http://localhost/kas-kelas`.

## Akun demo
- Username: `admin`
- Password: `password`

Akun demo memakai password sederhana `password`; segera ganti sebelum penggunaan nyata. Buat akun bendahara baru dengan password hash yang aman jika akan dipakai sungguhan. Jangan gunakan akun demo di hosting publik.

## Catatan yang perlu diselesaikan sebelum produksi
Ini adalah starter project pembelajaran, bukan sistem keuangan siap produksi. Lakukan pengujian dan hardening sebelum dipakai satu kelas:
- Tambahkan fitur ganti password dan manajemen akun bendahara.
- Tambahkan pagination, pencarian, edit/nonaktifkan siswa, dan validasi nomor absen.
- Tambahkan transaksi database/locking yang lebih ketat untuk mencegah pengajuan ganda pada tagihan.
- Notifikasi tagihan dikirim melalui Gmail SMTP + PHPMailer. Gmail memerlukan Verifikasi 2 Langkah dan App Password.
- Buat `config/mail.php` dari `config/mail.example.php`, isi kredensial sendiri, lalu aktifkan `enabled`. Jangan membagikan file rahasia.
- Email dikirim saat bendahara menerbitkan tagihan. Email konfirmasi setelah pembayaran disetujui belum diaktifkan.
- Import Excel membutuhkan Composer dan PhpSpreadsheet. Kolom wajib: Absen, Nama, Email, Username, Password, Kelas. Data duplikat ditolak database.
- QRIS statis hanya menampilkan gambar QRIS dan menerima unggahan bukti. Bendahara wajib memverifikasi pembayaran di aplikasi/portal merchant. Screenshot bukan konfirmasi otomatis.
- Export menggunakan CSV UTF-8 yang bisa dibuka di Excel; import .xlsx tersedia setelah Composer dan PhpSpreadsheet dipasang.
- File bukti disimpan di folder privat dengan .htaccess. Hosting non-Apache perlu aturan proteksi setara.
- Pastikan backup database, HTTPS, batas ukuran upload, dan izin folder benar.
- Untuk hosting gratis, cek dukungan PHP/MySQL, upload file, HTTPS, dan scheduled tasks. Pengiriman Gmail membutuhkan konfigurasi SMTP dan koneksi internet.

## Penting
- Siswa hanya dapat melihat tagihan dan transaksi miliknya pada halaman siswa.
- Rekap kelas menampilkan agregat, bukan detail pembayaran individu.
- Bendahara dapat melihat detail semua siswa.


## Konfigurasi Gmail
1. Gunakan Gmail khusus untuk notifikasi kelas.
2. Aktifkan Verifikasi 2 Langkah pada akun Google.
3. Buat App Password dari pengaturan keamanan Google (jika tersedia).
4. Salin `config/mail.example.php` menjadi `config/mail.php`.
5. Isi alamat Gmail dan App Password, lalu ubah `enabled` menjadi `true`.
6. Uji dengan satu alamat email terlebih dahulu. Periksa folder Spam jika email tidak terlihat.
Panduan: https://support.google.com/accounts/answer/185833

## Import Excel
Di menu bendahara pilih Import Excel. Baris pertama adalah header. Urutan kolom:
Absen | Nama | Email | Username | Password | Kelas
Password akan di-hash sebelum disimpan. Gunakan password awal sementara dan beritahu siswa untuk menggantinya.
