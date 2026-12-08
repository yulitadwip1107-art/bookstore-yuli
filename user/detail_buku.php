<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header("location:../login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$buku = null;

if ($id) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT buku.*, kategori.nama_kategori
         FROM buku
         INNER JOIN kategori
         ON buku.id_kategori = kategori.id_kategori
         WHERE buku.id_buku = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $buku = mysqli_fetch_assoc($result);
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<style>
    /* ===== DETAIL BUKU ===== */

.detail-page {
    max-width: 1100px;
    width: 92%;
    margin: 35px auto 60px;
    color: #263746;
}

.detail-back {
    display: inline-block;
    margin-bottom: 20px;
    color: #368eb5;
    font-weight: 600;
    text-decoration: none;
}

.detail-back:hover {
    color: #1d668b;
}

.detail-card {
    display: grid;
    grid-template-columns: minmax(220px, 0.8fr) minmax(0, 1.2fr);
    gap: 38px;
    align-items: start;
    padding: 32px;
    background: #ffffff;
    border: 1px solid #dcecf3;
    border-radius: 22px;
    box-shadow: 0 10px 35px rgba(47, 119, 153, 0.09);
}

.detail-image {
    padding: 18px;
    background: #eaf8ff;
    border-radius: 17px;
    text-align: center;
}

.detail-image img {
    display: block;
    width: 100%;
    max-width: 300px;
    height: auto;
    max-height: 440px;
    object-fit: contain;
    margin: 0 auto;
    border-radius: 8px;
}

.detail-info {
    min-width: 0;
}

.detail-label {
    display: inline-block;
    padding: 7px 12px;
    margin-bottom: 10px;
    color: #287ca2;
    background: #eaf8ff;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
}

.detail-info h1 {
    margin: 4px 0 22px;
    color: #245c7a;
    font-size: clamp(25px, 3vw, 34px);
    line-height: 1.3;
    overflow-wrap: anywhere;
}

.detail-meta {
    border-top: 1px solid #e5f0f5;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    padding: 13px 0;
    border-bottom: 1px solid #e5f0f5;
}

.detail-row span {
    color: #718391;
    flex-shrink: 0;
}

.detail-row strong {
    text-align: right;
    overflow-wrap: anywhere;
}

.detail-price-box {
    margin-top: 22px;
    padding: 18px;
    background: #fff8d9;
    border: 1px solid #ffeb9b;
    border-radius: 14px;
}

.detail-price-box span {
    color: #7d6b2d;
    font-size: 14px;
}

.detail-price-box h2 {
    margin: 5px 0 0;
    color: #287ca2;
    font-size: 27px;
}

.detail-description {
    margin: 23px 0;
}

.detail-description h3 {
    margin-bottom: 8px;
    color: #245c7a;
}

.detail-description p {
    color: #5f7180;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.detail-cart-btn {
    display: inline-block;
    padding: 13px 20px;
    background: #368eb5;
    color: #ffffff;
    border-radius: 11px;
    text-align: center;
    text-decoration: none;
    font-weight: 700;
    transition: background 0.2s, transform 0.2s;
}

.detail-cart-btn:hover {
    background: #287ca2;
    transform: translateY(-2px);
}

.detail-not-found {
    padding: 40px 20px;
    background: #ffffff;
    border: 1px solid #dcecf3;
    border-radius: 18px;
    text-align: center;
}

/* Tampilan HP dan layar kecil */

@media (max-width: 700px) {
    .detail-page {
        margin-top: 22px;
    }

    .detail-card {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 20px;
    }

    .detail-image img {
        max-height: 360px;
    }

    .detail-row {
        gap: 12px;
    }

    .detail-price-box h2 {
        font-size: 24px;
    }

    .detail-cart-btn {
        width: 100%;
        box-sizing: border-box;
    }
}
</style>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Buku</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<?php include "../template/navbar.php"; ?>

<div class="detail-page">

    <a href="javascript:history.back()" class="detail-back">
        &larr; Kembali
    </a>

    <?php if ($buku): ?>

    <div class="detail-card">

        <div class="detail-image">
            <img
                src="../images/buku/<?= e($buku['gambar']); ?>"
                alt="Sampul <?= e($buku['judul_buku']); ?>"
            >
        </div>

        <div class="detail-info">

            <span class="detail-label">INFORMASI BUKU</span>

            <h1><?= e($buku['judul_buku']); ?></h1>

            <div class="detail-meta">

                <div class="detail-row">
                    <span>Kategori</span>
                    <strong><?= e($buku['nama_kategori']); ?></strong>
                </div>

                <div class="detail-row">
                    <span>Penulis</span>
                    <strong><?= e($buku['penulis']); ?></strong>
                </div>

                <div class="detail-row">
                    <span>Penerbit</span>
                    <strong><?= e($buku['penerbit']); ?></strong>
                </div>

                <div class="detail-row">
                    <span>Tahun terbit</span>
                    <strong><?= e($buku['tahun']); ?></strong>
                </div>

            </div>

            <div class="detail-price-box">
                <span>Harga buku</span>
                <h2>
                    Rp <?= number_format((float)$buku['harga'], 0, ',', '.'); ?>
                </h2>
            </div>

            <div class="detail-description">
                <h3>Deskripsi Buku</h3>
                <p><?= nl2br(e($buku['deskripsi'])); ?></p>
            </div>

            <a
                href="keranjang.php?id=<?= (int)$buku['id_buku']; ?>"
                class="detail-cart-btn"
            >
                + Tambah ke Keranjang
            </a>

        </div>

    </div>

    <?php else: ?>

    <div class="detail-not-found">
        <h2>Buku tidak ditemukan</h2>
        <p>Buku mungkin sudah dihapus atau alamatnya tidak valid.</p>
        <a href="javascript:history.back()" class="detail-cart-btn">
            Kembali
        </a>
    </div>

    <?php endif; ?>

</div>

</body>
</html>