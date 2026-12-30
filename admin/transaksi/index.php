<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'Riwayat Transaksi';
$hari_ini   = date('Y-m-d');

// Wajib LEFT JOIN users agar transaksi online (id_user = NULL) tetap tampil
$sql = "SELECT t.*, u.nama_lengkap AS nama_petugas
        FROM transaksi t
        LEFT JOIN users u ON t.id_user = u.id
        ORDER BY t.created_at DESC";
$hasil = mysqli_query($conn, $sql);

$jumlah = 0;
if ($hasil) {
    $jumlah = mysqli_num_rows($hasil);
}

require_once '../layout/header_admin.php';
?>

<section class="card-panel">
    <h2>Daftar Riwayat Transaksi</h2>

    <?php if (!$hasil) { ?>
        <p class="empty-state">Gagal membaca data transaksi.</p>
    <?php } elseif ($jumlah === 0) { ?>
        <p class="empty-state">Belum ada transaksi.</p>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Tiket</th>
                        <th>Sumber</th>
                        <th>Nama Pengunjung</th>
                        <th>Tgl Kunjungan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($hasil)) {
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

                        // Deteksi status termasuk Kadaluarsa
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
                            <td><?php echo $no++; ?></td>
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
                                <a href="detail.php?id=<?php echo (int) $row['id']; ?>" class="btn-admin btn-sm btn-primary">
                                    Detail &amp; Struk
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php mysqli_free_result($hasil); ?>
    <?php } ?>
</section>

<?php
mysqli_close($conn);
require_once '../layout/footer_admin.php';
?>