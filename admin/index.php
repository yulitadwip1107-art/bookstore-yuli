```php
<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// Menghitung data dashboard
function hitungData($conn, $sql) {
    $hasil = mysqli_query($conn, $sql);

    if (!$hasil) {
        return 0;
    }

    $row = mysqli_fetch_assoc($hasil);
    return (int)($row['jumlah'] ?? 0);
}

$total_buku = hitungData(
    $conn,
    "SELECT COUNT(*) AS jumlah FROM buku"
);

$total_kategori = hitungData(
    $conn,
    "SELECT COUNT(*) AS jumlah FROM kategori"
);

$total_user = hitungData(
    $conn,
    "SELECT COUNT(*) AS jumlah FROM users WHERE role != 'admin'"
);

$total_pesanan = hitungData(
    $conn,
    "SELECT COUNT(*) AS jumlah FROM pesanan"
);

$total_pemasukan = 0;
$query_pemasukan = mysqli_query(
    $conn,
    "SELECT SUM(total) AS jumlah
     FROM pesanan
     WHERE status_pembayaran = 'Sudah Bayar'"
);

if ($query_pemasukan) {
    $row_pemasukan = mysqli_fetch_assoc($query_pemasukan);
    $total_pemasukan = $row_pemasukan['jumlah'] ?? 0;
}

// Pesanan terbaru
$pesanan_terbaru = mysqli_query(
    $conn,
    "SELECT pesanan.*, users.nama
     FROM pesanan
     INNER JOIN users ON pesanan.id_user = users.id_user
     ORDER BY id_pesanan DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | CBI BOOKMART</title>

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

        .content {
            margin-left: 255px;
            padding: 35px;
        }

        /* HEADER */
        .topline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 28px;
        }

        .eyebrow {
            color: #929184;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2.5px;
        }

        .date-label {
            padding: 10px 14px;
            border: 1px solid #e8e2d8;
            border-radius: 10px;
            background: #fff;
            color: #68766c;
            font-size: 12px;
        }

        /* WELCOME */
        .welcome {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            overflow: hidden;
            margin-bottom: 30px;
            padding: 35px;
            border-radius: 20px;
            background: #e3ece1;
        }

        .welcome-text {
            position: relative;
            z-index: 1;
            max-width: 590px;
        }

        .welcome-tag {
            display: inline-block;
            margin-bottom: 16px;
            padding: 7px 11px;
            border-radius: 7px;
            background: #fff;
            color: #607a62;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .welcome h1 {
            margin: 0 0 14px;
            color: #354c45;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 500;
            line-height: 1.15;
            letter-spacing: -1px;
        }

        .welcome p {
            max-width: 470px;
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
            width: 150px;
            height: 150px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #f4e5a8;
            font-size: 66px;
        }

        .welcome-art::after {
            position: absolute;
            top: 7px;
            right: 0;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #f9e3e5;
            content: "";
        }

        /* RINGKASAN */
        .section-title {
            margin: 0 0 7px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 25px;
            font-weight: 500;
        }

        .section-subtitle {
            margin: 0 0 21px;
            color: #929184;
            font-size: 12px;
            line-height: 1.7;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 32px;
        }

        .stat-card {
            min-width: 0;
            padding: 22px 19px;
            border: 1px solid #e8e2d8;
            border-radius: 15px;
            background: #fff;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(53, 76, 69, 0.06);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 20px;
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            font-size: 21px;
        }

        .icon-blue {
            background: #e1eef5;
        }

        .icon-yellow {
            background: #fff1c9;
        }

        .icon-pink {
            background: #f9e3e5;
        }

        .icon-lavender {
            background: #e5e0f2;
        }

        .stat-caption {
            color: #929184;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-align: right;
        }

        .stat-number {
            margin-bottom: 7px;
            color: #354c45;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 33px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .stat-name {
            color: #858c80;
            font-size: 12px;
        }

        /* PEMASUKAN */
        .income-strip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 35px;
            padding: 24px 27px;
            border-radius: 15px;
            background: #354c45;
            color: #fff;
        }

        .income-label {
            margin-bottom: 8px;
            color: #d4dfd4;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .income-value {
            color: #f4e5a8;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(25px, 3vw, 35px);
            overflow-wrap: anywhere;
        }

        .income-link {
            display: inline-block;
            padding: 11px 15px;
            border-radius: 9px;
            background: #f4e5a8;
            color: #354c45;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.2s;
        }

        .income-link:hover {
            background: #fff0b6;
        }

        /* BAGIAN BAWAH */
        .bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(230px, 0.8fr);
            gap: 20px;
            align-items: start;
        }

        .panel {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e8e2d8;
            border-radius: 15px;
            background: #fff;
        }

        .panel-header {
            padding: 22px 22px 18px;
            border-bottom: 1px solid #eee9e0;
        }

        .panel-header h2 {
            margin: 0 0 6px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 22px;
            font-weight: 500;
        }

        .panel-header p {
            margin: 0;
            color: #929184;
            font-size: 11px;
            line-height: 1.7;
        }

        .table-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            padding: 14px 16px;
            background: #f7f4ed;
            color: #929184;
            font-size: 9px;
            letter-spacing: 1px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 15px 16px;
            border-bottom: 1px solid #f0ece5;
            color: #68766c;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .customer-name {
            color: #354c45;
            font-weight: 700;
        }

        .order-date {
            margin-top: 5px;
            color: #929184;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            padding: 6px 8px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-paid {
            background: #dcefe1;
            color: #477b58;
        }

        .status-pending {
            background: #fff1c9;
            color: #92712b;
        }

        .status-other {
            background: #e1eef5;
            color: #42677c;
        }

        .quick-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 17px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid #eee9e0;
            border-radius: 11px;
            color: #354c45;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
        }

        .quick-link:hover {
            border-color: #d5dfd4;
            background: #f7f8f2;
        }

        .quick-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 11px;
            font-size: 19px;
        }

        .quick-text strong {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
        }

        .quick-text span {
            color: #929184;
            font-size: 10px;
        }

        .empty-state {
            padding: 30px 15px;
            color: #929184;
            text-align: center;
            font-size: 12px;
            line-height: 1.8;
        }

        .footer-note {
            margin-top: 25px;
            color: #a19b8e;
            font-size: 10px;
            line-height: 1.8;
            text-align: center;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .content {
                margin-left: 76px !important;
                padding: 22px 13px;
            }

            .welcome {
                padding: 25px 20px;
            }

            .welcome-art {
                width: 72px;
                height: 72px;
                font-size: 35px;
            }

            .welcome-art::after {
                width: 17px;
                height: 17px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 16px 13px;
            }

            .stat-number {
                font-size: 27px;
            }

            .stat-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .stat-caption {
                text-align: left;
            }

            .income-strip {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px 19px;
            }
        }

        @media (max-width: 420px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .welcome-art {
                display: none;
            }

            .date-label {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

    <?php include "../template/sidebar.php"; ?>

    <main class="content">

        <div class="topline">
            <div class="eyebrow">
                CBI BOOKMART · ADMINISTRATION
            </div>

            <div class="date-label">
                📅 <?= date('d/m/Y'); ?>
            </div>
        </div>

        <section class="welcome">
            <div class="welcome-text">
                <div class="welcome-tag">
                    ✦ YOUR BOOKSTORE AT A GLANCE
                </div>

                <h1>Selamat datang,<br>Admin Bookmart.</h1>

                <p>
                    Semua cerita hebat dimulai dari sebuah buku.
                    Pantau koleksi, pelanggan, dan aktivitas tokomu
                    dari satu tempat.
                </p>
            </div>

            <div class="welcome-art">📚</div>
        </section>

        <section>
            <h2 class="section-title">Sekilas tentang toko</h2>
            <p class="section-subtitle">
                Ringkasan data yang tercatat di CBI BOOKMART.
            </p>

            <div class="stats-grid">

                <article class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-blue">📚</div>
                        <span class="stat-caption">KOLEKSI</span>
                    </div>

                    <div class="stat-number">
                        <?= number_format($total_buku, 0, ',', '.'); ?>
                    </div>

                    <div class="stat-name">Total Buku</div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-yellow">📂</div>
                        <span class="stat-caption">ORGANISASI</span>
                    </div>

                    <div class="stat-number">
                        <?= number_format($total_kategori, 0, ',', '.'); ?>
                    </div>

                    <div class="stat-name">Kategori Buku</div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-pink">👥</div>
                        <span class="stat-caption">KOMUNITAS</span>
                    </div>

                    <div class="stat-number">
                        <?= number_format($total_user, 0, ',', '.'); ?>
                    </div>

                    <div class="stat-name">Pengguna Terdaftar</div>
                </article>

                <article class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon icon-lavender">🛒</div>
                        <span class="stat-caption">AKTIVITAS</span>
                    </div>

                    <div class="stat-number">
                        <?= number_format($total_pesanan, 0, ',', '.'); ?>
                    </div>

                    <div class="stat-name">Total Pesanan</div>
                </article>

            </div>
        </section>

        <section class="income-strip">
            <div>
                <div class="income-label">✦ Total pemasukan terkonfirmasi</div>

                <div class="income-value">
                    Rp <?= number_format((float)$total_pemasukan, 0, ',', '.'); ?>
                </div>
            </div>

            <a href="pemasukan.php" class="income-link">
                Lihat laporan ↗
            </a>
        </section>

        <section class="bottom-grid">

            <div class="panel">
                <div class="panel-header">
                    <h2>Pesanan terbaru.</h2>
                    <p>Aktivitas pesanan yang baru tercatat di toko.</p>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>PELANGGAN</th>
                                <th>TANGGAL</th>
                                <th>PEMBAYARAN</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            if ($pesanan_terbaru && mysqli_num_rows($pesanan_terbaru) > 0) {
                                while ($pesanan = mysqli_fetch_assoc($pesanan_terbaru)) {
                                    $status_bayar = $pesanan['status_pembayaran'] ?? '';
                            ?>
                                <tr>
                                    <td>
                                        <span class="customer-name">
                                            <?= htmlspecialchars($pesanan['nama'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($pesanan['tanggal'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php if ($status_bayar == 'Sudah Bayar') { ?>
                                            <span class="status status-paid">Sudah Bayar</span>
                                        <?php } elseif ($status_bayar == 'Belum Bayar') { ?>
                                            <span class="status status-pending">Belum Bayar</span>
                                        <?php } else { ?>
                                            <span class="status status-other">
                                                <?= htmlspecialchars($status_bayar !== '' ? $status_bayar : 'Belum diketahui'); ?>
                                            </span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        🧾<br>
                                        Belum ada pesanan yang tercatat.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2>Akses cepat.</h2>
                    <p>Menu yang sering digunakan admin.</p>
                </div>

                <div class="quick-links">

                    <a href="buku.php" class="quick-link">
                        <div class="quick-icon icon-blue">📚</div>
                        <div class="quick-text">
                            <strong>Kelola Buku</strong>
                            <span>Atur koleksi buku toko</span>
                        </div>
                    </a>

                    <a href="kategori.php" class="quick-link">
                        <div class="quick-icon icon-yellow">📂</div>
                        <div class="quick-text">
                            <strong>Kategori</strong>
                            <span>Atur kategori koleksi</span>
                        </div>
                    </a>

                    <a href="pesanan.php" class="quick-link">
                        <div class="quick-icon icon-pink">🛒</div>
                        <div class="quick-text">
                            <strong>Kelola Pesanan</strong>
                            <span>Periksa transaksi pengguna</span>
                        </div>
                    </a>

                    <a href="pesan.php" class="quick-link">
                        <div class="quick-icon icon-lavender">💌</div>
                        <div class="quick-text">
                            <strong>Pesan Pengguna</strong>
                            <span>Baca dan balas pesan masuk</span>
                        </div>
                    </a>

                </div>
            </div>

        </section>

        <div class="footer-note">
            CBI BOOKMART · Ruang kecil untuk cerita yang besar.
        </div>

    </main>

</body>
</html>
```