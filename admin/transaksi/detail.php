<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'Detail Transaksi';
$hari_ini   = date('Y-m-d');

// 1. Ambil ID transaksi dari URL (?id=...)
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
} else {
    $id = 0;
}

$transaksi = null;
$hasil_detail = false;
$stmt_detail = null;
$jumlah_item = 0;

if ($id > 0) {
    // 2. Query 1 (Header Transaksi + LEFT JOIN users)
    $sql_header = "SELECT t.*, u.nama_lengkap AS nama_petugas
                   FROM transaksi t
                   LEFT JOIN users u ON t.id_user = u.id
                   WHERE t.id = ?";
    $stmt_header = mysqli_prepare($conn, $sql_header);
    if ($stmt_header) {
        mysqli_stmt_bind_param($stmt_header, "i", $id);
        mysqli_stmt_execute($stmt_header);
        $res_header = mysqli_stmt_get_result($stmt_header);
        $transaksi  = mysqli_fetch_assoc($res_header);
        mysqli_stmt_close($stmt_header);
    }

    // 3. Query 2 (Rincian Item + INNER JOIN layanan) jika transaksi ditemukan
    if ($transaksi) {
        $sql_detail = "SELECT d.*, l.nama, l.satuan
                       FROM detail_transaksi d
                       INNER JOIN layanan l ON d.id_layanan = l.id
                       WHERE d.id_transaksi = ?";
        $stmt_detail = mysqli_prepare($conn, $sql_detail);
        if ($stmt_detail) {
            mysqli_stmt_bind_param($stmt_detail, "i", $id);
            mysqli_stmt_execute($stmt_detail);
            $hasil_detail = mysqli_stmt_get_result($stmt_detail);
            if ($hasil_detail) {
                $jumlah_item = mysqli_num_rows($hasil_detail);
            }
        }
    }
}

require_once '../layout/header_admin.php';
?>

<section class="card-panel">
    <?php if (!$transaksi) { ?>
        <h2>Transaksi Tidak Ditemukan</h2>
        <p class="empty-state">Data transaksi dengan ID tersebut tidak ditemukan atau tidak valid.</p>
        <a href="index.php" class="btn-admin btn-outline">Kembali ke Riwayat</a>
    <?php } else { ?>
        <?php
        // Rapikan kolom header yang bisa NULL memakai if-else biasa
        if (!empty($transaksi['kode_tiket'])) {
            $kode_tiket = $transaksi['kode_tiket'];
        } else {
            $kode_tiket = '-';
        }

        if ($transaksi['sumber'] === 'online') {
            $sumber = 'Online';
        } else {
            $sumber = 'Walk-in';
        }

        if (!empty($transaksi['nama_pengunjung'])) {
            $nama_pengunjung = $transaksi['nama_pengunjung'];
        } else {
            $nama_pengunjung = 'Pengunjung Walk-in';
        }

        if (!empty($transaksi['no_hp'])) {
            $no_hp = $transaksi['no_hp'];
        } else {
            $no_hp = '-';
        }

        if (!empty($transaksi['nama_petugas'])) {
            $nama_petugas = $transaksi['nama_petugas'];
        } else {
            $nama_petugas = 'Online / Belum Redeem';
        }

        // Deteksi status termasuk Kadaluarsa
        if ($transaksi['status'] === 'lunas' && $transaksi['tanggal_kunjungan'] < $hari_ini) {
            $status_label = 'Kadaluarsa';
            $badge_class  = 'badge-expired';
        } elseif ($transaksi['status'] === 'terpakai') {
            $status_label = 'Terpakai';
            $badge_class  = 'badge-success';
        } elseif ($transaksi['status'] === 'lunas') {
            $status_label = 'Lunas';
            $badge_class  = 'badge-info';
        } else {
            $status_label = 'Menunggu';
            $badge_class  = 'badge-warning';
        }
        ?>

               <div class="struk-actions no-print">
            <a href="index.php" class="btn-admin btn-outline">Kembali ke Riwayat</a>
            <button type="button" onclick="window.print()" class="btn-admin btn-primary">
                Cetak Struk
            </button>
        </div>

        <div class="struk-area">
            <div class="struk-kop">
                <h2>TIRTA SENTUL WATERPARK &amp; HALL CILACAP</h2>
                <p>Jl. Gatot Subroto No. 8, Sidanegara, Cilacap &bull; Bukti Transaksi Resmi</p>
            </div>

            <div class="detail-grid">
                <div><strong>Kode Tiket:</strong><br><?php echo htmlspecialchars($kode_tiket); ?></div>
                <div><strong>Sumber:</strong><br><?php echo $sumber; ?></div>
                <div><strong>Nama Pengunjung:</strong><br><?php echo htmlspecialchars($nama_pengunjung); ?></div>
                <div><strong>No. HP:</strong><br><?php echo htmlspecialchars($no_hp); ?></div>
                <div><strong>Tanggal Kunjungan:</strong><br><?php echo htmlspecialchars($transaksi['tanggal_kunjungan']); ?></div>
                <div>
                    <strong>Status:</strong><br>
                    <span class="badge <?php echo $badge_class; ?>"><?php echo $status_label; ?></span>
                </div>
                <div><strong>Petugas:</strong><br><?php echo htmlspecialchars($nama_petugas); ?></div>
                <div><strong>Waktu Transaksi:</strong><br><?php echo htmlspecialchars($transaksi['created_at']); ?></div>
            </div>

            <h3 class="struk-subtitle">Rincian Item</h3>

            <?php if (!$hasil_detail || $jumlah_item === 0) { ?>
                <p class="empty-state">Belum ada rincian item untuk transaksi ini.</p>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Layanan</th>
                                <th>Harga Satuan</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($item = mysqli_fetch_assoc($hasil_detail)) {
                            ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($item['nama']); ?></td>
                                    <td>Rp <?php echo number_format((int) $item['harga_satuan'], 0, ',', '.'); ?></td>
                                    <td><?php echo (int) $item['qty']; ?> <?php echo htmlspecialchars($item['satuan']); ?></td>
                                    <td>Rp <?php echo number_format((int) $item['subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php mysqli_free_result($hasil_detail); ?>
            <?php } ?>

            <?php
            if ($stmt_detail) {
                mysqli_stmt_close($stmt_detail);
            }
            ?>

            <div class="summary-box">
                <span>Grand Total:</span>
                <strong>Rp <?php echo number_format((int) $transaksi['total_harga'], 0, ',', '.'); ?></strong>
            </div>

            <p class="struk-footer">
                Terima kasih atas kunjungan Anda di Tirta Sentul Waterpark &amp; Hall Cilacap.
            </p>
        </div>
    <?php } ?>
</section>

<?php
mysqli_close($conn);
require_once '../layout/footer_admin.php';
?>