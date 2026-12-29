<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

$page_title = 'Dashboard';
$hari_ini   = date('Y-m-d');

// Fungsi bantu untuk menjalankan query angka statistik harian dengan prepared statement
function ambilAngkaStatistik($conn, $sql, $tanggal)
{
    $nilai = 0;
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $tanggal);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($hasil);
        if ($row) {
            $nilai = (int) $row['total'];
        }
        mysqli_stmt_close($stmt);
    }
    return $nilai;
}

// 1. Total transaksi valid hari ini
$total_transaksi = ambilAngkaStatistik(
    $conn,
    "SELECT COUNT(*) AS total FROM transaksi WHERE tanggal_kunjungan = ? AND status IN ('lunas', 'terpakai')",
    $hari_ini
);

// 2. Tiket online belum diredeem hari ini
$belum_redeem = ambilAngkaStatistik(
    $conn,
    "SELECT COUNT(*) AS total FROM transaksi WHERE status = 'lunas' AND tanggal_kunjungan = ?",
    $hari_ini
);

// 3. Tiket sudah dipakai / masuk hari ini
$sudah_masuk = ambilAngkaStatistik(
    $conn,
    "SELECT COUNT(*) AS total FROM transaksi WHERE status = 'terpakai' AND tanggal_kunjungan = ?",
    $hari_ini
);

// 4. Total pendapatan hari ini
$pendapatan_hari_ini = ambilAngkaStatistik(
    $conn,
    "SELECT COALESCE(SUM(total_harga), 0) AS total FROM transaksi WHERE status IN ('lunas', 'terpakai') AND DATE(created_at) = ?",
    $hari_ini
);

require_once 'layout/header_admin.php';
?>

<section class="stat-grid">
    <div class="stat-card stat-primary">
        <span class="stat-label">Transaksi Valid Hari Ini</span>
        <strong class="stat-value"><?php echo $total_transaksi; ?></strong>
    </div>

    <div class="stat-card stat-warning">
        <span class="stat-label">Belum Redeem Hari Ini</span>
        <strong class="stat-value"><?php echo $belum_redeem; ?></strong>
    </div>

    <div class="stat-card stat-success">
        <span class="stat-label">Tiket Terpakai Hari Ini</span>
        <strong class="stat-value"><?php echo $sudah_masuk; ?></strong>
    </div>

    <div class="stat-card stat-navy">
        <span class="stat-label">Pendapatan Hari Ini</span>
        <strong class="stat-value">Rp <?php echo number_format($pendapatan_hari_ini, 0, ',', '.'); ?></strong>
    </div>
</section>

<?php
mysqli_close($conn);
require_once 'layout/footer_admin.php';
?>