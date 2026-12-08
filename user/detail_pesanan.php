<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header("location:../login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location:pesanan.php");
    exit;
}

$id_pesanan = (int) $_GET['id'];
$id_user = (int) $_SESSION['id_user'];

$pesanan = mysqli_query(
    $conn,
    "SELECT * FROM pesanan
     WHERE id_pesanan='$id_pesanan'
     AND id_user='$id_user'
     LIMIT 1"
);

$data_pesanan = mysqli_fetch_assoc($pesanan);

if (!$data_pesanan) {
    echo "<script>
        alert('Pesanan tidak ditemukan');
        window.location='pesanan.php';
    </script>";
    exit;
}

$detail = mysqli_query(
    $conn,
    "SELECT detail_pesanan.*,
            buku.judul_buku,
            buku.penulis,
            buku.harga,
            buku.gambar
     FROM detail_pesanan
     INNER JOIN buku
        ON detail_pesanan.id_buku = buku.id_buku
     WHERE detail_pesanan.id_pesanan='$id_pesanan'"
);

$total = (float) $data_pesanan['total'];

function rupiah($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan #<?= $id_pesanan; ?></title>
    <link rel="stylesheet" href="../css/style.css">

    <style>
        .detail-page {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px 40px;
            color: #20364b;
        }

        .detail-header {
            background: linear-gradient(135deg, #dff3fb, #c5e8f5);
            padding: 28px;
            border-radius: 18px 18px 0 0;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .detail-icon {
            background: white;
            border-radius: 14px;
            padding: 14px;
            font-size: 28px;
        }

        .detail-header h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .detail-header p {
            margin: 0;
            color: #557185;
        }

        .detail-body {
            background: #fff;
            padding: 28px;
            border: 1px solid #e4edf2;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 8px 28px rgba(40, 75, 100, .07);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .info-box {
            background: #f4faff;
            border: 1px solid #e0eef6;
            border-radius: 12px;
            padding: 18px;
        }

        .info-label {
            color: #6c8192;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-value {
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .detail-section-title {
            font-size: 20px;
            margin: 0 0 18px;
        }

        .detail-book {
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 20px 0;
            border-bottom: 1px solid #e8eef2;
        }

        .detail-book img {
            width: 115px;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e5eaf0;
            background: #f4f7fa;
            flex-shrink: 0;
        }

        .book-info {
            flex: 1;
            min-width: 0;
        }

        .book-info h3 {
            margin: 0 0 12px;
            font-size: 18px;
            overflow-wrap: anywhere;
        }

        .book-info p {
            margin: 7px 0;
            color: #627487;
        }

        .book-price {
            color: #244c70;
            font-size: 18px;
            font-weight: 700;
            margin-top: 12px;
        }

        .detail-total {
            margin-top: 24px;
            background: #fff8e5;
            border: 1px solid #f5e5b5;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .detail-total strong {
            font-size: 24px;
            color: #765516;
        }

        .detail-buttons {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .detail-back,
        .detail-orders {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: .2s;
        }

        .detail-back {
            color: #315a78;
            background: #fff;
            border: 1px solid #b8d7e7;
        }

        .detail-orders {
            color: #674c12;
            background: #f6d982;
            border: 1px solid #f0d078;
        }

        .detail-back:hover,
        .detail-orders:hover {
            filter: brightness(.97);
            transform: translateY(-1px);
        }

        .detail-empty {
            padding: 25px 0;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .detail-page {
                margin: 20px auto;
                padding: 0 12px 25px;
            }

            .detail-header,
            .detail-body {
                padding: 18px;
            }

            .detail-header h1 {
                font-size: 22px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .detail-book {
                align-items: flex-start;
                gap: 14px;
            }

            .detail-book img {
                width: 90px;
                height: 130px;
            }

            .book-info h3 {
                font-size: 16px;
            }

            .detail-total strong {
                font-size: 19px;
            }

            .detail-buttons a {
                text-align: center;
                flex: 1;
            }
        }
    </style>
</head>

<body>

<?php include "../template/navbar.php"; ?>

<main class="detail-page">

    <header class="detail-header">
        <div class="detail-icon">📚</div>
        <div>
            <h1>Detail Pesanan #<?= $id_pesanan; ?></h1>
            <p>Informasi lengkap buku yang kamu pesan.</p>
        </div>
    </header>

    <section class="detail-body">

        <div class="info-grid">
            <div class="info-box">
                <div class="info-label">📅 Tanggal Pesanan</div>
                <div class="info-value">
                    <?= htmlspecialchars($data_pesanan['tanggal']); ?>
                </div>
            </div>

            <div class="info-box">
                <div class="info-label">💳 Metode Pembayaran</div>
                <div class="info-value">
                    <?= htmlspecialchars($data_pesanan['metode_pembayaran']); ?>
                </div>
            </div>

            <div class="info-box">
                <div class="info-label">Pembayaran</div>
                <div class="info-value">
                    <?= htmlspecialchars($data_pesanan['status_pembayaran'] ?? 'Belum Bayar'); ?>
                </div>
            </div>

            <div class="info-box">
                <div class="info-label">Status Pesanan</div>
                <div class="info-value">
                    <?= htmlspecialchars($data_pesanan['status']); ?>
                </div>
            </div>
        </div>

        <h2 class="detail-section-title">📖 Buku yang Dipesan</h2>

        <?php if (mysqli_num_rows($detail) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($detail)) { ?>

                <article class="detail-book">

                    <?php
                    $gambar = basename($row['gambar'] ?? '');
                    $gambarPath = "../images/buku/" . $gambar;
                    ?>

                    <img
                        src="<?= htmlspecialchars($gambarPath); ?>"
                        alt="<?= htmlspecialchars($row['judul_buku']); ?>"
                        onerror="this.style.display='none';"
                    >

                    <div class="book-info">
                        <h3>
                            <?= htmlspecialchars($row['judul_buku']); ?>
                        </h3>

                        <p>
                            Penulis:
                            <?= htmlspecialchars($row['penulis'] ?? '-'); ?>
                        </p>

                        <p>
                            Jumlah:
                            <?= (int) $row['jumlah']; ?> buku
                        </p>

                        <p>
                            Harga satuan:
                            <?= rupiah($row['harga']); ?>
                        </p>

                        <div class="book-price">
                            Subtotal:
                            <?= rupiah((float) $row['harga'] * (int) $row['jumlah']); ?>
                        </div>
                    </div>

                </article>

            <?php } ?>

        <?php } else { ?>

            <p class="detail-empty">
                Belum ada detail buku untuk pesanan ini.
            </p>

        <?php } ?>

        <div class="detail-total">
            <span>Total Pembayaran</span>
            <strong><?= rupiah($total); ?></strong>
        </div>

        <div class="detail-buttons">
            <a href="pesanan.php" class="detail-back">
                ← Kembali
            </a>

            <a href="pesanan.php" class="detail-orders">
                Lihat Pesanan Saya →
            </a>
        </div>

    </section>

</main>

</body>
</html>