<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'CMS Fasilitas';

$stmt = mysqli_prepare($conn, "SELECT * FROM fasilitas ORDER BY id DESC");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$daftar_fasilitas = [];
while ($row = mysqli_fetch_assoc($result)) {
    $daftar_fasilitas[] = $row;
}
mysqli_stmt_close($stmt);

include '../layout/header_admin.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Daftar CMS Fasilitas</h2>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Fasilitas</a>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <?php if ($_GET['pesan'] === 'ditambah'): ?>
            <div class="alert alert-success">Fasilitas baru berhasil ditambahkan.</div>
        <?php elseif ($_GET['pesan'] === 'diubah'): ?>
            <div class="alert alert-success">Data fasilitas berhasil diperbarui.</div>
        <?php elseif ($_GET['pesan'] === 'dihapus'): ?>
            <div class="alert alert-success">Fasilitas berhasil dihapus.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table-admin">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Fasilitas</th>
                    <th>Deskripsi Singkat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daftar_fasilitas) === 0): ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data fasilitas.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; ?>
                    <?php foreach ($daftar_fasilitas as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <img src="../../<?= htmlspecialchars($row['gambar']); ?>"
                                     alt="<?= htmlspecialchars($row['nama']); ?>"
                                     class="thumb-fasilitas">
                            </td>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['deskripsi_singkat']); ?></td>
                            <td class="aksi-group">
                                <a href="edit.php?id=<?= (int) $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="hapus.php?id=<?= (int) $row['id']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus fasilitas ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer_admin.php'; ?>
