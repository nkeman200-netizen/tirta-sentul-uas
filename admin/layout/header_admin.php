<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars( $page_title ?? 'Panel admin')?></title>
    <link rel="stylesheet" href="/admin/assets/admin.css">
    <link rel="stylesheet" href="/admin/assets/job1.css">
    <link rel="stylesheet" href="/admin/assets/job2.css">
    <link rel="stylesheet" href="/admin/assets/job3.css">
</head>
<body>
    <div class="admin-wrapper">
        <div class="admin-sidebar">
            <div class="sidebar-brand">Tirta Sentul <span>Panel Admin</span></div>
            <ul class="sidebar-menu">
                <li><a href="/admin/dashboard.php">Dashboard</a></li>
                <li><a href="/admin/verifikasi.php">Verifikasi</a></li>
                <li><a href="/admin/transaksi/tambah.php">Transaksi</a></li>
                <li><a href="/admin/transaksi/index.php">Histori Transaksi</a></li>
                <li><a href="/admin/layanan/index.php">Layanan</a></li>
                <li><a href="/admin/fasilitas/index.php">Fasilitas</a></li>
                <li><a href="/admin/pengaturan.php">Pengaturan</a></li>
                <li><a href="/admin/logout.php" class="menu-logout">Logout</a></li>
            </ul>    
        </div>

        <main class="admin-main">
            <header class="admin-topbar">
                <h1><?= htmlspecialchars( $page_title ?? 'Panel Admin') ?></h1>
                <div class="admin-user-info">
                    <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Petugas')?>
                </div>
            </header>
