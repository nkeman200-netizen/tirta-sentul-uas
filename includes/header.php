<?php
// Pastikan koneksi database termuat sekali saja ($conn berasal dari config/koneksi.php)
require_once __DIR__ . '/../config/koneksi.php';

// Nilai default jika tabel pengaturan belum terisi
$pengaturan = [
    'jadwal_operasional' => 'Setiap Hari, 07.00 – 17.00 WIB',
    'alamat'             => 'Jl. Gatot Subroto No. 8, Sidanegara, Cilacap',
    'no_wa'              => '6285326125864',
    'link_maps'          => 'https://maps.google.com/?q=Sentul+Waterpark+Cilacap'
];

if (isset($conn) && $conn) {
    $query_pengaturan = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id = 1 LIMIT 1");
    if ($query_pengaturan && mysqli_num_rows($query_pengaturan) > 0) {
        $pengaturan = mysqli_fetch_assoc($query_pengaturan);
    }
}

// Normalisasi nomor WA ke format internasional (62...) untuk link wa.me
$wa_bersih = preg_replace('/[^0-9]/', '', $pengaturan['no_wa']);
if (substr($wa_bersih, 0, 1) === '0') {
    $wa_bersih = '62' . substr($wa_bersih, 1);
}
$link_wa = 'https://wa.me/' . $wa_bersih;

// Deteksi halaman aktif untuk class CSS
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . ' - ' : ''; ?>Tirta Sentul Waterpark &amp; Hall Cilacap</title>
  <meta name="description" content="<?= isset($page_description) ? htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') : 'Destinasi renang semi-indoor sejuk di Cilacap. Bebas terik matahari langsung dan hujan.'; ?>">
  <link rel="icon" type="image/svg+xml" href="assets/images/logo-icon.svg">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- HEADER BERSAMA -->
  <header class="site-header">
    <div class="container navbar">
      <a href="index.php" class="brand-logo" aria-label="Tirta Sentul Waterpark &amp; Hall">
        <img src="assets/images/logo.svg" alt="Tirta Sentul Waterpark &amp; Hall" class="brand-logo-img">
      </a>

      <nav>
        <ul class="nav-links">
          <li><a href="index.php" class="<?= $halaman_aktif === 'index.php' ? 'active' : ''; ?>">Beranda</a></li>
          <li><a href="tentang.php" class="<?= $halaman_aktif === 'tentang.php' ? 'active' : ''; ?>">Tentang Kami</a></li>
          <li><a href="fasilitas.php" class="<?= $halaman_aktif === 'fasilitas.php' ? 'active' : ''; ?>">Fasilitas</a></li>
          <li><a href="pesan_tiket.php" class="<?= $halaman_aktif === 'pesan_tiket.php' ? 'active' : ''; ?>">Pesan Tiket</a></li>
        </ul>
      </nav>

      <div style="display: flex; gap: 10px; align-items: center;">
        <a href="<?= htmlspecialchars($pengaturan['link_maps'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="padding: 8px 14px; font-size: 0.85rem;">
          Petunjuk Rute
        </a>
        <a href="pesan_tiket.php" class="btn btn-primary" style="padding: 8px 14px; font-size: 0.85rem;">
          Pesan Tiket
        </a>
      </div>
    </div>
  </header>