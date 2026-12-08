<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header("location:../login.php");
    exit;
}

$nama_user = $_SESSION['nama'] ?? 'Pembaca';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard User | CBI BOOKMART</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f9f6ef;
            color: #354c45;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .user-container {
            max-width: 1250px;
            margin: auto;
            padding: 38px 30px 50px;
        }

        .eyebrow {
            margin-bottom: 15px;
            color: #898e80;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2.5px;
        }

        /* BANNER SAMBUTAN */
        .welcome-banner {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            overflow: hidden;
            margin-bottom: 38px;
            padding: 38px;
            border-radius: 22px;
            background: #e3ece1;
        }

        .welcome-text {
            position: relative;
            z-index: 1;
            max-width: 600px;
        }

        .welcome-tag {
            display: inline-block;
            margin-bottom: 17px;
            padding: 8px 12px;
            border-radius: 8px;
            background: #fff;
            color: #607a62;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .welcome-banner h1 {
            margin: 0 0 15px;
            color: #354c45;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(30px, 4.5vw, 46px);
            font-weight: 500;
            line-height: 1.2;
            letter-spacing: -1px;
            overflow-wrap: anywhere;
        }

        .welcome-banner p {
            max-width: 480px;
            margin: 0;
            color: #687b6a;
            font-size: 13px;
            line-height: 1.9;
        }

        .welcome-art {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 155px;
            height: 155px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #f4e5a8;
            font-size: 68px;
        }

        .welcome-art::before {
            position: absolute;
            top: 5px;
            right: 3px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f9e3e5;
            content: "";
        }

        /* JUDUL BAGIAN */
        .section-heading {
            margin-bottom: 22px;
        }

        .section-heading h2 {
            margin: 0 0 8px;
            color: #354c45;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 27px;
            font-weight: 500;
        }

        .section-heading p {
            margin: 0;
            color: #898e80;
            font-size: 13px;
            line-height: 1.8;
        }

        /* MENU UTAMA */
        .user-card-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .user-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 0;
            padding: 25px;
            border: 1px solid #e8e2d8;
            border-radius: 17px;
            background: #fff;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(53, 76, 69, 0.08);
        }

        .user-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            margin-bottom: 23px;
            border-radius: 17px;
            background: #e1eef5;
            font-size: 29px;
        }

        .user-card:nth-child(2) .user-icon {
            background: #f9e3e5;
        }

        .user-card:nth-child(3) .user-icon {
            background: #e5e0f2;
        }

        .card-label {
            margin-bottom: 10px;
            color: #929184;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .user-card h3 {
            margin: 0 0 10px;
            color: #354c45;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 24px;
            font-weight: 500;
        }

        .user-card p {
            min-height: 43px;
            margin: 0 0 23px;
            color: #858c80;
            font-size: 12px;
            line-height: 1.8;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: auto;
            padding: 12px 16px;
            border-radius: 9px;
            background: #354c45;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.2s;
        }

        .btn:hover {
            background: #526e62;
        }

        .btn-arrow {
            font-size: 15px;
        }

        /* CATATAN PEMBACA */
        .reader-note {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-top: 30px;
            padding: 22px 24px;
            border-radius: 15px;
            background: #fff1c9;
        }

        .note-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 13px;
            background: #fff;
            font-size: 22px;
        }

        .reader-note strong {
            display: block;
            margin-bottom: 5px;
            color: #655b3e;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 17px;
            font-weight: 600;
        }

        .reader-note p {
            margin: 0;
            color: #817658;
            font-size: 12px;
            line-height: 1.8;
        }

        .page-footer {
            margin-top: 35px;
            color: #a19b8e;
            font-size: 11px;
            line-height: 1.8;
            text-align: center;
        }

        @media (max-width: 900px) {
            .user-card-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .user-card:last-child {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 600px) {
            .user-container {
                padding: 25px 15px 35px;
            }

            .welcome-banner {
                padding: 27px 22px;
            }

            .welcome-art {
                width: 75px;
                height: 75px;
                font-size: 35px;
            }

            .welcome-art::before {
                width: 17px;
                height: 17px;
            }

            .user-card-container {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .user-card:last-child {
                grid-column: auto;
            }

            .user-card {
                padding: 22px;
            }

            .user-card p {
                min-height: auto;
            }

            .reader-note {
                align-items: flex-start;
                padding: 18px;
            }
        }

        @media (max-width: 380px) {
            .welcome-art {
                display: none;
            }
        }
    </style>
</head>

<body>

    <?php include "../template/navbar.php"; ?>

    <main class="user-container">

        <div class="eyebrow">
            CBI BOOKMART · YOUR READING CORNER
        </div>

        <section class="welcome-banner">
            <div class="welcome-text">
                <div class="welcome-tag">
                    ✦ SELAMAT DATANG, PEMBACA
                </div>

                <h1>
                    Halo, <?= htmlspecialchars($nama_user); ?>! 👋
                </h1>

                <p>
                    Senang melihatmu kembali di CBI BOOKMART.
                    Temukan cerita baru, jelajahi dunia melalui buku,
                    dan pilih bacaan yang menemani harimu.
                </p>
            </div>

            <div class="welcome-art">📚</div>
        </section>

        <section>
            <div class="section-heading">
                <h2>Mau membaca apa hari ini?</h2>
                <p>
                    Semua yang kamu butuhkan untuk perjalanan membaca
                    ada di sini.
                </p>
            </div>

            <div class="user-card-container">

                <article class="user-card">
                    <div class="user-icon">📖</div>

                    <div class="card-label">JELAJAHI KOLEKSI</div>

                    <h3>Katalog Buku</h3>

                    <p>
                        Temukan bacaan baru, jelajahi koleksi,
                        dan pilih buku favoritmu.
                    </p>

                    <a href="katalog.php" class="btn">
                        Lihat Buku <span class="btn-arrow">↗</span>
                    </a>
                </article>

                <article class="user-card">
                    <div class="user-icon">🛍️</div>

                    <div class="card-label">PILIHANMU</div>

                    <h3>Keranjang</h3>

                    <p>
                        Periksa buku pilihanmu sebelum melanjutkan
                        ke proses pembelian.
                    </p>

                    <a href="keranjang.php" class="btn">
                        Lihat Keranjang <span class="btn-arrow">↗</span>
                    </a>
                </article>

                <article class="user-card">
                    <div class="user-icon">📦</div>

                    <div class="card-label">PERJALANAN PESANAN</div>

                    <h3>Pesanan Saya</h3>

                    <p>
                        Lihat riwayat pembelian dan periksa
                        perkembangan pesananmu.
                    </p>

                    <a href="pesanan.php" class="btn">
                        Lihat Pesanan <span class="btn-arrow">↗</span>
                    </a>
                </article>

            </div>
        </section>

        <aside class="reader-note">
            <div class="note-icon">🌼</div>

            <div>
                <strong>Satu buku, banyak cerita.</strong>
                <p>
                    Luangkan waktu untuk membaca sesuatu yang kamu sukai.
                    Petualangan berikutnya mungkin dimulai dari satu halaman.
                </p>
            </div>
        </aside>

        <footer class="page-footer">
            CBI BOOKMART · Temukan buku, temukan duniamu.
        </footer>

    </main>

</body>
</html>