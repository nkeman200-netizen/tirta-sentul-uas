<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM layanan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$layanan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$layanan) {
    header("Location: index.php");
    exit;
}

$page_title = 'Edit Layanan';
$error = '';

$nama = $layanan['nama'];
$kategori = $layanan['kategori'];
$harga = $layanan['harga'];
$satuan = $layanan['satuan'];
$is_active = (int) $layanan['is_active'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $harga = (int) ($_POST['harga'] ?? 0);
    $satuan = trim($_POST['satuan'] ?? '');
    $is_active = (int) ($_POST['is_active'] ?? -1);

    $kategori_valid = ['tiket_weekday', 'tiket_weekend', 'tambahan'];

    if ($nama === '' || $satuan === '' || !in_array($kategori, $kategori_valid, true) || $harga <= 0 || !in_array($is_active, [0, 1], true)) {
        $error = 'Mohon lengkapi semua data dengan benar dan pastikan harga lebih dari 0.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE layanan SET nama = ?, kategori = ?, harga = ?, satuan = ?, is_active = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssisii", $nama, $kategori, $harga, $satuan, $is_active, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?pesan=diubah");
            exit;
        }

        $error = 'Gagal memperbarui data layanan.';
        mysqli_stmt_close($stmt);
    }
}

include '../layout/header_admin.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Edit Master Layanan</h2>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" id="form-layanan">
        <div class="form-group">
            <label for="nama">Nama Layanan</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama); ?>" required>
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="tiket_weekday" <?= $kategori === 'tiket_weekday' ? 'selected' : ''; ?>>Tiket Weekday</option>
                <option value="tiket_weekend" <?= $kategori === 'tiket_weekend' ? 'selected' : ''; ?>>Tiket Weekend</option>
                <option value="tambahan" <?= $kategori === 'tambahan' ? 'selected' : ''; ?>>Layanan Tambahan</option>
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="1000" value="<?= htmlspecialchars((string) $harga); ?>" required>
        </div>

        <div class="form-group">
            <label for="satuan">Satuan</label>
            <input type="text" id="satuan" name="satuan" value="<?= htmlspecialchars($satuan); ?>" required>
        </div>

        <div class="form-group">
            <label for="is_active">Status Layanan</label>
            <select id="is_active" name="is_active" required>
                <option value="1" <?= $is_active === 1 ? 'selected' : ''; ?>>Aktif</option>
                <option value="0" <?= $is_active === 0 ? 'selected' : ''; ?>>Nonaktif</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
const formLayanan = document.getElementById('form-layanan');
formLayanan.addEventListener('submit', function (e) {
    const nama = document.getElementById('nama').value.trim();
    const kategori = document.getElementById('kategori').value;
    const harga = parseInt(document.getElementById('harga').value, 10);
    const satuan = document.getElementById('satuan').value.trim();

    if (nama === '' || kategori === '' || satuan === '' || isNaN(harga) || harga <= 0) {
        e.preventDefault();
        alert('Nama layanan, kategori, satuan wajib diisi dan harga harus lebih dari 0.');
    }
});
</script>

<?php include '../layout/footer_admin.php'; ?>
