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

if ($conn) {
    $query_pengaturan = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id = 1 LIMIT 1");
    if ($query_pengaturan && mysqli_num_rows($query_pengaturan) > 0) {
        $pengaturan = mysqli_fetch_assoc($query_pengaturan);
    }
}

$link_wa = 'https://wa.me/' . $pengaturan['no_wa'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . ' - ' : ''; ?>Tirta Sentul Waterpark &amp; Hall Cilacap</title>
  <meta name="description" content="Destinasi renang semi-indoor sejuk di Cilacap. Bebas terik matahari langsung dan hujan.">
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
          <li><a href="index.php">Beranda</a></li>
          <li><a href="tentang.php">Tentang Kami</a></li>
          <li><a href="fasilitas.php">Fasilitas</a></li>
          <li><a href="pesan_tiket.php">Pesan Tiket</a></li>
        </ul>
      </nav>

      <a href="<?= htmlspecialchars($pengaturan['link_maps'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">
        Petunjuk Rute
      </a>
    </div>
  </header>