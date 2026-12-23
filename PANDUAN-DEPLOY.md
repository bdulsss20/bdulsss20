# Panduan Deploy — Men Area (PHP + MySQL)

Panduan ini untuk siapa pun yang akan menghosting aplikasi ini (dosen/asisten, teman kelompok, atau kamu sendiri).

**Repo GitHub:** https://github.com/bdulsss20/bdulsss20
**Aplikasi ada di folder:** `men-area/` (folder ini yang jadi document root / isi `public_html`)

> **Penting:** aplikasi ini **PHP + MySQL**, jadi **tidak bisa** jalan di Vercel / Netlify / GitHub Pages (hosting statis). Itulah sebabnya `bdulsss20.vercel.app` selalu 404. Gunakan salah satu dari 3 cara di bawah.

**Kebutuhan server:** PHP 8.0+ (ekstensi `mysqli`), MySQL/MariaDB, folder `uploads/` bisa ditulis (writable).

**Akun demo setelah import database:**

| Peran     | Email                 | Password      |
|-----------|-----------------------|---------------|
| Admin     | admin@menarea.id      | admin123      |
| Pelanggan | pelanggan@menarea.id  | pelanggan123  |

---

## Cara 1 — Shared hosting PHP gratis (InfinityFree) · Rp 0

Paling gampang kalau belum punya hosting sama sekali.

1. **Daftar** di https://infinityfree.com → *Create Account* → pilih nama subdomain gratis (mis. `menarea.rf.gd`) → tunggu akun aktif (beberapa menit).
2. Buka **Client Area → Manage** untuk masuk ke panel (VistaPanel).
3. **Buat database:** menu **MySQL Databases** → isi nama database (mis. `menarea`) dan password → *Create*.
   Catat 4 hal yang ditampilkan:
   - **Database Host** (contoh: `sql123.infinityfree.com`)
   - **Database Name** (contoh: `if0_12345678_menarea`)
   - **Username** (contoh: `if0_12345678`)
   - **Password** (yang baru saja dibuat)
4. **Upload aplikasi:** menu **Online File Manager** (atau FTP) → masuk folder `htdocs` → hapus file bawaan (seperti `index2.html`) → upload **isi folder `men-area/`** (semua file & folder di dalamnya) ke `htdocs`.
   - Paling praktis: zip isi folder `men-area`, upload zip-nya, lalu klik kanan → *Extract*.
   - Pastikan `index.php` berada langsung di dalam `htdocs/` (bukan `htdocs/men-area/index.php`).
5. **Import database:** di VistaPanel buka **phpMyAdmin** → pilih database yang dibuat di langkah 3 → tab **Import** → pilih file `database.sql` → **Go**.
   (File SQL ini hanya berisi tabel + data; database-nya sudah dibuat di langkah 3.)
6. **Hubungkan aplikasi ke database:** di File Manager buka `htdocs/config.php` → *Edit* → ubah 5 baris ini sesuai langkah 3:

   ```php
   define('DB_HOST', env_cfg('DB_HOST', env_cfg('MYSQLHOST', 'sql123.infinityfree.com')));
   define('DB_PORT', (int)env_cfg('DB_PORT', env_cfg('MYSQLPORT', '3306')));
   define('DB_USER', env_cfg('DB_USER', env_cfg('MYSQLUSER', 'if0_12345678')));
   define('DB_PASS', env_cfg('DB_PASS', env_cfg('MYSQLPASSWORD', 'password-database-kamu')));
   define('DB_NAME', env_cfg('DB_NAME', env_cfg('MYSQLDATABASE', 'if0_12345678_menarea')));
   ```

   Cukup ganti teks **nilai bawaan** (argumen terakhir) — biarkan struktur `env_cfg(...)` apa adanya.
7. **Buka** `http://menarea.rf.gd` (subdomain yang kamu pilih) → beranda Men Area tampil.
8. (Opsional) Pastikan folder `uploads/` bisa ditulis: di File Manager, klik kanan `uploads` → *Permissions* → `755`.

---

## Cara 2 — cPanel (hosting kampus / teman / berbayar)

1. Login **cPanel**.
2. **MySQL® Database Wizard**: buat nama database (mis. `menarea`), buat user + password, centang **ALL PRIVILEGES**. Catat nama lengkapnya (biasanya berawalan nama akun cPanel, mis. `kampus_menarea` dan `kampus_user`).
3. **phpMyAdmin** (dari cPanel) → pilih database tadi di kolom kiri → tab **Import** → pilih `database.sql` → **Go**.
4. **File Manager** → masuk ke document root domain/subdomain (`public_html`, atau folder subdomain bila memakai subdomain) → upload **isi folder `men-area/`** (zip lalu *Extract*). Pastikan `index.php` langsung ada di folder tersebut.
5. Edit `config.php` (File Manager → klik kanan → *Edit*): ganti nilai bawaan `DB_HOST` (`localhost`), `DB_USER`, `DB_PASS`, `DB_NAME` sesuai langkah 2. `DB_PORT` biasanya `3306`.
6. Pastikan `uploads/` writable (permission `755` atau `775`).
7. Buka domain/subdomain → aplikasi tampil.

---

## Cara 3 — Railway (hosting container, pakai Dockerfile di repo)

Cocok kalau yang menghosting punya akun Railway (berbasis kredit/plan berbayar). Database di-import otomatis saat pertama kali jalan.

1. Login https://railway.com → **New Project** → **Deploy from GitHub repo** → pilih `bdulsss20/bdulsss20`.
   Railway otomatis memakai `Dockerfile` di root repo (tidak perlu setting build/start command).
2. Di project yang sama: **+ New / Create** → **Database** → **Add MySQL**. Tunggu sampai service MySQL aktif (namanya biasanya `MySQL`).
3. Buka service web (bukan MySQL) → tab **Variables** → tambahkan variabel berikut (nilai `${{...}}` adalah referensi ke service MySQL, sesuaikan nama service jika berbeda):

   | Variable  | Nilai                       |
   |-----------|-----------------------------|
   | `DB_HOST` | `${{MySQL.MYSQLHOST}}`      |
   | `DB_PORT` | `${{MySQL.MYSQLPORT}}`      |
   | `DB_USER` | `${{MySQL.MYSQLUSER}}`      |
   | `DB_PASS` | `${{MySQL.MYSQLPASSWORD}}`  |
   | `DB_NAME` | `${{MySQL.MYSQLDATABASE}}`  |

4. Service web → tab **Settings → Networking → Generate Domain** (target port: `80`).
5. Buka domain `*.up.railway.app` yang muncul. Saat start pertama, log akan menampilkan `Database berhasil di-import dari database.sql.` — database + data demo otomatis terisi.
6. Login admin `admin@menarea.id` / `admin123` untuk mengecek.

**Catatan Railway:** filesystem container bersifat sementara; foto yang di-upload lewat admin akan hilang saat redeploy/restart (foto bawaan repo tetap aman karena ikut ter-build di image). Kalau perlu persisten, tambahkan **Volume** dan mount ke `/var/www/html/uploads`. Untuk keperluan tugas/demo, tanpa volume pun sudah cukup.

---

## Checklist setelah hosting berhasil

- [ ] Beranda tampil lengkap dengan hero, kategori, dan 9 produk beserta fotonya.
- [ ] Klik salah satu produk → galeri foto, pilihan ukuran, tombol "+ Keranjang" / "Pesan sekarang" jalan.
- [ ] Login `pelanggan@menarea.id` / `pelanggan123` → tambah ke keranjang → checkout → halaman pembayaran muncul.
- [ ] Login `admin@menarea.id` / `admin123` → menu **Dashboard, Kategori, Produk, Pesanan, Pelanggan, Laporan** tampil dan berfungsi.
- [ ] (Opsional) Ganti password akun demo lewat menu Profil / admin.

Kalau muncul pesan **"Koneksi database gagal: ..."**, berarti kredensial di langkah *Hubungkan aplikasi ke database* (`config.php`) belum sesuai dengan database hosting.

## Data yang perlu dikirim ke yang menghosting

- Link repo: `https://github.com/bdulsss20/bdulsss20` (atau zip isi folder `men-area/`).
- File panduan ini (`PANDUAN-DEPLOY.md`).
- Info: aplikasi PHP 8 + MySQL, folder yang di-deploy adalah `men-area/`, database di-import dari `men-area/database.sql`, akun demo admin ada di tabel di atas.
