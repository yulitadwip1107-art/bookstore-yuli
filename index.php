<?php
session_start();
include "config/koneksi.php";

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookstoreYulita | Home</title>

    <style>
        /* =========================
           PALET WARNA BOOKSTORE
        ========================= */
        :root {
            --baby-blue: #bde7ff;
            --blue-dark: #438fbd;
            --blue-soft: #eaf7ff;
            --butter: #ffe89a;
            --pink: #ffe4ec;
            --lavender: #ece5ff;
            --white: #ffffff;
            --text: #344c60;
            --muted: #74899a;
            --shadow: 0 12px 35px rgba(79, 145, 183, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f7fbff;
            color: var(--text);
            line-height: 1.7;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           NAVBAR
        ========================= */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            padding: 18px 7%;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #e4f2fb;
            box-shadow: 0 4px 18px rgba(70, 130, 170, 0.06);
            position: relative;
            z-index: 5;
        }

        .logo {
            color: #438fbd;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            list-style: none;
        }

        .nav-menu a {
            display: inline-block;
            padding: 9px 13px;
            border-radius: 25px;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            transition: 0.25s ease;
        }

        .nav-menu a:hover {
            background: var(--blue-soft);
            color: var(--blue-dark);
            transform: translateY(-2px);
        }

        .nav-menu li:first-child a {
            background: var(--baby-blue);
            color: #285a78;
        }

        /* =========================
           HERO / BANNER
        ========================= */
        .hero {
            position: relative;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 30px;
            width: 86%;
            max-width: 1300px;
            min-height: 450px;
            margin: 35px auto 0;
            padding: 55px 7%;
            overflow: hidden;
            border-radius: 32px;
            background: linear-gradient(
                120deg,
                #c4eaff 0%,
                #e5f5ff 53%,
                #fff0b8 100%
            );
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-block;
            margin-bottom: 20px;
            padding: 8px 15px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.75);
            color: #438bb4;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .hero-content h1 {
            margin-bottom: 20px;
            color: #315f7c;
            font-size: clamp(38px, 5vw, 60px);
            line-height: 1.12;
            letter-spacing: -1.8px;
        }

        .hero-description {
            max-width: 460px;
            margin-bottom: 27px;
            color: #58768b;
            font-size: 15px;
            line-height: 1.9;
        }

        .btn {
            display: inline-block;
            padding: 13px 23px;
            border: none;
            border-radius: 14px;
            background: #5baedb;
            color: white;
            font-size: 14px;
            font-weight: 800;
            box-shadow: 0 7px 18px rgba(66, 152, 199, 0.2);
            transition: 0.25s ease;
        }

        .btn:hover {
            background: #378fc2;
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(66, 152, 199, 0.25);
        }

        /* =========================
           ILUSTRASI BUKU
        ========================= */
        .hero-art {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 320px;
        }

        .sun-shape {
            position: absolute;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: var(--butter);
            box-shadow: 0 0 0 18px rgba(255, 255, 255, 0.2);
        }

        .book-stack {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            transform: rotate(-5deg);
        }

        .book {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 215px;
            height: 65px;
            margin: -3px 0;
            border: 3px solid rgba(255, 255, 255, 0.85);
            border-radius: 9px 15px 15px 9px;
            box-shadow: 0 7px 12px rgba(67, 100, 125, 0.12);
            font-size: 13px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .book-one {
            background: #ffceda;
            color: #9d5570;
            transform: rotate(5deg);
        }

        .book-two {
            width: 235px;
            height: 72px;
            background: #a8dcf8;
            color: #fff;
            font-size: 27px;
            transform: rotate(-3deg);
        }

        .book-three {
            background: #bde8ca;
            color: #427b5a;
            transform: rotate(4deg);
        }

        .floating-star {
            position: absolute;
            z-index: 3;
            color: #fff;
            font-size: 35px;
            text-shadow: 0 3px 10px rgba(90, 160, 200, 0.2);
        }

        .star-one {
            top: 25px;
            left: 10%;
        }

        .star-two {
            top: 55px;
            right: 6%;
            color: #e7b94c;
            font-size: 45px;
        }

        .star-three {
            bottom: 25px;
            left: 18%;
            color: #f5a8c0;
        }

        /* =========================
           SECTION KATEGORI
        ========================= */
        .content-user {
            width: 86%;
            max-width: 1300px;
            margin: 75px auto;
        }

        .section-heading {
            margin-bottom: 35px;
            text-align: center;
        }

        .section-eyebrow {
            margin-bottom: 7px;
            color: #65a8d1;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .section-heading h1 {
            margin-bottom: 8px;
            color: #345d78;
            font-size: clamp(28px, 4vw, 36px);
            line-height: 1.3;
        }

        .section-heading > p:last-child {
            color: var(--muted);
            font-size: 14px;
        }

        /* =========================
           KARTU KATEGORI
        ========================= */
        .category-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .category-card {
            position: relative;
            padding: 28px 23px;
            overflow: hidden;
            border: 1px solid #e6f2fa;
            border-radius: 23px;
            background: white;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .category-card::after {
            position: absolute;
            right: -25px;
            bottom: -32px;
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: #eaf7ff;
            content: "";
            opacity: 0.85;
        }

        .category-card:nth-child(3n + 2)::after {
            background: #fff4c9;
        }

        .category-card:nth-child(3n + 3)::after {
            background: #ffeaf0;
        }

        .category-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(79, 145, 183, 0.18);
        }

        .category-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            margin-bottom: 17px;
            border-radius: 19px;
            background: var(--blue-soft);
            font-size: 29px;
        }

        .category-card:nth-child(3n + 2) .category-icon {
            background: #fff4c9;
        }

        .category-card:nth-child(3n + 3) .category-icon {
            background: var(--pink);
        }

        .category-card h2 {
            position: relative;
            z-index: 1;
            margin-bottom: 8px;
            color: #365b76;
            font-size: 19px;
            overflow-wrap: anywhere;
        }

        .category-card p {
            position: relative;
            z-index: 1;
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .category-link {
            position: relative;
            z-index: 1;
            display: inline-block;
            color: #428fbd;
            font-size: 13px;
            font-weight: 800;
            transition: 0.2s ease;
        }

        .category-link:hover {
            color: #24658f;
            transform: translateX(4px);
        }

        /* =========================
           AJAKAN LIHAT KATALOG
        ========================= */
        .catalog-cta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-top: 55px;
            padding: 35px 38px;
            border: 1px solid #f5e7a9;
            border-radius: 25px;
            background: linear-gradient(
                115deg,
                #fff2bd,
                #fff9e7 60%,
                #e4f5ff
            );
        }

        .catalog-cta .section-eyebrow {
            color: #a78a37;
        }

        .catalog-cta h2 {
            margin-bottom: 7px;
            color: #5b6070;
            font-size: clamp(21px, 3vw, 29px);
            line-height: 1.4;
        }

        .catalog-cta p:last-child {
            color: #7f8792;
            font-size: 14px;
        }

        .catalog-cta .btn {
            flex-shrink: 0;
            background: #edc95e;
            color: #66501d;
            box-shadow: 0 7px 18px rgba(193, 158, 60, 0.16);
        }

        .catalog-cta .btn:hover {
            background: #e4b938;
        }

        /* =========================
           FOOTER
        ========================= */
        .site-footer {
            padding: 35px 20px;
            background: #e5f5ff;
            color: #6d879a;
            text-align: center;
        }

        .footer-brand {
            margin-bottom: 5px;
            color: #438fbd;
            font-size: 22px;
            font-weight: 900;
        }

        .site-footer p {
            margin-bottom: 12px;
            font-size: 14px;
        }

        .site-footer small {
            font-size: 12px;
        }

        /* =========================
           RESPONSIVE TABLET
        ========================= */
        @media (max-width: 950px) {
            .hero {
                width: 90%;
                padding: 45px 5%;
                gap: 15px;
            }

            .content-user {
                width: 90%;
            }

            .category-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sun-shape {
                width: 190px;
                height: 190px;
            }

            .book {
                width: 175px;
                height: 58px;
            }

            .book-two {
                width: 195px;
                height: 65px;
            }
        }

        /* =========================
           RESPONSIVE HP
        ========================= */
        @media (max-width: 650px) {
            .navbar {
                justify-content: center;
                padding: 16px 5%;
            }

            .logo {
                font-size: 22px;
            }

            .nav-menu {
                justify-content: center;
                gap: 3px;
            }

            .nav-menu a {
                padding: 8px 10px;
                font-size: 12px;
            }

            .hero {
                grid-template-columns: 1fr;
                width: 92%;
                margin-top: 20px;
                padding: 38px 23px 25px;
                border-radius: 25px;
                text-align: center;
            }

            .hero-label {
                font-size: 9px;
                letter-spacing: 1px;
            }

            .hero-content h1 {
                font-size: 40px;
                letter-spacing: -1px;
            }

            .hero-description {
                margin-right: auto;
                margin-left: auto;
                font-size: 14px;
            }

            .hero-art {
                min-height: 250px;
                margin-top: 0;
            }

            .sun-shape {
                width: 180px;
                height: 180px;
            }

            .book {
                width: 180px;
                height: 55px;
            }

            .book-two {
                width: 200px;
                height: 63px;
            }

            .star-one {
                top: 10px;
                left: 9%;
            }

            .star-two {
                top: 20px;
                right: 8%;
            }

            .content-user {
                width: 90%;
                margin: 50px auto;
            }

            .section-heading {
                margin-bottom: 25px;
            }

            .category-container {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .category-card {
                padding: 23px;
            }

            .catalog-cta {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 35px;
                padding: 27px 22px;
            }

            .catalog-cta .btn {
                width: 100%;
                text-align: center;
            }

            .site-footer {
                padding: 28px 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            📚 BookstoreYulita
        </div>

        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="katalog.php">Katalog</a></li>

            <li>
                <a
                    href="https://yulitadwip1107-art.github.io/Yulita-portofolio/"
                    target="_blank"
                    rel="noopener noreferrer">
                    Portofolio
                </a>
            </li>

            <?php if (isset($_SESSION['role'])) { ?>

                <?php if ($_SESSION['role'] == "admin") { ?>
                    <li><a href="admin/index.php">Dashboard</a></li>
                <?php } else { ?>
                    <li><a href="user/index.php">Dashboard</a></li>
                <?php } ?>

                <li><a href="logout.php">Logout</a></li>

            <?php } else { ?>

                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>

            <?php } ?>
        </ul>

    </nav>


    <!-- HERO / BANNER HOME -->
    <section class="hero">

        <div class="hero-content">

            <p class="hero-label">
                ✨ SELAMAT DATANG DI BOOKSTOREYULITA
            </p>

            <h1>
                Satu buku,<br>
                banyak dunia.
            </h1>

            <p class="hero-description">
                Temukan bacaan pilihan untuk menemani waktu belajar,
                beristirahat, dan berimajinasi. Yuk, temukan cerita
                yang bikin harimu lebih berwarna!
            </p>

            <a href="katalog.php" class="btn">
                Jelajahi Katalog →
            </a>

        </div>

        <div class="hero-art">

            <div class="sun-shape"></div>

            <div class="book-stack">
                <div class="book book-one">IMAJINASI</div>
                <div class="book book-two">✨</div>
                <div class="book book-three">CERITA</div>
            </div>

            <span class="floating-star star-one">✦</span>
            <span class="floating-star star-two">✧</span>
            <span class="floating-star star-three">✦</span>

        </div>

    </section>


    <!-- KATEGORI BUKU -->
    <main class="content-user">

        <div class="section-heading">

            <p class="section-eyebrow">
                JELAJAHI KOLEKSI
            </p>

            <h1>Kategori Buku 📚</h1>

            <p>
                Setiap kategori punya cerita dan petualangannya sendiri.
            </p>

        </div>

        <div class="category-container">

            <?php if ($kategori && mysqli_num_rows($kategori) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>

                    <article class="category-card">

                        <div class="category-icon">
                            📖
                        </div>

                        <h2>
                            <?= htmlspecialchars(
                                $row['nama_kategori'],
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>
                        </h2>

                        <p>
                            Temukan berbagai koleksi buku menarik
                            dalam kategori ini dan pilih bacaan favoritmu.
                        </p>

                        <a href="katalog.php" class="category-link">
                            Lihat Buku →
                        </a>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <article class="category-card">

                    <div class="category-icon">📚</div>

                    <h2>Kategori Segera Hadir!</h2>

                    <p>
                        Koleksi kategori buku akan ditampilkan di sini
                        setelah tersedia.
                    </p>

                    <a href="katalog.php" class="category-link">
                        Jelajahi Katalog →
                    </a>

                </article>

            <?php } ?>

        </div>


        <!-- AJAKAN MELIHAT KATALOG -->
        <section class="catalog-cta">

            <div>
                <p class="section-eyebrow">
                    TEMUKAN BACAAN FAVORITMU
                </p>

                <h2>
                    Cerita berikutnya menunggumu. 💛
                </h2>

                <p>
                    Satu klik lagi untuk menemukan buku kesukaanmu.
                </p>
            </div>

            <a href="katalog.php" class="btn">
                Lihat Semua Buku →
            </a>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="site-footer">

        <div class="footer-brand">
            📚 BookstoreYulita
        </div>

        <p>
            Temukan cerita, buka dunia baru. 🩵
        </p>

        <small>
            © 2026 BookstoreYulita. Dibuat dengan ♥ untuk para pecinta buku.
        </small>

    </footer>

</body>
</html>