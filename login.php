<?php
session_start();
require_once "config/koneksi.php";

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Cari user berdasarkan email dengan prepared statement
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM users WHERE email = ? LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    // Mendukung password lama berbentuk teks biasa
    // dan password yang disimpan dengan password_hash()
    $validPassword = false;

    if ($user) {
        $storedPassword = (string) $user['password'];

        $validPassword =
            password_verify($password, $storedPassword) ||
            hash_equals($storedPassword, $password);
    }

    if ($user && $validPassword) {
        session_regenerate_id(true);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === "admin") {
            header("Location: admin/index.php");
        } else {
            header("Location: user/index.php");
        }
        exit;
    } else {
        $error = "Email atau password salah. Silakan coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CBI Bookstore</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="decoration decoration-one"></div>
<div class="decoration decoration-two"></div>

<main class="login-container">
    <section class="login-card">

        <div class="logo">📘</div>

        <div class="login-header">
            <h1>CBI <span>BOOKSTORE</span></h1>
            <p class="tagline">Buku hari ini, cerita untuk nanti</p>

            <div class="divider">
                <span></span><span></span>
            </div>

            <h2>Selamat Datang Kembali!</h2>
            <p>Login untuk melanjutkan belanja buku</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="error-message" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email kamu"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password kamu"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn-login" name="login">
                LOGIN <span>→</span>
            </button>

            <div class="register-link">
                Belum punya akun?
                <a href="register.php">Daftar sekarang</a>
            </div>
        </form>

        <div class="card-footer">
            ✦ Temukan cerita favoritmu ✦
        </div>

    </section>
</main>

</body>
</html>