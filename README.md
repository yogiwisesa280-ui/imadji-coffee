# Sistem Informasi Pemesanan Makanan dan Minuman pada Imadji Coffee Berbasis Web

## Deskripsi
Aplikasi berbasis web untuk mengelola pemesanan makanan dan minuman pada Imadji Coffee.

## Teknologi
- PHP 8.2.12
- CodeIgniter 3.1.13
- MySQL/MariaDB
- AdminLTE 4.10.3
- Midtrans Sandbox

## Fitur
- Login dan hak akses pengguna (Admin, Kasir, Owner).
- Pengelolaan menu dan kategori.
- Keranjang dan checkout.
- Pembayaran melalui Midtrans.
- Pengelolaan pesanan dan transaksi.
- Laporan penjualan.

## Instalasi
1. Install XAMPP.
2. Clone repository:
   `git clone https://github.com/yogiwisesa280-ui/imadji-coffee.git`
3. Buat database bernama `imadji_coffee`.
4. Import `Database/imadji_coffee.sql` melalui phpMyAdmin.
5. Sesuaikan konfigurasi database di `application/config/database.php`.
6. Sesuaikan konfigurasi URL di `application/config/config.php`.
7. Atur kunci Midtrans Sandbox pada konfigurasi Midtrans.
8. Jalankan Apache dan MySQL.
9. Buka `http://localhost/imadji-coffee/`.

## Repository GitHub
https://github.com/yogiwisesa280-ui/imadji-coffee