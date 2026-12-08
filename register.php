<?php
include "config/koneksi.php";

$pesan = "";

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    $alamat = trim($_POST['alamat']);

    if (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi_password) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        $cek = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "Email sudah terdaftar. Gunakan email lain.";
        } else {
            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users
                (nama, email, password, alamat, role)
                VALUES (?, ?, ?, ?, 'user')"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $nama,
                $email,
                $hash,
                $alamat
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($cek);

                echo "<script>
                    alert('Registrasi berhasil! Silakan login.');
                    window.location='login.php';
                </script>";
                exit;
            } else {
                $pesan = "Registrasi gagal. Silakan coba lagi.";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun | CBI BOOKMART</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body.register-page {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #e8f7ff, #c5eafa);
            color: #263b4b;
        }

        .register-page *,
        .register-page *::before,
        .register-page *::after {
            box-sizing: border-box;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 18px;
            position: relative;
            overflow: hidden;
        }

        .register-container::before,
        .register-container::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.32);
            pointer-events: none;
        }

        .register-container::before {
            width: 240px;
            height: 240px;
            top: -100px;
            left: -80px;
        }

        .register-container::after {
            width: 300px;
            height: 300px;
            bottom: -150px;
            right: -100px;
        }

        .register-card {
            width: 100%;
            max-width: 430px;
            background: rgba(255, 255, 255, 0.96);
            padding: 32px 35px;
            border-radius: 24px;
            box-shadow: 0 18px 50px rgba(42, 105, 137, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.9);
            position: relative;
            z-index: 1;
        }

        .register-logo {
            width: 62px;
            height: 62px;
            margin: 0 auto 12px;
            border-radius: 20px;
            background: #e1f4ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .register-header {
            text-align: center;
        }

        .register-header h1 {
            font-size: 23px;
            margin: 0;
            color: #263f51;
            letter-spacing: 0.5px;
        }

        .tagline {
            margin: 7px 0 18px;
            font-size: 12px;
            color: #788a97;
        }

        .register-divider {
            height: 1px;
            background: #dcebf3;
            margin-bottom: 22px;
        }

        .register-header h2 {
            font-size: 21px;
            margin: 0 0 8px;
            color: #294e65;
        }

        .subtitle {
            font-size: 13px;
            line-height: 1.6;
            color: #71818d;
            margin: 0 0 23px;
        }

        .input-group {
            margin-bottom: 17px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #354c5b;
        }

        .input-group input,
        .input-group textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d7e5ed;
            border-radius: 11px;
            background: #f7fbfe;
            font: inherit;
            font-size: 14px;
            color: #263b4b;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-group textarea {
            resize: vertical;
            min-height: 85px;
        }

        .input-group input:focus,
        .input-group textarea:focus {
            outline: none;
            border-color: #54a9d1;
            box-shadow: 0 0 0 3px rgba(84, 169, 209, 0.15);
            background: #fff;
        }

        .btn-register {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(100deg, #51b4dc, #2588b6);
            color: white;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(37, 136, 182, 0.2);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 17px rgba(37, 136, 182, 0.27);
        }

        .login-link {
            margin-top: 21px;
            text-align: center;
            font-size: 12px;
            color: #75838d;
        }

        .login-link a {
            color: #287fa7;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .register-footer {
            text-align: center;
            margin-top: 26px;
            font-size: 11px;
            color: #9aabb5;
        }

        .register-message {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 10px;
            background: #fff3d5;
            color: #805b17;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 27px 22px;
                border-radius: 20px;
            }

            .register-header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body class="register-page">

    <div class="register-container">
        <div class="register-card">

            <div class="register-logo">📘</div>

            <div class="register-header">
                <h1>CBI BOOKMART</h1>
                <p class="tagline">
                    Buku hari ini, cerita untuk nanti
                </p>

                <div class="register-divider"></div>

                <h2>Daftar Akun Baru</h2>
                <p class="subtitle">
                    Buat akun untuk mulai berbelanja
                    buku favorit Anda.
                </p>
            </div>

            <?php if ($pesan != ""): ?>
                <div class="register-message">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="input-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required>
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email kamu"
                        autocomplete="email"
                        required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required>
                </div>

                <div class="input-group">
                    <label for="konfirmasi_password">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        placeholder="Masukkan ulang password"
                        minlength="8"
                        autocomplete="new-password"
                        required>
                </div>

                <div class="input-group">
                    <label for="alamat">Alamat Lengkap</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat lengkap"
                        rows="3"
                        autocomplete="street-address"
                        required></textarea>
                </div>

                <button
                    type="submit"
                    class="btn-register"
                    name="register">
                    DAFTAR SEKARANG <span>→</span>
                </button>

                <div class="login-link">
                    Sudah punya akun?
                    <a href="login.php">Login di sini</a>
                </div>

            </form>

            <div class="register-footer">
                ✦ Temukan cerita favoritmu ✦
            </div>

        </div>
    </div>

</body>
</html>