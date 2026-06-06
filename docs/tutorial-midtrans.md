# Tutorial Midtrans untuk Project Payment Gateway

Dokumen ini menjelaskan cara menjalankan integrasi Midtrans pada project Laravel ini.

Semua langkah di dokumen ini menggunakan mode Sandbox.

## 1. Siapkan Akun Midtrans

1. Buat akun di Midtrans.
2. Masuk ke dashboard Midtrans.
3. Ambil kredensial Sandbox:
   - `Server Key`
   - `Client Key`

Gunakan mode Sandbox dulu agar aman untuk testing.

## 2. Isi File `.env`

Tambahkan atau sesuaikan konfigurasi berikut:

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

Kalau nilai Midtrans belum diisi, aplikasi akan memakai fallback simulasi pembayaran.

## 3. Jalankan Migration dan Seeder

Pastikan database sudah siap, lalu jalankan:

```bash
php artisan migrate
php artisan db:seed
```

Seeder akan membuat contoh vendor dan menu supaya alur order bisa langsung diuji.

## 4. Jalankan Aplikasi

```bash
php artisan serve
```

Buka halaman utama aplikasi, lalu pilih vendor dan menu untuk membuat pesanan.

## 5. Alur Customer

1. Customer membuka halaman order.
2. Customer memilih vendor.
3. Customer memilih menu yang tersedia.
4. Customer mengisi jumlah pesanan.
5. Sistem membuat guest user otomatis.
6. Customer masuk ke halaman pembayaran.
7. Customer memilih metode `VA` atau `QRIS`.

Jika Midtrans aktif, aplikasi akan membuat Snap token dan membuka checkout Midtrans.

## 6. Alur Midtrans di Project Ini

Project ini memakai Midtrans Snap.

### Komponen utama

- [app/Services/MidtransPaymentService.php](../app/Services/MidtransPaymentService.php)
- [app/Http/Controllers/OrderController.php](../app/Http/Controllers/OrderController.php)
- [app/Http/Controllers/MidtransNotificationController.php](../app/Http/Controllers/MidtransNotificationController.php)
- [routes/api.php](../routes/api.php)

### Yang dilakukan service Midtrans

- Mengecek apakah kredensial Midtrans sudah diisi.
- Mengonfigurasi `server key` dan `client key`.
- Membuat Snap token untuk order.
- Menerima notifikasi pembayaran dari Midtrans.
- Mengubah status order menjadi `paid` jika transaksi sukses.

## 7. URL Callback Midtrans

Daftarkan endpoint berikut di dashboard Midtrans sebagai notification URL:

```text
https://domain-anda.com/api/midtrans/notification
```

Kalau masih di localhost, gunakan tunnel seperti ngrok agar Midtrans bisa mengakses endpoint ini.

## 8. Alur Uji Coba Sandbox

1. Buka halaman order.
2. Buat pesanan baru.
3. Pilih metode bayar `VA` atau `QRIS`.
4. Snap Midtrans akan terbuka.
5. Selesaikan pembayaran di halaman sandbox Midtrans.
6. Midtrans mengirim notifikasi ke endpoint callback.
7. Status order berubah menjadi `paid`.

## 9. Cara Mengecek Status Order

Masuk ke halaman detail order atau dashboard vendor.

Jika pembayaran berhasil, status akan tampil sebagai:

- `paid`

Jika transaksi gagal atau kadaluarsa, sistem dapat menandai status sebagai:

- `failed`

## 10. Catatan Penting

- Gunakan Sandbox sampai integrasi benar-benar stabil.
- Pastikan webhook Midtrans bisa menjangkau aplikasi.
- Untuk produksi, sebaiknya tambahkan verifikasi signature Midtrans agar webhook lebih aman.

## 11. Ringkasan Singkat

Kalau ingin mencoba Midtrans di project ini, alurnya adalah:

1. Isi `.env` Midtrans.
2. Jalankan migration dan seed.
3. Buat order customer.
4. Pilih metode bayar.
5. Midtrans memproses transaksi.
6. Callback mengubah status order menjadi lunas.
