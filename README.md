# Hans Donuts

Website UMKM Hans Donuts ("sweet & spicy donuts") untuk menampilkan menu donat dan menerima pesanan lewat WhatsApp. Dibuat dengan Laravel sebagai Tugas Pengganti UTS.

## Deskripsi

Hans Donuts adalah usaha donat kecil yang selama ini menampilkan menu lewat flyer dan menerima pesanan secara manual. Aplikasi ini menjadi media informasi sekaligus alat pemesanan: pengunjung bisa melihat menu, memasukkannya ke keranjang, lalu diarahkan ke WhatsApp owner dengan pesan pesanan yang sudah terisi. Owner mengelola menu dan stok sendiri lewat halaman admin.

## Fitur Utama

**Pengunjung (tanpa login)**
- Melihat menu donat per kategori beserta harga dan stok
- Keranjang belanja (tambah, ubah jumlah, hapus)
- Checkout dengan validasi, lalu diarahkan ke WhatsApp owner

**Owner (wajib login)**
- Login / authentication
- CRUD Kategori
- CRUD Menu (tambah menu baru, edit, hapus, upload foto, ubah stok)
- Melihat pesanan masuk, mengubah status, dan menghapus pesanan
- Dashboard ringkasan dan peringatan stok menipis

## Teknologi

- Laravel 13 (PHP 8.3)
- Database SQLite
- Blade Template
- Bootstrap 5
- Laravel UI (authentication)
- Eloquent ORM

## Struktur Database

| Tabel | Keterangan |
|---|---|
| `users` | Akun owner |
| `categories` | Kategori menu |
| `menus` | Daftar menu (relasi ke `categories`) |
| `orders` | Pesanan pelanggan |
| `order_items` | Item dalam pesanan (relasi ke `orders` dan `menus`) |

## Cara Menjalankan

Prasyarat: PHP 8.3 atau lebih baru, Composer, Node.js dan npm, serta Git.

```bash
git clone https://github.com/zacky755/hansdonut.git
cd hansdonut
composer install
copy .env.example .env
php artisan key:generate
```

Buka file `.env`, lalu isi nomor WhatsApp owner (format 62, tanpa 0 di depan):

```
OWNER_WHATSAPP=6281234567890
```

Lanjutkan:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Jika Laravel menanyakan pembuatan file database SQLite saat `migrate`, jawab `yes`.

Buka `http://127.0.0.1:8000`. Halaman login owner ada di `/login`.

### Akun Owner (dari seeder)

- Email: `owner@hansdonut.test`
- Password: `password123`

Ganti password ini jika aplikasi dipakai sungguhan.

## Anggota Kelompok

| Nama | NIM | Kelas |
|---|---|---|
| [Nama anggota 1] | [NIM] | [Kelas] |
| [Nama anggota 2] | [NIM] | [Kelas] |
