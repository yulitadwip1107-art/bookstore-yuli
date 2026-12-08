<?php
include "config/koneksi.php";

$data = mysqli_query(
    $conn,
    "SELECT buku.*, kategori.nama_kategori
    FROM buku
    INNER JOIN kategori
    ON buku.id_kategori = kategori.id_kategori
    ORDER BY buku.id_buku DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Katalog Buku | BookstoreYulita</title>

    <style>
        /* =========================
           WARNA & PENGATURAN DASAR
        ========================= */
        :root {
            --blue: #bde7ff;
            --blue-dark: #5aaddb;
            --blue-soft: #eaf7ff;
            --yellow: #ffe89a;
            --pink: #ffe0e8;
            --purple: #e9e1ff;
            --white: #ffffff;
            --text: #33465a;
            --muted: #718096;
            --shadow: 0 10px 30px rgba(86, 151, 190, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4faff;
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           NAVBAR
        ========================= */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: 18px 7%;
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #e5f2fb;
            box-shadow: 0 3px 18px rgba(70, 130, 170, 0.06);
        }

        .logo {
            color: #4599c9;
            font-size: 23px;
            font-weight: 800;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            list-style: none;
        }

        .nav-menu a {
            display: inline-block;
            padding: 9px 15px;
            border-radius: 25px;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
            transition: 0.25s ease;
        }

        .nav-menu a:hover {
            background: var(--blue-soft);
            color: #2588bd;
            transform: translateY(-2px);
        }

        .nav-menu li:nth-child(2) a {
            background: var(--blue);
            color: #285a78;
        }

        /* =========================
           HERO KATALOG
        ========================= */
        .catalog-hero {
            position: relative;
            overflow: hidden;
            margin: 32px auto 0;
            width: 86%;
            padding: 55px 35px;
            border-radius: 30px;
            text-align: center;
            background: linear-gradient(
                135deg,
                #c6ebff 0%,
                #e5f5ff 55%,
                #fff0b7 100%
            );
        }

        .hero-decoration {
            position: absolute;
            font-size: 45px;
            opacity: 0.65;
        }

        .decoration-left {
            top: 22px;
            left: 35px;
            transform: rotate(-15deg);
        }

        .decoration-right {
            right: 35px;
            bottom: 20px;
            transform: rotate(15deg);
        }

        .hero-tag {
            display: inline-block;
            margin-bottom: 13px;
            padding: 7px 16px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.8);
            color: #478bb2;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .catalog-hero h1 {
            margin-bottom: 12px;
            color: #2f6689;
            font-size: clamp(30px, 5vw, 46px);
            line-height: 1.2;
        }

        .catalog-hero p {
            max-width: 560px;
            margin: auto;
            color: #54748b;
            font-size: 16px;
        }

        /* =========================
           AREA KATALOG
        ========================= */
        .content-user {
            width: 86%;
            max-width: 1250px;
            margin: 45px auto 75px;
        }

        .section-heading {
            margin-bottom: 30px;
            text-align: center;
        }

        .section-heading .eyebrow {
            margin-bottom: 5px;
            color: #65a8d1;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            margin-bottom: 8px;
            color: #355b76;
            font-size: 29px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        /* =========================
           GRID BUKU
        ========================= */
        .book-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 25px;
        }

        .book-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 14px;
            overflow: hidden;
            border: 1px solid #e7f2fa;
            border-radius: 23px;
            background: var(--white);
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 35px rgba(86, 151, 190, 0.2);
        }

        /* Warna latar gambar bergantian */
        .book-image {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 235px;
            padding: 12px;
            overflow: hidden;
            border-radius: 17px;
            background: var(--blue-soft);
        }

        .book-card:nth-child(4n + 2) .book-image {
            background: #fff8dc;
        }

        .book-card:nth-child(4n + 3) .book-image {
            background: #fff0f4;
        }

        .book-card:nth-child(4n + 4) .book-image {
            background: #f1edff;
        }

        .book-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .book-card:hover .book-image img {
            transform: scale(1.04);
        }

        .book-info {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: flex-start;
            padding: 17px 5px 5px;
        }

        .category-badge {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 10px;
            padding: 5px 11px;
            overflow: hidden;
            border-radius: 20px;
            background: #e6f5ff;
            color: #4c91b8;
            font-size: 11px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .book-card:nth-child(4n + 2) .category-badge {
            background: #fff3bf;
            color: #98751b;
        }

        .book-card:nth-child(4n + 3) .category-badge {
            background: #ffe7ee;
            color: #b35d7b;
        }

        .book-card:nth-child(4n + 4) .category-badge {
            background: #eee8ff;
            color: #7966b5;
        }

        .book-card h3 {
            display: -webkit-box;
            width: 100%;
            min-height: 48px;
            margin-bottom: 8px;
            overflow: hidden;
            color: #344e65;
            font-size: 17px;
            line-height: 1.4;
            overflow-wrap: anywhere;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .book-author {
            margin-bottom: 13px;
            color: var(--muted);
            font-size: 13px;
        }

        .book-price {
            margin-top: auto;
            margin-bottom: 15px;
            color: #358fc0;
            font-size: 20px;
            font-weight: 800;
        }

        .book-price span {
            color: #88a2b4;
            font-size: 11px;
            font-weight: 500;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 11px 12px;
            border: none;
            border-radius: 13px;
            background: #bde7ff;
            color: #285b79;
            font-size: 13px;
            font-weight: 800;
            text-align: center;
            transition: 0.25s ease;
        }

        .btn:hover {
            background: #8bd2fa;
            box-shadow: 0 5px 14px rgba(91, 177, 223, 0.2);
        }

        /* =========================
           JIKA KATALOG KOSONG
        ========================= */
        .empty-catalog {
            grid-column: 1 / -1;
            padding: 45px 20px;
            border: 2px dashed #c8e7f8;
            border-radius: 22px;
            background: white;
            text-align: center;
        }

        .empty-catalog .empty-icon {
            margin-bottom: 10px;
            font-size: 42px;
        }

        .empty-catalog h3 {
            margin-bottom: 5px;
            color: #457da0;
        }

        .empty-catalog p {
            color: var(--muted);
            font-size: 14px;
        }

        /* =========================
           FOOTER
        ========================= */
        .site-footer {
            padding: 30px 20px;
            background: #e4f4ff;
            color: #66869b;
            text-align: center;
        }

        .footer-brand {
            margin-bottom: 5px;
            color: #438eb9;
            font-size: 20px;
            font-weight: 800;
        }

        .site-footer p {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .site-footer small {
            font-size: 12px;
        }

        /* =========================
           RESPONSIVE HP & TABLET
        ========================= */
        @media (max-width: 1000px) {
            .book-container {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
            }

            .catalog-hero,
            .content-user {
                width: 90%;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                justify-content: center;
                padding: 16px 5%;
            }

            .logo {
                font-size: 21px;
            }

            .nav-menu {
                justify-content: center;
                gap: 4px;
            }

            .nav-menu a {
                padding: 8px 10px;
                font-size: 13px;
            }

            .catalog-hero {
                margin-top: 20px;
                padding: 43px 20px;
                border-radius: 23px;
            }

            .decoration-left {
                top: 10px;
                left: 12px;
                font-size: 27px;
            }

            .decoration-right {
                right: 12px;
                bottom: 10px;
                font-size: 27px;
            }

            .catalog-hero p {
                font-size: 14px;
            }

            .content-user {
                margin-top: 32px;
                margin-bottom: 45px;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .book-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 13px;
            }

            .book-card {
                padding: 9px;
                border-radius: 17px;
            }

            .book-image {
                height: 175px;
                padding: 8px;
                border-radius: 12px;
            }

            .book-info {
                padding: 12px 3px 4px;
            }

            .book-card h3 {
                min-height: 42px;
                font-size: 14px;
            }

            .book-author {
                font-size: 12px;
            }

            .book-price {
                font-size: 17px;
            }

            .btn {
                padding: 10px 5px;
                font-size: 12px;
            }
        }

        @media (max-width: 360px) {
            .book-image {
                height: 145px;
            }

            .book-card h3 {
                font-size: 13px;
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
            <li>
                <a href="index.php">Home</a>
            </li>

            <li>
                <a href="katalog.php">Katalog</a>
            </li>

            <li>
                <a
                    href="Yulita_hosting    "
                    target="_blank"
                    rel="noopener noreferrer">
                    Portofolio
                </a>
            </li>

            <li>
                <a href="login.php">Login</a>
            </li>

            <li>
                <a href="register.php">Register</a>
            </li>
        </ul>
    </nav>


    <!-- HERO KATALOG -->
    <section class="catalog-hero">

        <span class="hero-decoration decoration-left">✦</span>
        <span class="hero-decoration decoration-right">✿</span>

        <span class="hero-tag">
            ✨ YOUR NEXT FAVORITE READ
        </span>

        <h1>
            Temukan Dunia<br>
            di Setiap Buku 📚
        </h1>

        <p>
            Dari cerita penuh imajinasi sampai ilmu baru,
            selalu ada bacaan spesial yang menunggumu.
        </p>

    </section>


    <!-- DAFTAR BUKU -->
    <main class="content-user">

        <div class="section-heading">
            <p class="eyebrow">LITTLE BOOKS, BIG DREAMS</p>

            <h2>Koleksi Pilihan Kita 💙</h2>

            <p>
                Pilih buku favoritmu dan mulai petualangan baru!
            </p>
        </div>

        <div class="book-container">

            <?php if ($data && mysqli_num_rows($data) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                    <article class="book-card">

                        <!-- GAMBAR BUKU -->
                        <div class="book-image">

                            <?php if (!empty($row['gambar'])) { ?>

                                <img
                                    src="images/buku/<?= htmlspecialchars($row['gambar'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?= htmlspecialchars($row['judul_buku'], ENT_QUOTES, 'UTF-8'); ?>"
                                    loading="lazy">

                            <?php } else { ?>

                                <img
                                    src="images/no-image.png"
                                    alt="Gambar buku tidak tersedia"
                                    loading="lazy">

                            <?php } ?>

                        </div>

                        <div class="book-info">

                            <!-- KATEGORI -->
                            <span class="category-badge">
                                <?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>

                            <!-- JUDUL -->
                            <h3>
                                <?= htmlspecialchars($row['judul_buku'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <!-- PENULIS -->
                            <p class="book-author">
                                ✍️
                                <?= htmlspecialchars($row['penulis'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <!-- HARGA -->
                            <div class="book-price">
                                Rp<?= number_format((float) $row['harga'], 0, ',', '.'); ?>
                                <span>/ buku</span>
                            </div>

                            <!-- TOMBOL BELI -->
                            <a href="login.php" class="btn">
                                Beli Buku ♡
                            </a>

                        </div>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <div class="empty-catalog">
                    <div class="empty-icon">📚</div>

                    <h3>Belum Ada Buku, Nih!</h3>

                    <p>
                        Koleksi buku akan muncul di sini setelah ditambahkan.
                    </p>
                </div>

            <?php } ?>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="site-footer">

        <div class="footer-brand">
            📚 BookstoreYulita
        </div>

        <p>
            Satu buku, banyak dunia. 💛
        </p>

        <small>
            © 2026 BookstoreYulita. Dibuat dengan ♥ untuk para pecinta buku.
        </small>

    </footer>

</body>
</html>