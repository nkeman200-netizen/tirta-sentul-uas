<?php
require_once '../cek_session.php';
require_once '../../config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM detail_transaksi WHERE id_layanan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ((int) $data['total'] > 0) {
    header("Location: index.php?error=dipakai");
    exit;
}

$stmt_hapus = mysqli_prepare($conn, "DELETE FROM layanan WHERE id = ?");
mysqli_stmt_bind_param($stmt_hapus, "i", $id);
mysqli_stmt_execute($stmt_hapus);
mysqli_stmt_close($stmt_hapus);

header("Location: index.php?pesan=dihapus");
exit;
