<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

// Total pemasukan dari pesanan yang sudah dibayar
$total = mysqli_query(
    $conn,
    "SELECT SUM(total) AS pemasukan
     FROM pesanan
     WHERE status_pembayaran = 'Sudah Bayar'"
);

$data_total = mysqli_fetch_assoc($total);
$pemasukan = $data_total['pemasukan'] ?? 0;

// Data transaksi yang sudah dibayar
$data = mysqli_query(
    $conn,
    "SELECT pesanan.*, users.nama
     FROM pesanan
     INNER JOIN users ON pesanan.id_user = users.id_user
     WHERE status_pembayaran = 'Sudah Bayar'
     ORDER BY id_pesanan DESC"
);

// Jumlah transaksi berhasil
$jumlah_transaksi = $data ? mysqli_num_rows($data) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Pemasukan | BookstoreYulita</title>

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
            max-width: 1400px;
            margin: auto;
            padding: 38px 35px;
        }

        .top-label {
            margin-bottom: 24px;
            color: #898e80;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
        }

        .intro {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 30px;
        }

        .intro-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border-radius: 18px;
            background: #f4e5a8;
            font-size: 29px;
        }

        .intro h1 {
            margin: 0 0 8px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 500;
            letter-spacing: -1px;
        }

        .intro p {
            margin: 0;
            color: #858c80;
            font-size: 14px;
            line-height: 1.7;
        }

        .soft-line {
            margin: 0 0 30px;
            border: none;
            border-top: 1px solid #e5dfd2;
        }

        /* KARTU PEMASUKAN */
        .income-card {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            overflow: hidden;
            margin-bottom: 30px;
            padding: 30px 32px;
            border-radius: 18px;
            background: #354c45;
            color: #fff;
        }

        .income-card::after {
            position: absolute;
            top: -65px;
            right: 50px;
            width: 200px;
            height: 200px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .income-card::before {
            position: absolute;
            top: -35px;
            right: 15px;
            width: 200px;
            height: 200px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .income-info {
            position: relative;
            z-index: 1;
        }

        .income-label {
            margin-bottom: 15px;
            color: #d4dfd4;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .income-amount {
            margin: 0 0 13px;
            color: #f4e5a8;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(30px, 5vw, 46px);
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .income-caption {
            color: #d4dfd4;
            font-size: 12px;
            line-height: 1.7;
        }

        .income-symbol {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 75px;
            height: 75px;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            font-size: 34px;
        }

        /* RINGKASAN */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 38px;
        }

        .summary-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 22px;
            border: 1px solid #e8e2d8;
            border-radius: 14px;
            background: #fff;
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 13px;
            background: #e1eef5;
            font-size: 22px;
        }

        .summary-item:nth-child(2) .summary-icon {
            background: #f9e3e5;
        }

        .summary-label {
            margin-bottom: 7px;
            color: #929184;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .summary-value {
            color: #354c45;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 23px;
            font-weight: 600;
        }

        /* RIWAYAT TRANSAKSI */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .section-heading h2 {
            margin: 0 0 6px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 25px;
            font-weight: 500;
        }

        .section-heading p {
            margin: 0;
            color: #929184;
            font-size: 13px;
        }

        .success-label {
            padding: 10px 13px;
            border-radius: 9px;
            background: #dcefe1;
            color: #477b58;
            font-size: 11px;
            font-weight: 800;
        }

        .table-box {
            overflow-x: auto;
            border: 1px solid #e8e2d8;
            border-radius: 14px;
            background: #fff;
        }

        table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        thead {
            background: #f2efe7;
        }

        th {
            padding: 17px 18px;
            color: #929184;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        td {
            padding: 18px;
            border-top: 1px solid #eee9e0;
            color: #68766c;
            font-size: 13px;
            vertical-align: middle;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #fcfaf6;
        }

        .number {
            color: #b0a58f;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 18px;
        }

        .customer {
            color: #354c45;
            font-weight: 700;
        }

        .date {
            color: #858c80;
            white-space: nowrap;
        }

        .payment-method {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 8px;
            background: #e5e0f2;
            color: #76629b;
            font-size: 11px;
            font-weight: 700;
        }

        .paid-amount {
            color: #477b58;
            font-weight: 800;
            white-space: nowrap;
        }

        .paid-status {
            display: inline-block;
            margin-top: 5px;
            color: #477b58;
            font-size: 10px;
        }

        .empty-state {
            padding: 45px 20px;
            color: #929184;
            text-align: center;
            line-height: 1.8;
        }

        .empty-state .emoji {
            display: block;
            margin-bottom: 10px;
            font-size: 36px;
        }

        .empty-state strong {
            color: #354c45;
        }

        .bottom-note {
            margin-top: 24px;
            padding: 17px 20px;
            border-radius: 12px;
            background: #f4efe1;
            color: #817658;
            font-size: 12px;
            line-height: 1.8;
        }

        .bottom-note strong {
            color: #655b3e;
        }

        @media (max-width: 768px) {
            .content {
                padding: 25px 15px;
            }

            .intro {
                align-items: flex-start;
                gap: 13px;
            }

            .intro-icon {
                width: 52px;
                height: 52px;
                font-size: 25px;
            }

            .income-card {
                padding: 25px 20px;
            }

            .income-symbol {
                width: 55px;
                height: 55px;
                border-radius: 14px;
                font-size: 26px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .section-heading {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <?php include "../template/sidebar.php"; ?>

    <main class="content">

        <div class="top-label">
            FINANCIAL REPORT · BOOKSTOREYULITA
        </div>

        <header class="intro">
            <div class="intro-icon">💰</div>

            <div>
                <h1>Laporan Pemasukan.</h1>
                <p>Catatan transaksi berhasil dari setiap pembelian buku.</p>
            </div>
        </header>

        <hr class="soft-line">

        <section class="income-card">
            <div class="income-info">
                <div class="income-label">Total Pemasukan</div>

                <h2 class="income-amount">
                    Rp <?= number_format((float)$pemasukan, 0, ',', '.'); ?>
                </h2>

                <div class="income-caption">
                    Akumulasi seluruh pesanan dengan status pembayaran
                    <strong>Sudah Bayar</strong>.
                </div>
            </div>

            <div class="income-symbol">✦</div>
        </section>

        <section class="summary-grid">

            <div class="summary-item">
                <div class="summary-icon">🧾</div>

                <div>
                    <div class="summary-label">Transaksi Berhasil</div>
                    <div class="summary-value">
                        <?= number_format($jumlah_transaksi, 0, ',', '.'); ?>
                    </div>
                </div>
            </div>

            <div class="summary-item">
                <div class="summary-icon">📚</div>

                <div>
                    <div class="summary-label">Jenis Laporan</div>
                    <div class="summary-value">Pembayaran</div>
                </div>
            </div>

        </section>

        <section>
            <div class="section-heading">
                <div>
                    <h2>Riwayat transaksi</h2>
                    <p>Daftar pesanan yang pembayarannya telah dikonfirmasi.</p>
                </div>

                <div class="success-label">
                    ✓ PEMBAYARAN BERHASIL
                </div>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>NAMA PELANGGAN</th>
                            <th>TANGGAL</th>
                            <th>METODE PEMBAYARAN</th>
                            <th>TOTAL TRANSAKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if ($data && mysqli_num_rows($data) > 0) {
                            while ($row = mysqli_fetch_assoc($data)) {
                        ?>
                            <tr>
                                <td>
                                    <span class="number">
                                        <?= sprintf("%02d", $no++); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="customer">
                                        <?= htmlspecialchars($row['nama'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="date">
                                        <?= htmlspecialchars($row['tanggal'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="payment-method">
                                        <?= htmlspecialchars($row['metode_pembayaran'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="paid-amount">
                                        Rp <?= number_format((float)($row['total'] ?? 0), 0, ',', '.'); ?>
                                    </span>
                                    <br>
                                    <span class="paid-status">✓ Sudah dibayar</span>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <span class="emoji">🧾</span>
                                    <strong>Belum ada transaksi berhasil</strong>
                                    <br>
                                    Transaksi akan muncul di sini setelah status
                                    pembayarannya menjadi Sudah Bayar.
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="bottom-note">
            ✦ <strong>Informasi laporan:</strong>
            Total pemasukan dihitung dari kolom <strong>total</strong>
            pada tabel <strong>pesanan</strong> dengan status pembayaran
            <strong>Sudah Bayar</strong>. Laporan ini menampilkan akumulasi
            keseluruhan, bukan hanya pemasukan hari ini.
        </div>

    </main>

</body>
</html>