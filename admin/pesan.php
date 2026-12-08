<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT pesan.*, users.nama
     FROM pesan
     INNER JOIN users ON pesan.id_user = users.id_user
     ORDER BY id_pesan DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesan User | BookstoreYulita</title>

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
            margin-bottom: 32px;
        }

        .intro-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border-radius: 18px;
            background: #f9e3e5;
            font-size: 29px;
        }

        .intro h1 {
            margin: 0 0 7px;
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
            margin: 0 0 32px;
            border: none;
            border-top: 1px solid #e5dfd2;
        }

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

        .mail-label {
            padding: 10px 13px;
            border-radius: 9px;
            background: #e1eef5;
            color: #42677c;
            font-size: 12px;
            font-weight: 700;
        }

        /* TABLE PESAN */
        .table-box {
            overflow-x: auto;
            border: 1px solid #e8e2d8;
            border-radius: 14px;
            background: #fff;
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
            padding: 18px 16px;
            border-top: 1px solid #eee9e0;
            color: #68766c;
            font-size: 13px;
            vertical-align: top;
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

        .sender {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #e5e0f2;
            color: #76629b;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .sender-name {
            color: #354c45;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .message-title {
            min-width: 150px;
            max-width: 220px;
            color: #354c45;
            font-weight: 700;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .message-content {
            min-width: 230px;
            max-width: 350px;
            color: #858c80;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .date {
            min-width: 125px;
            color: #8b8d80;
            line-height: 1.7;
            white-space: nowrap;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .status-baru {
            background: #fff1c9;
            color: #92712b;
        }

        .status-dibalas {
            background: #dcefe1;
            color: #477b58;
        }

        .status-lain {
            background: #e1eef5;
            color: #42677c;
        }

        .btn-reply {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 13px;
            border-radius: 8px;
            background: #354c45;
            color: #fff;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: background 0.2s;
        }

        .btn-reply:hover {
            background: #526e62;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #929184;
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
            CORRESPONDENCE · BOOKSTOREYULITA
        </div>

        <header class="intro">
            <div class="intro-icon">💌</div>

            <div>
                <h1>Ruang Pesan.</h1>
                <p>Setiap pesan adalah kesempatan untuk lebih dekat dengan pembaca.</p>
            </div>
        </header>

        <hr class="soft-line">

        <section>
            <div class="section-heading">
                <div>
                    <h2>Kotak masuk</h2>
                    <p>Pesan dan pertanyaan yang dikirim oleh pengguna.</p>
                </div>

                <div class="mail-label">
                    ✉ Korespondensi pengguna
                </div>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>PENGIRIM</th>
                            <th>JUDUL PESAN</th>
                            <th>ISI PESAN</th>
                            <th>TANGGAL</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if ($data && mysqli_num_rows($data) > 0) {
                            while ($row = mysqli_fetch_assoc($data)) {
                                $nama = $row['nama'] ?? '';
                                $inisial = function_exists('mb_substr')
                                    ? mb_substr(trim($nama), 0, 1, 'UTF-8')
                                    : substr(trim($nama), 0, 1);

                                $status = $row['status'] ?? '';
                        ?>
                            <tr>
                                <td>
                                    <span class="number">
                                        <?= sprintf("%02d", $no++); ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="sender">
                                        <div class="avatar">
                                            <?= htmlspecialchars($inisial !== '' ? $inisial : '?'); ?>
                                        </div>

                                        <span class="sender-name">
                                            <?= htmlspecialchars($nama); ?>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="message-title">
                                        <?= htmlspecialchars($row['judul_pesan'] ?? '-'); ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="message-content"><?= htmlspecialchars($row['isi_pesan'] ?? '-'); ?></div>
                                </td>

                                <td>
                                    <div class="date">
                                        <?= htmlspecialchars($row['tanggal'] ?? '-'); ?>
                                    </div>
                                </td>

                                <td>
                                    <?php if ($status == "Baru") { ?>
                                        <span class="status status-baru">
                                            ● Baru
                                        </span>
                                    <?php } elseif ($status == "Dibalas") { ?>
                                        <span class="status status-dibalas">
                                            ✓ Dibalas
                                        </span>
                                    <?php } else { ?>
                                        <span class="status status-lain">
                                            <?= htmlspecialchars($status !== '' ? $status : 'Belum diketahui'); ?>
                                        </span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <a
                                        href="balas_pesan.php?id=<?= (int)$row['id_pesan']; ?>"
                                        class="btn-reply">
                                        ↗ Balas
                                    </a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <span class="emoji">📭</span>
                                    <strong>Belum ada pesan masuk</strong>
                                    <br>
                                    Pesan dari pengguna akan muncul di sini.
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
            Baca pesan pengguna dengan teliti dan gunakan tombol
            <strong>Balas</strong> untuk membuka halaman balasan pesan.
        </div>

    </main>

</body>
</html>