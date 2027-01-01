<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT gambar FROM fasilitas WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$fasilitas = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($fasilitas) {
    $gambar = $fasilitas['gambar'];
    if (strpos($gambar, 'assets/images/fasilitas/') === 0 && file_exists('../../' . $gambar)) {
        unlink('../../' . $gambar);
    }

    $stmt_hapus = mysqli_prepare($conn, "DELETE FROM fasilitas WHERE id = ?");
    mysqli_stmt_bind_param($stmt_hapus, "i", $id);
    mysqli_stmt_execute($stmt_hapus);
    mysqli_stmt_close($stmt_hapus);
}

header("Location: index.php?pesan=dihapus");
exit;
