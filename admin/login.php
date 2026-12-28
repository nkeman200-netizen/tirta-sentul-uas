<?php
// admin/login.php - Form & proses login petugas
session_start();

// Jika sudah login, langsung ke halaman dashboard
if (isset($_SESSION["id_user"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "../config/koneksi.php";

// Proses login saat tombol Masuk dikirim lewat POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    // Ambil input (password tidak di-trim)
    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($username === "" || $password === "") {
        $_SESSION["login_error"] = "Username dan password wajib diisi.";
        header("Location: login.php");
        exit;
    }

    // Cari pengguna berdasarkan username dengan prepared statement
    $sql = "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    $user = null;

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil); // null bila username tidak ada
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);

    // Periksa password dengan password_verify()
    if ($user && password_verify($password, $user["password"])) {
        // Ganti ID session agar ID sebelum login tidak bisa dipakai lagi
        session_regenerate_id(true);

        $_SESSION["id_user"]      = (int) $user["id"];
        $_SESSION["username"]     = $user["username"];
        $_SESSION["nama_lengkap"] = $user["nama_lengkap"];

        header("Location: dashboard.php");
        exit;
    }

    // Gagal: pesan sengaja dibuat umum
    $_SESSION["login_error"] = "Username atau password salah.";
    header("Location: login.php");
    exit;
}

// Pesan kesalahan dari proses login (hanya tampil sekali)
$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);
$pesan  = isset($_GET["pesan"]) ? $_GET["pesan"] : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - Tirta Sentul</title>

    <!-- Memanggil CSS global admin & CSS -->
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="assets/job2.css">
</head>
<body>

    <div class="login-page">
        <div class="login-card">
            <div class="login-header">
                <h1>Tirta Sentul</h1>
                <p>Portal Login Petugas Admin</p>
            </div>

            <!-- pesan error validasi JS / autentikasi PHP -->
                    <?php if ($error !== "") { ?>
            <div id="login-alert" class="alert-error" style="display: block;">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php } elseif ($status === "harus_login") { ?>
                <div id="login-alert" class="alert-error" style="display: block;">
                    Silakan login terlebih dahulu.
                </div>
            <?php } elseif ($pesan === "logout") { ?>
                <div class="alert-success">
                    Anda berhasil logout.
                </div>
                <div id="login-alert" class="alert-error"></div>
            <?php } else { ?>
                <div id="login-alert" class="alert-error"></div>
            <?php } ?>

            <!-- novalidate dipakai agar validasi kosong ditangani oleh JavaScript -->
            <form method="POST" id="form-login" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        maxlength="50"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        maxlength="100"
                        placeholder="Masukkan password"
                        autocomplete="current-password">
                </div>

                <button type="submit" name="login" class="btn-login">Masuk</button>
            </form>
        </div>
    </div>

    <script>
        const formLogin = document.getElementById('form-login');
        const inputUsername = document.getElementById('username');
        const inputPassword = document.getElementById('password');
        const alertBox = document.getElementById('login-alert');

        formLogin.addEventListener('submit', function (e) {
            const username = inputUsername.value.trim();
            const password = inputPassword.value.trim();

            if (username === '' || password === '') {
                e.preventDefault(); // Mencegah form terkirim & halaman reload

                alertBox.textContent = 'Username dan password wajib diisi!';
                alertBox.style.display = 'block';

                // Arahkan kursor ke input yang masih kosong
                if (username === '') {
                    inputUsername.focus();
                } else {
                    inputPassword.focus();
                }
            }
        });
    </script>
</body>
</html>