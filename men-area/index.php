<?php
$judul = 'Beranda'; include 'includes/header.php';

$kategori = $db->query('SELECT * FROM kategori ORDER BY id');
$produk   = $db->query('SELECT * FROM produk ORDER BY id DESC LIMIT 8');
$faq = [
 'Bagaimana cara memesan?' => '<ol class="mb-0"><li>Pilih produk di bagian Produk, lalu pilih ukuran yang tersedia.</li><li>Klik <b>Pesan sekarang</b> (langsung checkout) atau <b>+ Keranjang</b>.</li><li>Masuk ke akun, atau daftar jika belum punya.</li><li>Isi data penerima dan pilih metode pembayaran.</li><li>Lakukan pembayaran sesuai petunjuk di halaman Pembayaran.</li></ol>',
 'Metode pembayaran apa saja yang tersedia?' => 'Transfer bank dan COD (bayar saat barang tiba).',
 'Bagaimana cara konfirmasi pembayaran?' => 'Untuk transfer, kirim bukti lewat WhatsApp dari halaman Pembayaran. Admin akan mengubah status pesanan.',
 'Apa arti status pesanan?' => '<b>Menunggu</b>: menunggu pembayaran. <b>Dibayar</b>: pembayaran sudah diterima. <b>Dikirim</b>: pesanan sedang dikirim. <b>Selesai</b>: pesanan sudah diterima. <b>Batal</b>: dibatalkan atau waktu bayar habis.',
 'Bagaimana memilih ukuran yang tepat?' => 'Setiap ukuran menampilkan status Tersedia atau Habis. Jika penjual menyediakan panduan ukuran, gambarnya ada di slide terakhir foto produk. Untuk bertanya, hubungi admin lewat WhatsApp ' . WA_TAMPIL . '.'];
?>

<section id="beranda" class="hero text-white d-flex align-items-center">
  <div class="container">
    <h1 class="display-5 fw-bold text-uppercase col-md-7">Gaya pria, langsung dari Pangkalan Kerinci</h1>
    <p class="lead col-md-6">Kaos, kemeja, jaket, celana, topi, dan aksesoris pria. Lihat koleksinya di website, lalu pesan langsung atau kunjungi toko kami.</p>
    <a class="btn btn-warning btn-lg" href="#produk">Lihat koleksi</a>
    <a class="btn btn-outline-light btn-lg" href="#tentang">Tentang kami</a>
  </div>
</section>

<div class="container py-4">

<section id="produk" class="border-top pt-4 mb-5">
  <h3>Produk terbaru</h3>
  <div class="mb-3">
    <a class="btn btn-dark btn-sm mb-1" href="produk.php">Semua produk</a>
    <?php foreach ($kategori as $k): ?><a class="btn btn-outline-dark btn-sm mb-1" href="produk.php?k=<?= $k['id'] ?>"><?= e($k['nama']) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="row g-3">
    <?php if ($produk->num_rows) foreach ($produk as $p) echo kartu($p); else echo '<p class="text-muted">Belum ada produk.</p>'; ?>
  </div>
</section>

<section id="tentang" class="border-top pt-4 mb-5">
  <h3>Tentang Kami</h3>
  <div class="row g-4">
    <div class="col-lg-6">
      <h4 class="fw-bold">Tampil Keren Tanpa Ribet.</h4>
      <p>Men Area hadir sebagai destinasi fashion dan distro pria pilihan di Kabupaten Pelalawan. Kami percaya tampil rapi dan stylish tidak harus mahal atau menunggu paket berhari-hari dari luar kota.</p>
      <p>Berawal dari semangat menghadirkan outfit kekinian yang pas untuk aktivitas sehari-hari, kami mengurasi berbagai koleksi pakaian pria—mulai dari gaya kasual untuk nongkrong, hingga tampilan rapi untuk acara semi-formal.</p>
    </div>

        <div class="col-lg-6">
      <div id="slideToko" class="carousel slide rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">
          <?php foreach (['toko3.jpg', 'toko-depan.jpg', 'toko1.jpg', 'toko2.jpg'] as $i => $f): ?>
          <div class="carousel-item <?= $i ? '' : 'active' ?>"><img src="assets/img/<?= $f ?>" class="foto-slide" alt="Toko Men Area"></div>
          <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#slideToko" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#slideToko" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
      </div>
    </div>
  </div>

  <h5 class="mt-4">Kenapa Belanja di Men Area?</h5>
  <div class="row g-3">
    <?php foreach ([
      'Bahan Adem & Nyaman' => 'Cocok untuk cuaca Riau yang hangat. Mulai dari kemeja rayon yang jatuh dan ringan hingga kaus katun pilihan.',
      'Model Selalu Update' => 'Koleksi kami terus mengikuti tren streetwear dan kasual terbaru agar gaya kamu tidak ketinggalan zaman.',
      'Harga Ramah di Kantong' => 'Kualitas distro terbaik dengan harga bersahabat, bikin kamu bebas mix & match tanpa bikin dompet tipis.',
      'Bisa Cek & Fitting Langsung' => 'Ragu soal ukuran atau tekstur kain? Datang langsung ke toko, coba langsung di tempat, dan bawa pulang pilihan terbaikmu.'
    ] as $judulAlasan => $isi): ?>
    <div class="col-md-6 col-lg-3"><div class="card h-100"><div class="card-body">
      <h6 class="card-title"><?= e($judulAlasan) ?></h6><p class="card-text small"><?= e($isi) ?></p>
    </div></div></div>
    <?php endforeach; ?>
  </div>

  <h5 class="mt-4">Mampir ke Store Kami</h5>
  <p>Penasaran dengan koleksi terbaru minggu ini? Langsung saja datang ke toko atau hubungi admin kami untuk cek ketersediaan ukuran:</p>
  <ul>
    <li><b>Lokasi:</b> Jl. Pemda, Pangkalan Kerinci, Kab. Pelalawan, Riau (Samping Seblak 99)</li>
    <li><b>WhatsApp:</b> <a href="https://wa.me/<?= WA_NOMOR ?>" target="_blank"><?= WA_TAMPIL ?></a></li>
    <li><b>Instagram:</b> <a href="<?= IG_URL ?>" target="_blank">@<?= IG_USER ?></a></li>
    <li><b>Facebook:</b> <a href="<?= FB_URL ?>" target="_blank"><?= FB_NAMA ?></a></li>
  </ul>
</section>

<section id="lokasi" class="border-top pt-4 mb-5">
  <h3>Lokasi dan kontak</h3>
  <div class="row g-3">
    <div class="col-md-5">
      <ul class="list-group mb-3">
        <li class="list-group-item"><i class="bi bi-geo-alt me-2"></i><?= ALAMAT ?></li>
        <li class="list-group-item"><i class="bi bi-clock me-2"></i><?= JAM_BUKA ?></li>
        <li class="list-group-item"><i class="bi bi-instagram me-2"></i><a href="<?= IG_URL ?>" target="_blank">@<?= IG_USER ?></a></li>
        <li class="list-group-item"><i class="bi bi-facebook me-2"></i><a href="<?= FB_URL ?>" target="_blank"><?= FB_NAMA ?></a></li>
      </ul>
      <a class="btn btn-success" href="https://wa.me/<?= WA_NOMOR ?>" target="_blank"><i class="bi bi-whatsapp"></i> <?= WA_TAMPIL ?></a>
    </div>
    <div class="col-md-7"><iframe class="w-100 border rounded" height="320" loading="lazy" src="https://maps.google.com/maps?q=<?= urlencode(MAPS_Q) ?>&output=embed"></iframe></div>
  </div>
</section>

<section id="bantuan" class="border-top pt-4" style="min-height:70vh">
  <h3>Bantuan</h3>
  <div class="accordion" id="faq">
    <?php $i = 0; foreach ($faq as $tanya => $jawab): $i++; ?>
    <div class="accordion-item">
      <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#f<?= $i ?>"><?= $tanya ?></button></h2>
      <div id="f<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body"><?= $jawab ?></div></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
</div>
<?php include 'includes/footer.php'; ?>
