<?php
session_start();

include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header("location:../login.php");
    exit;
}

$keyword = trim($_GET['keyword'] ?? '');

// Query katalog dan pencarian buku
if ($keyword !== '') {
    $keyword_sql = mysqli_real_escape_string($conn, $keyword);

    $query = "SELECT buku.*, kategori.nama_kategori
              FROM buku
              INNER JOIN kategori
              ON buku.id_kategori = kategori.id_kategori
              WHERE buku.judul_buku LIKE '%$keyword_sql%'
              ORDER BY buku.id_buku DESC";
} else {
    $query = "SELECT buku.*, kategori.nama_kategori
              FROM buku
              INNER JOIN kategori
              ON buku.id_kategori = kategori.id_kategori
              ORDER BY buku.id_buku DESC";
}

$data = mysqli_query($conn, $query);

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | BookstoreYulita</title>
    <link rel="stylesheet" href="../css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f9fd;
            color: #354c45;
            font-family: Arial, sans-serif;
        }

        .catalog-page {
            max-width: 1250px;
            width: calc(100% - 48px);
            margin: 0 auto;
            padding: 42px 0 70px;
        }

        .catalog-hero {
            position: relative;
            overflow: hidden;
            padding: 48px 28px;
            margin-bottom: 42px;
            text-align: center;
            border-radius: 28px;
            background: linear-gradient(115deg, #cceeff, #e5f5f4 58%, #fff0b8);
        }

        .hero-label {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 30px;
            background: rgba(255,255,255,.8);
            color: #438db6;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .catalog-hero h1 {
            margin: 20px 0 12px;
            color: #326789;
            font-size: clamp(30px, 4vw, 48px);
        }

        .catalog-hero p {
            max-width: 600px;
            margin: 0 auto;
            color: #547b91;
            line-height: 1.8;
        }

        .catalog-heading {
            margin-bottom: 24px;
            text-align: center;
        }

        .catalog-heading span {
            color: #69a9ce;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .catalog-heading h2 {
            margin: 10px 0;
            color: #354c45;
            font-size: 30px;
        }

        .catalog-heading p {
            color: #7b898c;
        }

        .search-box {
            max-width: 620px;
            margin: 0 auto 34px;
        }

        .search-box form {
            display: flex;
            gap: 10px;
            padding: 8px;
            border: 1px solid #e2eaf0;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(53, 76, 69, .05);
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            padding: 13px 15px;
            border: none;
            outline: none;
            background: transparent;
            font-size: 14px;
        }

        .search-box button {
            padding: 12px 22px;
            border: none;
            border-radius: 12px;
            background: #354c45;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .search-box button:hover {
            background: #54766a;
        }

        .book-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }

        .book-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 15px;
            border: 1px solid #e8edf0;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(53, 76, 69, .05);
            transition: transform .2s, box-shadow .2s;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(53, 76, 69, .11);
        }

        .book-card img {
            width: 100%;
            height: 235px;
            object-fit: contain;
            padding: 10px;
            border-radius: 15px;
            background: #f4f8fa;
        }

        .book-card h3 {
            margin: 16px 0 8px;
            color: #354c45;
            font-size: 17px;
            line-height: 1.5;
        }

        .book-card .author {
            margin: 0 0 8px;
            color: #798789;
            font-size: 13px;
        }

        .book-card .category {
            align-self: flex-start;
            margin: 0 0 14px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e4f2fa;
            color: #4d88a9;
            font-size: 12px;
        }

        .book-card h4 {
            margin: auto 0 16px;
            padding-top: 8px;
            color: #4f8069;
            font-size: 18px;
        }

        .book-card .btn {
            display: block;
            padding: 12px;
            border-radius: 12px;
            background: #354c45;
            color: #fff;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .book-card .btn:hover {
            background: #54766a;
        }

        .empty-state {
            grid-column: 1 / -1;
            padding: 48px 20px;
            border: 1px dashed #cbdce5;
            border-radius: 20px;
            background: #fff;
            text-align: center;
            color: #71858c;
        }

        .empty-state .emoji {
            font-size: 42px;
        }

        .reset-search {
            display: inline-block;
            margin-top: 12px;
            color: #438db6;
            text-decoration: none;
        }

        @media (max-width: 1000px) {
            .book-container {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .catalog-page {
                width: calc(100% - 28px);
                padding-top: 24px;
            }

            .catalog-hero {
                padding: 36px 20px;
                border-radius: 22px;
            }

            .book-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 13px;
            }

            .book-card {
                padding: 10px;
                border-radius: 17px;
            }

            .book-card img {
                height: 175px;
            }

            .book-card h3 {
                font-size: 15px;
            }

            .book-card h4 {
                font-size: 16px;
            }

            .search-box form {
                gap: 5px;
            }

            .search-box button {
                padding: 10px 14px;
            }
        }

        @media (max-width: 380px) {
            .book-container {
                grid-template-columns: 1fr;
            }

            .book-card img {
                height: 230px;
            }
        }
    </style>
</head>

<body>

    <?php include "../template/navbar.php"; ?>

    <main class="catalog-page">

        <section class="catalog-hero">
            <span class="hero-label">✦ YOUR NEXT FAVORITE READ</span>
            <h1>Temukan Dunia<br>di Setiap Buku 📚</h1>
            <p>
                Dari cerita penuh imajinasi sampai ilmu baru,
                selalu ada bacaan spesial yang menunggumu.
            </p>
        </section>

        <section class="catalog-heading">
            <span>LITTLE BOOKS, BIG DREAMS</span>
            <h2>Koleksi Pilihan Kita 💙</h2>
            <p>Jelajahi koleksi buku dan temukan bacaan favoritmu.</p>
        </section>

        <div class="search-box">
            <form method="GET" action="katalog.php">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari judul buku..."
                    value="<?= e($keyword); ?>"
                >
                <button type="submit">Cari 🔎</button>
            </form>
        </div>

        <div class="book-container">

            <?php if ($data && mysqli_num_rows($data) > 0): ?>

                <?php while ($row = mysqli_fetch_assoc($data)): ?>

                    <article class="book-card">

                        <img
                            src="../images/buku/<?= e($row['gambar']); ?>"
                            alt="Sampul <?= e($row['judul_buku']); ?>"
                            loading="lazy"
                            onerror="this.style.display='none';"
                        >

                        <h3><?= e($row['judul_buku']); ?></h3>

                        <p class="author">
                            ✍️ <?= e($row['penulis']); ?>
                        </p>

                        <span class="category">
                            <?= e($row['nama_kategori']); ?>
                        </span>

                        <h4>
                            Rp <?= number_format((float)$row['harga'], 0, ',', '.'); ?>
                        </h4>

                        <a
                            href="detail_buku.php?id=<?= (int)$row['id_buku']; ?>"
                            class="btn"
                        >
                            Detail Buku →
                        </a>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-state">
                    <div class="emoji">📚</div>
                    <h3>Buku belum ditemukan</h3>
                    <p>
                        Coba kata kunci lain, siapa tahu buku favoritmu
                        sedang menunggu!
                    </p>

                    <?php if ($keyword !== ''): ?>
                        <a class="reset-search" href="katalog.php">
                            Lihat semua buku
                        </a>
                    <?php endif; ?>
                </div>

            <?php endif; ?>

        </div>

    </main>

</body>
</html>