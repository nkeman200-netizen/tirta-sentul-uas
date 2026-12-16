<?php
// Pastikan koneksi database termuat sekali saja
require_once __DIR__ . '/../config/koneksi.php';

// Menyesuaikan nama variabel koneksi dari Job 1 ($koneksi atau $conn)
$db = $koneksi ?? $conn ?? null;

// Nilai default jika tabel pengaturan belum terisi
$pengaturan = [
    'jadwal_operasional' => 'Setiap Hari, 07.00 - 17.00 WIB',
    'alamat'             => 'Tirta Sentul',
    'no_wa'              => '6281234567890',
    'link_maps'          => '#'
];

if ($db) {
    $query_pengaturan = mysqli_query($db, "SELECT * FROM pengaturan WHERE id = 1 LIMIT 1");
    if ($query_pengaturan && mysqli_num_rows($query_pengaturan) > 0) {
        $pengaturan = mysqli_fetch_assoc($query_pengaturan);
    }
}

// Normalisasi nomor WA ke format internasional (62...) untuk link wa.me
$wa_bersih = preg_replace('/[^0-9]/', '', $pengaturan['no_wa']);
if (str_starts_with($wa_bersih, '0')) {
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
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?>Tirta Sentul</title>
    <!-- Sesuaikan path CSS dengan file proyek UTS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-wrapper">
        <!-- Logo / Nama Wisata -->
        <a href="index.php" class="logo">
            Tirta Sentul
        </a>

        <!-- Menu Navigasi Utama -->
        <nav class="nav-menu" id="navMenu">
            <ul>
                <li>
                    <a href="index.php" class="<?= $halaman_aktif === 'index.php' ? 'active' : ''; ?>">Beranda</a>
                </li>
                <li>
                    <a href="tentang.php" class="<?= $halaman_aktif === 'tentang.php' ? 'active' : ''; ?>">Tentang Kami</a>
                </li>
                <li>
                    <a href="fasilitas.php" class="<?= $halaman_aktif === 'fasilitas.php' ? 'active' : ''; ?>">Fasilitas</a>
                </li>
                <li>
                    <a href="pesan_tiket.php" class="<?= $halaman_aktif === 'pesan_tiket.php' ? 'active' : ''; ?>">Pesan Tiket</a>
                </li>
            </ul>
        </nav>

        <!-- Tombol CTA Kanan -->
        <div class="nav-cta">
            <a href="<?= htmlspecialchars($pengaturan['link_maps']); ?>" target="_blank" rel="noopener" class="btn-outline">
                Petunjuk Rute
            </a>
            <a href="pesan_tiket.php" class="btn-primary">
                Pesan Tiket
            </a>
        </div>
    </div>
</header>