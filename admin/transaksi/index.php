<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'Riwayat Transaksi';
$hari_ini   = date('Y-m-d');

// Ambil kata kunci pencarian & rentang tanggal dari URL (GET)
if (isset($_GET['cari'])) {
    $cari = trim($_GET['cari']);
} else {
    $cari = '';
}

if (isset($_GET['tgl_awal'])) {
    $tgl_awal = trim($_GET['tgl_awal']);
} else {
    $tgl_awal = '';
}

if (isset($_GET['tgl_akhir'])) {
    $tgl_akhir = trim($_GET['tgl_akhir']);
} else {
    $tgl_akhir = '';
}

// Cek filter mana saja yang diisi
$ada_cari    = ($cari !== '');
$ada_tanggal = ($tgl_awal !== '' && $tgl_akhir !== '');

// Gabungkan filter secara dinamis memakai WHERE 1=1
$sql = "SELECT t.*, u.nama_lengkap AS nama_petugas
        FROM transaksi t
        LEFT JOIN users u ON t.id_user = u.id
        WHERE 1=1";

if ($ada_cari) {
    $sql .= " AND (t.nama_pengunjung LIKE ? OR t.kode_tiket LIKE ?)";
}
if ($ada_tanggal) {
    $sql .= " AND t.tanggal_kunjungan BETWEEN ? AND ?";
}
$sql .= " ORDER BY t.created_at DESC";

$stmt  = null;
$hasil = false;

if (!$ada_cari && !$ada_tanggal) {
    // Tidak ada filter: jalankan query langsung
    $hasil = mysqli_query($conn, $sql);
} else {
    // Ada filter: wajib pakai prepared statement
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        $keyword = "%" . $cari . "%";

        if ($ada_cari && $ada_tanggal) {
            mysqli_stmt_bind_param($stmt, "ssss", $keyword, $keyword, $tgl_awal, $tgl_akhir);
        } elseif ($ada_cari) {
            mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
        } else {
            mysqli_stmt_bind_param($stmt, "ss", $tgl_awal, $tgl_akhir);
        }

        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
    }
}

$jumlah = 0;
if ($hasil) {
    $jumlah = mysqli_num_rows($hasil);
}

$total_pemasukan = 0;

require_once '../layout/header_admin.php';
?>

<section class="card-panel">
    <h2>Daftar Riwayat Transaksi</h2>

    <form method="GET" class="filter-form">
        <div class="filter-group filter-search">
            <label for="cari">Cari</label>
            <input
                type="text"
                id="cari"
                name="cari"
                class="filter-input"
                placeholder="Cari nama pengunjung atau kode tiket..."
                value="<?php echo htmlspecialchars($cari); ?>">
        </div>

        <div class="filter-group">
            <label for="tgl_awal">Dari Tanggal</label>
            <input
                type="date"
                id="tgl_awal"
                name="tgl_awal"
                class="filter-input"
                value="<?php echo htmlspecialchars($tgl_awal); ?>">
        </div>

        <div class="filter-group">
            <label for="tgl_akhir">Sampai Tanggal</label>
            <input
                type="date"
                id="tgl_akhir"
                name="tgl_akhir"
                class="filter-input"
                value="<?php echo htmlspecialchars($tgl_akhir); ?>">
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-admin btn-primary">Filter</button>
            <a href="index.php" class="btn-admin btn-outline">Reset</a>
        </div>
    </form>

    <?php if (!$hasil) { ?>
        <p class="empty-state">Gagal membaca data transaksi.</p>
    <?php } elseif ($jumlah === 0) { ?>
        <?php if ($ada_cari || $ada_tanggal) { ?>
            <p class="empty-state">Data transaksi sesuai filter tidak ditemukan.</p>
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

                        // Hitung total pemasukan (hanya status lunas & terpakai)
                        if ($row['status'] === 'lunas' || $row['status'] === 'terpakai') {
                            $total_pemasukan += (int) $row['total_harga'];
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

    <div class="summary-box">
        <span>Total Pemasukan Terfilter (Lunas &amp; Terpakai):</span>
        <strong>Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?></strong>
    </div>
</section>

<?php
mysqli_close($conn);
require_once '../layout/footer_admin.php';
?>