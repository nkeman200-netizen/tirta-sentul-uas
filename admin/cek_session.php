<?php
// admin/cek_session.php - Penjaga halaman admin: petugas wajib sudah login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION["id_user"])) {
    // Menyesuaikan otomatis antara subfolder /sentul-uas/ (XAMPP) atau root domain (Laragon)
    $base_admin = (strpos($_SERVER["SCRIPT_NAME"], "/sentul-uas/") === 0) ? "/sentul-uas/admin" : "/admin";
    header("Location: " . $base_admin . "/login.php?status=harus_login");
    exit;
}