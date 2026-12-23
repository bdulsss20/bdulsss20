# Men Area — Website Toko Pakaian Pria

Tugas kuliah: website toko online sederhana untuk distro **Men Area** (Pangkalan Kerinci, Pelalawan, Riau) berbasis **PHP + MySQL**.

## Fitur

**Toko (pengunjung/pelanggan)**
- Beranda (hero, produk terbaru, tentang toko, lokasi + peta, FAQ)
- Katalog produk dengan pencarian, filter kategori/harga/stok, urutan, dan paginasi
- Detail produk: galeri foto, panduan ukuran, diskon, pilih ukuran + jumlah
- Keranjang belanja (ubah jumlah, hapus item)
- Checkout dengan data penerima dan metode pembayaran (Transfer bank / COD)
- Halaman pembayaran (instruksi transfer + tombol kirim bukti via WhatsApp)
- Riwayat pesanan + progress status, profil pengguna, daftar/masuk/keluar

**Admin**
- Dashboard ringkasan (produk, pesanan, pelanggan, omzet)
- Kelola produk (tambah/edit/hapus, multi-foto, panduan ukuran, stok per ukuran)
- Kelola kategori
- Kelola pesanan (ubah status, pembatalan otomatis mengembalikan stok)
- Data pelanggan
- Laporan penjualan per periode (filter status, export Excel, cetak/PDF)

## Teknologi

- PHP 8+ (mysqli), tanpa framework
- MySQL / MariaDB
- Bootstrap 5 + Bootstrap Icons (lokal, di `men-area/assets`)

## Struktur folder

```
.
├── men-area/              # aplikasi web (document root)
│   ├── admin/             # halaman admin
│   ├── assets/            # css, js, ikon, gambar
│   ├── includes/          # header, footer, komponen, logika pembayaran
│   ├── uploads/           # foto produk (harus writable saat hosting)
│   ├── config.php         # konfigurasi database & info toko
│   ├── database.sql       # skema database + data awal
│   └── *.php              # halaman toko
├── docker/                # init database otomatis untuk container
├── Dockerfile             # untuk deploy ke Railway / hosting container
└── README.md
```

## Menjalankan di lokal (Laragon / XAMPP)

1. Salin folder `men-area` ke `C:\laragon\www\men-area` (atau `C:\xampp\htdocs\men-area`).
2. Jalankan Apache dan MySQL.
3. Import database: buka phpMyAdmin → Import → pilih `men-area/database.sql`
   (atau lewat terminal: `mysql -u root < men-area/database.sql`).
   File ini membuat database `men_area`, 7 tabel, kategori, 9 produk contoh, dan akun demo.
4. Buka `http://localhost/men-area`.

### Akun demo

| Peran     | Email                 | Password      |
|-----------|-----------------------|---------------|
| Admin     | admin@menarea.id      | admin123      |
| Pelanggan | pelanggan@menarea.id  | pelanggan123  |

> Ganti password akun demo sebelum dipakai sungguhan.

## Konfigurasi

`men-area/config.php` membaca **environment variable** jika ada; jika tidak ada memakai nilai bawaan untuk lokal:

| Environment variable | Bawaan lokal | Keterangan                |
|----------------------|--------------|---------------------------|
| `DB_HOST`            | `localhost`  | host database             |
| `DB_PORT`            | `3306`       | port database             |
| `DB_USER`            | `root`       | user database             |
| `DB_PASS`            | (kosong)     | password database         |
| `DB_NAME`            | `men_area`   | nama database             |

Nama yang sama juga dikenali dalam bentuk `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE`.

Di file yang sama bisa diubah: nomor WhatsApp, Instagram, Facebook, alamat, jam buka, serta rekening bank (`BANK_NAMA`, `BANK_REKENING`, `BANK_PEMILIK` — saat ini masih placeholder `0000-0000-0000`).

## Hosting / Deploy

Aplikasi ini butuh **PHP + MySQL**, jadi **tidak bisa dijalankan di Vercel** (Vercel hanya untuk situs statis/Node, bukan PHP). Domain `bdulsss20.vercel.app` akan selalu 404 selama project-nya PHP.

Pilihan hosting yang cocok:

### 1. Railway / hosting container (paling mudah, pakai Dockerfile di repo ini)

- Buat project di Railway dari repo GitHub ini, tambahkan service **MySQL**.
- Di service web, set environment variable: `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME` mengarah ke service MySQL (atau gunakan variabel `MYSQL*` yang disediakan Railway).
- Container otomatis meng-import `database.sql` saat pertama kali jalan, jadi tidak perlu import manual.
- Folder `uploads` harus writable (sudah diatur di Dockerfile).

### 2. Shared hosting PHP (InfinityFree, 000webhost, cPanel kampus, dll.)

- Upload isi folder `men-area/` ke `public_html` / `htdocs`.
- Buat database MySQL di panel hosting, import `database.sql` lewat phpMyAdmin.
- Isi kredensial database lewat environment variable, atau langsung ubah nilai bawaan di `config.php`.
- Pastikan folder `uploads/` bisa ditulis (permission 755/775).

## Catatan

- `database.sql` bersifat **reset**: jika di-import ulang, tabel aplikasi dibuat ulang dan data lama di database `men_area` hilang.
- Timezone aplikasi sudah diset `Asia/Jakarta` (WIB).
