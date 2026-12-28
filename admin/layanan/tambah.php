<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'Tambah Layanan';
$error = '';

$nama = '';
$kategori = '';
$harga = '';
$satuan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    $harga = (int) ($_POST['harga'] ?? 0);
    $satuan = trim($_POST['satuan'] ?? '');

    $kategori_valid = ['tiket_weekday', 'tiket_weekend', 'tambahan'];

    if ($nama === '' || $satuan === '' || !in_array($kategori, $kategori_valid, true) || $harga <= 0) {
        $error = 'Mohon lengkapi semua data dengan benar dan pastikan harga lebih dari 0.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO layanan (nama, kategori, harga, satuan, is_active) VALUES (?, ?, ?, ?, 1)");
        mysqli_stmt_bind_param($stmt, "ssis", $nama, $kategori, $harga, $satuan);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?pesan=ditambah");
            exit;
        }

        $error = 'Gagal menyimpan data layanan.';
        mysqli_stmt_close($stmt);
    }
}

include '../layout/header_admin.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Tambah Master Layanan</h2>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" id="form-layanan">
        <div class="form-group">
            <label for="nama">Nama Layanan</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nama); ?>" placeholder="Contoh: Sewa Kacamata Renang" required>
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
            <input type="number" id="harga" name="harga" min="1000" value="<?= htmlspecialchars((string) $harga); ?>" placeholder="Contoh: 15000" required>
        </div>

        <div class="form-group">
            <label for="satuan">Satuan</label>
            <input type="text" id="satuan" name="satuan" value="<?= htmlspecialchars($satuan); ?>" placeholder="Contoh: tiket, buah, unit" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Layanan</button>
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
