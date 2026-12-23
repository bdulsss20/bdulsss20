<?php
// Dijalankan otomatis saat container start.
// Membuat database (jika belum ada) lalu meng-import database.sql
// hanya jika tabel `users` belum ada, supaya data tidak ter-reset
// setiap kali container restart.

require '/var/www/html/config.php';

$batasDetik = 60;
$mulai = time();
while (true) {
    try {
        $db = @new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);
        if (!$db->connect_error) {
            break;
        }
        $galat = $db->connect_error;
    } catch (Throwable $e) {
        $galat = $e->getMessage();
    }
    if (time() - $mulai > $batasDetik) {
        fwrite(STDERR, "Gagal terhubung ke database: $galat\n");
        exit(1);
    }
    sleep(2);
}

$nama = $db->real_escape_string(DB_NAME);
$db->query("CREATE DATABASE IF NOT EXISTS `$nama` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$db->select_db(DB_NAME);

if ($db->query("SHOW TABLES LIKE 'users'")->num_rows > 0) {
    echo "Database sudah terisi, import database.sql dilewati.\n";
    exit(0);
}

$sql = file_get_contents('/var/www/html/database.sql');
$sql = preg_replace('/^\s*(CREATE DATABASE|USE)\b[^;]*;/mi', '', $sql);

if (!$db->multi_query($sql)) {
    fwrite(STDERR, "Import database gagal: " . $db->error . "\n");
    exit(1);
}
do {
    if ($r = $db->store_result()) {
        $r->free();
    }
} while ($db->more_results() && $db->next_result());

if ($db->errno) {
    fwrite(STDERR, "Import database gagal: " . $db->error . "\n");
    exit(1);
}

echo "Database berhasil di-import dari database.sql.\n";
