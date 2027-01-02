<?php
require_once 'cek_session.php';
require_once '../config/koneksi.php';

$page_title = 'Pengaturan Situs';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jadwal_operasional = trim($_POST['jadwal_operasional'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_wa = preg_replace('/[^0-9]/', '', trim($_POST['no_wa'] ?? ''));
    if (substr($no_wa, 0, 1) === '0') {
        $no_wa = '62' . substr($no_wa, 1);
    }
    $link_maps = trim($_POST['link_maps'] ?? '');

    if ($jadwal_operasional === '' || $alamat === '' || $no_wa === '' || $link_maps === '') {
        $error = 'Semua kolom pengaturan wajib diisi dengan benar.';
    } else {
        $stmt_update = mysqli_prepare($conn, "UPDATE pengaturan SET jadwal_operasional = ?, alamat = ?, no_wa = ?, link_maps = ? WHERE id = 1");
        mysqli_stmt_bind_param($stmt_update, "ssss", $jadwal_operasional, $alamat, $no_wa, $link_maps);

        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            header("Location: pengaturan.php?pesan=disimpan");
            exit;
        }

        $error = 'Gagal menyimpan pengaturan situs.';
        mysqli_stmt_close($stmt_update);
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM pengaturan WHERE id = 1");
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pengaturan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

include 'layout/header_admin.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Pengaturan Informasi Situs</h2>
    </div>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'disimpan'): ?>
        <div class="alert alert-success">Pengaturan situs berhasil diperbarui dan langsung tampil di halaman publik.</div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="jadwal_operasional">Jadwal Operasional</label>
            <input type="text" id="jadwal_operasional" name="jadwal_operasional" maxlength="150"
                   value="<?= htmlspecialchars($pengaturan['jadwal_operasional']); ?>" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Lengkap</label>
            <textarea id="alamat" name="alamat" rows="3" maxlength="255" required><?= htmlspecialchars($pengaturan['alamat']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="no_wa">Nomor WhatsApp</label>
            <input type="text" id="no_wa" name="no_wa" maxlength="30"
                   value="<?= htmlspecialchars($pengaturan['no_wa']); ?>" required>
            <small class="form-hint">Gunakan format kode negara (contoh: 6285326125864) agar link WhatsApp aktif.</small>
        </div>

        <div class="form-group">
            <label for="link_maps">Link Google Maps</label>
            <input type="url" id="link_maps" name="link_maps" maxlength="255"
                   value="<?= htmlspecialchars($pengaturan['link_maps']); ?>" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>

<?php include 'layout/footer_admin.php'; ?>
