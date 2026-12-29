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

// 5. Ambil 5 transaksi terbaru (LEFT JOIN users agar transaksi online id_user=NULL tetap tampil)
$sql_terbaru = "SELECT t.*, u.nama_lengkap AS nama_petugas
                FROM transaksi t
                LEFT JOIN users u ON t.id_user = u.id
                ORDER BY t.created_at DESC
                LIMIT 5";
$hasil_terbaru = mysqli_query($conn, $sql_terbaru);
$daftar_terbaru = [];
if ($hasil_terbaru) {
    while ($row = mysqli_fetch_assoc($hasil_terbaru)) {
        $daftar_terbaru[] = $row;
    }
    mysqli_free_result($hasil_terbaru);
}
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

<section class="quick-actions">
    <a href="verifikasi.php" class="btn-admin btn-primary">Verifikasi Kode Tiket</a>
    <a href="transaksi/tambah.php" class="btn-admin btn-outline">+ Transaksi Walk-in Baru</a>
</section>

<section class="card-panel">
    <h2>5 Transaksi Terbaru</h2>

    <?php if (empty($daftar_terbaru)) { ?>
        <p class="empty-state">Belum ada transaksi.</p>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Sumber</th>
                        <th>Pengunjung</th>
                        <th>Tgl Kunjungan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar_terbaru as $row) {
                        // Tentukan label & warna badge (termasuk deteksi Kadaluarsa)
                        $status_db = $row['status'];
                        if ($status_db === 'lunas' && $row['tanggal_kunjungan'] < $hari_ini) {
                            $status_label = 'Kadaluarsa';
                            $badge_class  = 'badge-expired';
                        } elseif ($status_db === 'terpakai') {
                            $status_label = 'Terpakai';
                            $badge_class  = 'badge-success';
                        } elseif ($status_db === 'lunas') {
                            $status_label = 'Lunas';
                            $badge_class  = 'badge-info';
                        } else {
                            $status_label = 'Menunggu';
                            $badge_class  = 'badge-warning';
                        }
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['kode_tiket'] ?? '-'); ?></td>
                            <td><?php echo $row['sumber'] === 'online' ? 'Online' : 'Walk-in'; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_pengunjung'] ?? 'Pengunjung Walk-in'); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal_kunjungan']); ?></td>
                            <td>Rp <?php echo number_format((int) $row['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $status_label; ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_petugas'] ?? 'Online / Belum Redeem'); ?></td>
                            <td>
                                <a href="transaksi/detail.php?id=<?php echo (int) $row['id']; ?>" class="btn-admin btn-sm btn-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<?php
mysqli_close($conn);
require_once 'layout/footer_admin.php';
?>