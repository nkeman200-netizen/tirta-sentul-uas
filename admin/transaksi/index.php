<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'Riwayat Transaksi';
$hari_ini   = date('Y-m-d');

// Ambil kata kunci pencarian dari URL (?cari=...)
if (isset($_GET['cari'])) {
    $cari = trim($_GET['cari']);
} else {
    $cari = '';
}

$stmt  = null;
$hasil = false;

if ($cari !== '') {
    // Jika ada kata kunci, wajib pakai mysqli_prepare() (Pola B)
    $sql = "SELECT t.*, u.nama_lengkap AS nama_petugas
            FROM transaksi t
            LEFT JOIN users u ON t.id_user = u.id
            WHERE (t.nama_pengunjung LIKE ? OR t.kode_tiket LIKE ?)
            ORDER BY t.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        $keyword = "%" . $cari . "%";
        mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
    }
} else {
    // Jika pencarian kosong, tampilkan semua transaksi dengan LEFT JOIN users
    $sql = "SELECT t.*, u.nama_lengkap AS nama_petugas
            FROM transaksi t
            LEFT JOIN users u ON t.id_user = u.id
            ORDER BY t.created_at DESC";
    $hasil = mysqli_query($conn, $sql);
}

$jumlah = 0;
if ($hasil) {
    $jumlah = mysqli_num_rows($hasil);
}

require_once '../layout/header_admin.php';
?>

<section class="card-panel">
    <h2>Daftar Riwayat Transaksi</h2>
        <form method="GET" style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px;">
        <input
            type="text"
            name="cari"
            placeholder="Cari nama pengunjung atau kode tiket..."
            value="<?php echo htmlspecialchars($cari); ?>"
            style="flex: 1; min-width: 220px; padding: 9px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem;">
        <button type="submit" class="btn-admin btn-primary">Cari</button>
        <a href="index.php" class="btn-admin btn-outline">Reset</a>
    </form>

    <?php if (!$hasil) { ?>
        <p class="empty-state">Gagal membaca data transaksi.</p>
    <?php } elseif ($jumlah === 0) { ?>
    <?php if ($cari !== '') { ?>
            <p class="empty-state">Transaksi dengan kata kunci "<?php echo htmlspecialchars($cari); ?>" tidak ditemukan.</p>
        <?php } else { ?>
            <p class="empty-state">Belum ada transaksi.</p>
        <?php } ?>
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
        <?php
        mysqli_free_result($hasil);
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
        ?>
    <?php } ?>
</section>

<?php
mysqli_close($conn);
require_once '../layout/footer_admin.php';
?>