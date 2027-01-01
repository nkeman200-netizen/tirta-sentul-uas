<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$page_title = 'Tambah Fasilitas';
$error = '';

$nama = '';
$deskripsi_singkat = '';
$deskripsi_detail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi_singkat = trim($_POST['deskripsi_singkat'] ?? '');
    $deskripsi_detail = trim($_POST['deskripsi_detail'] ?? '');

    if ($nama === '' || $deskripsi_singkat === '' || $deskripsi_detail === '') {
        $error = 'Semua kolom teks wajib diisi.';
    } elseif (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== 0) {
        $error = 'Foto fasilitas wajib diunggah.';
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

                $stmt = mysqli_prepare($conn, "INSERT INTO fasilitas (nama, deskripsi_singkat, deskripsi_detail, gambar) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $nama, $deskripsi_singkat, $deskripsi_detail, $path_db);

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    header("Location: index.php?pesan=ditambah");
                    exit;
                }

                $error = 'Gagal menyimpan data fasilitas.';
                mysqli_stmt_close($stmt);
            } else {
                $error = 'Gagal memindahkan file foto yang diunggah.';
            }
        }
    }
}

include '../layout/header_admin.php';
?>

<div class="card form-card">
    <div class="card-header">
        <h2>Tambah Fasilitas</h2>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nama">Nama Fasilitas</label>
            <input type="text" id="nama" name="nama" maxlength="50" value="<?= htmlspecialchars($nama); ?>" placeholder="Contoh: Kolam Anak Ember Tumpah" required>
        </div>

        <div class="form-group">
            <label for="deskripsi_singkat">Deskripsi Singkat</label>
            <input type="text" id="deskripsi_singkat" name="deskripsi_singkat" maxlength="150" value="<?= htmlspecialchars($deskripsi_singkat); ?>" placeholder="Ringkasan untuk kartu fasilitas" required>
        </div>

        <div class="form-group">
            <label for="deskripsi_detail">Deskripsi Detail</label>
            <textarea id="deskripsi_detail" name="deskripsi_detail" rows="4" maxlength="255" placeholder="Penjelasan lengkap saat tombol Detail Fasilitas diklik" required><?= htmlspecialchars($deskripsi_detail); ?></textarea>
        </div>

        <div class="form-group">
            <label for="foto">Foto Fasilitas (JPG, PNG, WEBP — Maks 2 MB)</label>
            <input type="file" id="foto" name="foto" accept="image/*" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan Fasilitas</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php include '../layout/footer_admin.php'; ?>
