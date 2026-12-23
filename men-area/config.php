<?php

date_default_timezone_set('Asia/Jakarta');

// Membaca environment variable; kalau kosong pakai nilai bawaan (untuk lokal).
function env_cfg(string $nama, string $bawaan = ''): string
{
    $nilai = getenv($nama);
    return $nilai === false || $nilai === '' ? $bawaan : $nilai;
}

// Di hosting, isi lewat environment variable DB_HOST / DB_PORT / DB_USER / DB_PASS / DB_NAME
// (atau MYSQLHOST / MYSQLPORT / MYSQLUSER / MYSQLPASSWORD / MYSQLDATABASE).
// Tanpa environment variable, dipakai nilai bawaan untuk lokal (Laragon/XAMPP).
define('DB_HOST', env_cfg('DB_HOST', env_cfg('MYSQLHOST', 'localhost')));
define('DB_PORT', (int)env_cfg('DB_PORT', env_cfg('MYSQLPORT', '3306')));
define('DB_USER', env_cfg('DB_USER', env_cfg('MYSQLUSER', 'root')));
define('DB_PASS', env_cfg('DB_PASS', env_cfg('MYSQLPASSWORD', '')));
define('DB_NAME', env_cfg('DB_NAME', env_cfg('MYSQLDATABASE', 'men_area')));

define('NAMA_TOKO', 'MEN AREA');
define('ALAMAT', 'Jl. Pemda, Pangkalan Kerinci Kota, Kec. Pangkalan Kerinci, Kabupaten Pelalawan, Riau 28300');
define('JAM_BUKA', 'Setiap hari, 10.00 - 22.00 WIB');
define('MAPS_Q', 'Jl. Pemda, Pangkalan Kerinci Kota, Pelalawan, Riau 28300');

define('WA_NOMOR', '6282120802009');
define('WA_TAMPIL', '0821-2080-2009');
define('IG_USER', 'men_areaa');
define('IG_URL', 'https://instagram.com/men_areaa');
define('FB_NAMA', 'Menn Areaa');
define('FB_URL', 'https://www.facebook.com/menn.areaa/');

define('BANK_NAMA', 'BRI');
define('BANK_REKENING', '0000-0000-0000');
define('BANK_PEMILIK', 'Nama Pemilik Rekening');
