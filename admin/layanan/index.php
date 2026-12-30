<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'Master Layanan';

$stmt = mysqli_prepare($conn, "SELECT * FROM layanan ORDER BY kategori, nama");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$daftar_layanan = [];
while ($row = mysqli_fetch_assoc($result)) {
    $daftar_layanan[] = $row;
}
mysqli_stmt_close($stmt);

$label_kategori = [
    'tiket_weekday' => 'Tiket Weekday',
    'tiket_weekend' => 'Tiket Weekend',
    'tambahan' => 'Layanan Tambahan'
];

include '../layout/header_admin.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Daftar Master Layanan</h2>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Layanan</a>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <?php if ($_GET['pesan'] === 'ditambah'): ?>
            <div class="alert alert-success">Layanan baru berhasil ditambahkan.</div>
        <?php elseif ($_GET['pesan'] === 'diubah'): ?>
            <div class="alert alert-success">Data layanan berhasil diperbarui.</div>
        <?php elseif ($_GET['pesan'] === 'dihapus'): ?>
            <div class="alert alert-success">Layanan berhasil dihapus.</div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'dipakai'): ?>
        <div class="alert alert-danger">
            Layanan tidak bisa dihapus karena sudah pernah digunakan dalam transaksi. Silakan klik <strong>Edit</strong> lalu ubah statusnya menjadi <strong>Nonaktif</strong>.
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daftar_layanan) === 0): ?>
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data layanan.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; ?>
                    <?php foreach ($daftar_layanan as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($label_kategori[$row['kategori']] ?? $row['kategori']); ?></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($row['satuan']); ?></td>
                            <td>
                                <?php if ((int) $row['is_active'] === 1): ?>
                                    <span class="badge badge-aktif">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-nonaktif">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="aksi-group">
                                <a href="edit.php?id=<?= (int) $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus.php?id=<?= (int) $row['id']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus layanan ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer_admin.php'; ?>
