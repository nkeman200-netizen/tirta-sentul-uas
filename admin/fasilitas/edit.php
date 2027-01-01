<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM fasilitas WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$fasilitas = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$fasilitas) {
    header("Location: index.php");
    exit;
}

$page_title = 'Edit Fasilitas';
$error = '';

$nama = $fasilitas['nama'];
$deskripsi_singkat = $fasilitas['deskripsi_singkat'];
$deskripsi_detail = $fasilitas['deskripsi_detail'];
$gambar_lama = $fasilitas['gambar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi_singkat = trim($_POST['deskripsi_singkat'] ?? '');
    $deskripsi_detail = trim($_POST['deskripsi_detail'] ?? '');
    $path_db = $gambar_lama;

    if ($nama === '' || $deskripsi_singkat === '' || $deskripsi_detail === '') {
        $error = 'Semua kolom teks wajib diisi.';
    } elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] !== 0) {
            $error = 'Gagal mengunggah foto baru.';
        } else {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $ukuran_maks = 2 * 1024 * 1024;

            if (!in_array($ext, $allowed, true)) {
                $error = 'Format foto harus jpg, jpeg, png, atau webp.';
            } elseif ($_FILES['foto']['size'] > $ukuran_maks) {
                $error = 'Ukuran foto maksimal 2 MB.';
            } else {
                $folder_tujuan = '../../assets/images/fasilitas/';
                if (!is_dir($folder_tujuan)) {
                    mkdir($folder_tujuan, 0777, true);
                }

                $nama_file_baru = time() . '_' . rand(100, 999) . '.' . $ext;
                $tujuan = $folder_tujuan . $nama_file_baru;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
                    $path_db = 'assets/images/fasilitas/' . $nama_file_baru;
                } else {
                    $error = 'Gagal memindahkan file foto baru.';
                }
            }
        }
    }

    if ($error === '') {
        $stmt_update = mysqli_prepare($conn, "UPDATE fasilitas SET nama = ?, deskripsi_singkat = ?, deskripsi_detail = ?, gambar = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_update, "ssssi", $nama, $deskripsi_singkat, $deskripsi_detail, $path_db, $id);

        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);

            if ($path_db !== $gambar_lama && strpos($gambar_lama, 'assets/images/fasilitas/') === 0 && file_exists('../../' . $gambar_lama)) {
                unlink('../../' . $gambar_lama);
            }

            header("Location: index.php?pesan=diubah");
            exit;
        }

        $error = 'Gagal memperbarui data fasilitas.';
        mysqli_stmt_close($stmt_update);
    }
}

include '../layout/header_admin.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Edit Fasilitas</h2>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nama">Nama Fasilitas</label>
            <input type="text" id="nama" name="nama" maxlength="50" value="<?= htmlspecialchars($nama); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi_singkat">Deskripsi Singkat</label>
            <input type="text" id="deskripsi_singkat" name="deskripsi_singkat" maxlength="150" value="<?= htmlspecialchars($deskripsi_singkat); ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi_detail">Deskripsi Detail</label>
            <textarea id="deskripsi_detail" name="deskripsi_detail" rows="4" maxlength="255" required><?= htmlspecialchars($deskripsi_detail); ?></textarea>
        </div>

        <div class="form-group">
            <label>Foto Saat Ini</label>
            <img src="../../<?= htmlspecialchars($gambar_lama); ?>" alt="<?= htmlspecialchars($nama); ?>" class="thumb-fasilitas">
        </div>

        <div class="form-group">
            <label for="foto">Ganti Foto (Opsional — JPG, PNG, WEBP, Maks 2 MB)</label>
            <input type="file" id="foto" name="foto" accept="image/*">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer_admin.php'; ?>
