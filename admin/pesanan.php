<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT pesanan.*, users.nama
     FROM pesanan
     INNER JOIN users ON pesanan.id_user = users.id_user
     ORDER BY id_pesanan DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan | BookstoreYulita</title>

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
            max-width: 1500px;
            margin: auto;
            padding: 38px 35px;
        }

        .top-label {
            color: #898e80;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            margin-bottom: 24px;
        }

        .intro {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 34px;
        }

        .intro-icon {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #f5e5d5;
            border-radius: 18px;
            font-size: 30px;
        }

        .intro h1 {
            margin: 0 0 7px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(27px, 4vw, 38px);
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
            border: none;
            border-top: 1px solid #e5dfd2;
            margin: 0 0 32px;
        }

        .list-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .list-heading h2 {
            margin: 0 0 6px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 25px;
            font-weight: 500;
        }

        .list-heading p {
            margin: 0;
            color: #929184;
            font-size: 13px;
        }

        .table-box {
            overflow-x: auto;
            background: #fff;
            border: 1px solid #e8e2d8;
            border-radius: 14px;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        thead {
            background: #f2efe7;
        }

        th {
            padding: 17px 16px;
            color: #929184;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        td {
            padding: 17px 16px;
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

        .user-name {
            color: #354c45;
            font-weight: 700;
        }

        .date-text {
            white-space: nowrap;
            color: #858c80;
        }

        .payment-method {
            display: inline-block;
            padding: 6px 9px;
            background: #e1eef5;
            color: #42677c;
            border-radius: 7px;
            font-size: 11px;
            white-space: nowrap;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-unpaid {
            background: #fff0cc;
            color: #94702b;
        }

        .badge-paid {
            background: #e1f0df;
            color: #527c55;
        }

        .badge-processing {
            background: #e1eef5;
            color: #42677c;
        }

        .badge-shipped {
            background: #e9e2f5;
            color: #76629b;
        }

        .badge-completed {
            background: #e1f0df;
            color: #527c55;
        }

        .badge-unknown {
            background: #eeeae2;
            color: #777164;
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            min-width: 185px;
        }

        .action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 10px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: 0.2s;
        }

        .action-detail {
            background: #e1eef5;
            color: #42677c;
        }

        .action-detail:hover {
            background: #cfe4f0;
        }

        .action-confirm {
            background: #fff0cc;
            color: #94702b;
        }

        .action-confirm:hover {
            background: #f7e3a8;
        }

        .action-send {
            background: #e9e2f5;
            color: #76629b;
        }

        .action-send:hover {
            background: #dcd0ef;
        }

        .action-done {
            background: #e1f0df;
            color: #527c55;
        }

        .action-done:hover {
            background: #cce6c9;
        }

        .action-delete {
            background: #f9e3e5;
            color: #b56770;
        }

        .action-delete:hover {
            background: #f4d1d6;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #929184;
            line-height: 1.8;
        }

        .empty-state .emoji {
            display: block;
            font-size: 36px;
            margin-bottom: 10px;
        }

        .empty-state strong {
            color: #354c45;
        }

        .bottom-note {
            margin-top: 24px;
            padding: 17px 20px;
            background: #f4efe1;
            border-radius: 12px;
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
        }
    </style>
</head>

<body>

    <?php include "../template/sidebar.php"; ?>

    <main class="content">

        <div class="top-label">
            TRANSAKSI · BOOKSTOREYULITA
        </div>

        <header class="intro">
            <div class="intro-icon">📦</div>

            <div>
                <h1>Ruang Pesanan.</h1>
                <p>Setiap transaksi, satu langkah menuju cerita baru.</p>
            </div>
        </header>

        <hr class="soft-line">

        <section>
            <div class="list-heading">
                <div>
                    <h2>Daftar transaksi</h2>
                    <p>Pantau pembayaran dan proses pesanan pelanggan.</p>
                </div>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>NAMA USER</th>
                            <th>TANGGAL</th>
                            <th>METODE BAYAR</th>
                            <th>PEMBAYARAN</th>
                            <th>STATUS PESANAN</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if ($data && mysqli_num_rows($data) > 0) {
                            while ($row = mysqli_fetch_assoc($data)) {
                                $statusBayar = $row['status_pembayaran'] ?? '';
                                $statusPesanan = $row['status'] ?? '';
                        ?>
                            <tr>
                                <td>
                                    <span class="number">
                                        <?= sprintf("%02d", $no++); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="user-name">
                                        <?= htmlspecialchars($row['nama'] ?? 'User'); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="date-text">
                                        <?= htmlspecialchars($row['tanggal'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="payment-method">
                                        <?= htmlspecialchars($row['metode_pembayaran'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($statusBayar == "Belum Bayar") { ?>
                                        <span class="badge badge-unpaid">
                                            ● Belum Bayar
                                        </span>
                                    <?php } elseif ($statusBayar == "Sudah Bayar") { ?>
                                        <span class="badge badge-paid">
                                            ● Sudah Bayar
                                        </span>
                                    <?php } else { ?>
                                        <span class="badge badge-unknown">
                                            <?= htmlspecialchars($statusBayar ?: 'Belum diketahui'); ?>
                                        </span>
                                    <?php } ?>

                                    <?php if ($statusBayar == "Belum Bayar") { ?>
                                        <br><br>
                                        <a
                                            class="action action-confirm"
                                            href="konfirmasi_pembayaran.php?id=<?= (int)$row['id_pesanan']; ?>"
                                            onclick="return confirm('Konfirmasi pembayaran pesanan ini?')">
                                            ✓ Konfirmasi
                                        </a>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php if ($statusPesanan == "Menunggu Pembayaran") { ?>
                                        <span class="badge badge-unpaid">
                                            Menunggu Pembayaran
                                        </span>
                                    <?php } elseif ($statusPesanan == "Diproses") { ?>
                                        <span class="badge badge-processing">
                                            Diproses
                                        </span>
                                    <?php } elseif ($statusPesanan == "Dikirim") { ?>
                                        <span class="badge badge-shipped">
                                            Dikirim
                                        </span>
                                    <?php } elseif ($statusPesanan == "Selesai") { ?>
                                        <span class="badge badge-completed">
                                            Selesai
                                        </span>
                                    <?php } else { ?>
                                        <span class="badge badge-unknown">
                                            <?= htmlspecialchars($statusPesanan ?: 'Belum diketahui'); ?>
                                        </span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            class="action action-detail"
                                            href="detail_pesanan.php?id=<?= (int)$row['id_pesanan']; ?>">
                                            Detail
                                        </a>

                                        <?php if ($statusBayar == "Sudah Bayar" && $statusPesanan == "Diproses") { ?>
                                            <a
                                                class="action action-send"
                                                href="update_status.php?id=<?= (int)$row['id_pesanan']; ?>&status=Dikirim"
                                                onclick="return confirm('Tandai pesanan ini sebagai dikirim?')">
                                                Kirim
                                            </a>
                                        <?php } ?>

                                        <?php if ($statusPesanan == "Dikirim") { ?>
                                            <a
                                                class="action action-done"
                                                href="update_status.php?id=<?= (int)$row['id_pesanan']; ?>&status=Selesai"
                                                onclick="return confirm('Tandai pesanan ini sebagai selesai?')">
                                                Selesai
                                            </a>
                                        <?php } ?>

                                        <a
                                            class="action action-delete"
                                            href="hapus_pesanan.php?id=<?= (int)$row['id_pesanan']; ?>"
                                            onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <span class="emoji">📦</span>
                                    <strong>Belum ada transaksi</strong>
                                    <br>
                                    Pesanan pelanggan akan muncul di halaman ini.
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
            ✦ <strong>Catatan admin:</strong>
            Periksa status pembayaran sebelum mengirim pesanan.
            Perbarui status sesuai proses transaksi yang sebenarnya.
        </div>

    </main>

</body>
</html>