<?php
// admin/logout.php - Mengakhiri session petugas secara tuntas
session_start();

// 1. Kosongkan semua data session
$_SESSION = [];

// 2. Hapus cookie PHPSESSID di browser
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 42000,
        $p["path"],
        $p["domain"],
        $p["secure"],
        $p["httponly"]
    );
}

// 3. Hancurkan session di server
session_destroy();

header("Location: login.php?pesan=logout");
exit;