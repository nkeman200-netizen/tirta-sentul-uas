<?php
require_once __DIR__ . '/../config/koneksi.php';

$id = 1;
$stmt = mysqli_prepare($conn, "SELECT * FROM pengaturan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pengaturan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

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