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

            <!-- pesan error validasi JS -->
            <div id="login-alert" class="alert-error"></div>

            <!-- novalidate dipakai agar validasi kosong ditangani oleh JavaScript -->
            <form method="POST" id="form-login" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password">
                </div>

                <button type="submit" class="btn-login">Masuk</button>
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