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

// 5. Ambil 5 transaksi terbaru (gaya Jobsheet: mysqli_query + mysqli_num_rows)
$sql_terbaru = "SELECT t.*, u.nama_lengkap AS nama_petugas
                FROM transaksi t
                LEFT JOIN users u ON t.id_user = u.id
                ORDER BY t.created_at DESC
                LIMIT 5";
$hasil_terbaru = mysqli_query($conn, $sql_terbaru);

$jumlah_terbaru = 0;
if ($hasil_terbaru) {
    $jumlah_terbaru = mysqli_num_rows($hasil_terbaru);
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

    <?php if (!$hasil_terbaru) { ?>
        <p class="empty-state">Gagal membaca data transaksi.</p>
    <?php } elseif ($jumlah_terbaru === 0) { ?>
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
                    <?php while ($row = mysqli_fetch_assoc($hasil_terbaru)) { ?>
                        <?php
                        // Rapikan kolom yang bisa NULL memakai if-else biasa
                        if (!empty($row['kode_tiket'])) {
                            $kode_tiket = $row['kode_tiket'];
                        } else {
                            $kode_tiket = '-';
                        }

                        if ($row['sumber'] === 'online') {
                            $sumber = 'Online';
                        } else {
                            $sumber = 'Walk-in';
                        }

                        if (!empty($row['nama_pengunjung'])) {
                            $nama_pengunjung = $row['nama_pengunjung'];
                        } else {
                            $nama_pengunjung = 'Pengunjung Walk-in';
                        }

                        if (!empty($row['nama_petugas'])) {
                            $nama_petugas = $row['nama_petugas'];
                        } else {
                            $nama_petugas = 'Online / Belum Redeem';
                        }

                        // Tentukan label & warna badge status
                        if ($row['status'] === 'lunas' && $row['tanggal_kunjungan'] < $hari_ini) {
                            $status_label = 'Kadaluarsa';
                            $badge_class  = 'badge-expired';
                        } elseif ($row['status'] === 'terpakai') {
                            $status_label = 'Terpakai';
                            $badge_class  = 'badge-success';
                        } elseif ($row['status'] === 'lunas') {
                            $status_label = 'Lunas';
                            $badge_class  = 'badge-info';
                        } else {
                            $status_label = 'Menunggu';
                            $badge_class  = 'badge-warning';
                        }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($kode_tiket); ?></td>
                            <td><?php echo $sumber; ?></td>
                            <td><?php echo htmlspecialchars($nama_pengunjung); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal_kunjungan']); ?></td>
                            <td>Rp <?php echo number_format((int) $row['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $status_label; ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($nama_petugas); ?></td>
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
        <?php mysqli_free_result($hasil_terbaru); ?>
    <?php } ?>
</section>