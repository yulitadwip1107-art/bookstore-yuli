<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Kategori | BookstoreYulita</title>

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
            max-width: 1250px;
            margin: auto;
            padding: 38px 42px;
        }

        /* HEADER */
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
            margin-bottom: 36px;
        }

        .intro-icon {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 18px;
            background: #d8eaf5;
            font-size: 30px;
        }

        .intro h1 {
            margin: 0 0 7px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 500;
            letter-spacing: -1px;
            color: #354c45;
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
            margin: 0 0 34px;
        }

        /* JUDUL DAFTAR */
        .list-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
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

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 18px;
            background: #f4d879;
            color: #5c4c22;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: #ecd06a;
            transform: translateY(-2px);
        }

        /* TABEL */
        .table-box {
            overflow-x: auto;
            background: #fff;
            border: 1px solid #e8e2d8;
            border-radius: 14px;
        }

        table {
            width: 100%;
            min-width: 490px;
            border-collapse: collapse;
        }

        thead {
            background: #f2efe7;
        }

        th {
            padding: 17px 22px;
            color: #929184;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        td {
            padding: 19px 22px;
            border-top: 1px solid #eee9e0;
            font-size: 14px;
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
            font-size: 19px;
        }

        .category-name {
            color: #354c45;
            font-weight: 650;
        }

        .category-subtitle {
            display: block;
            margin-top: 5px;
            color: #aaa698;
            font-size: 11px;
            font-weight: 400;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-edit,
        .action-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 11px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 650;
            transition: 0.2s;
        }

        .action-edit {
            color: #42677c;
            background: #e1eef5;
        }

        .action-edit:hover {
            background: #cfe4f0;
        }

        .action-delete {
            color: #b56770;
            background: #f9e3e5;
        }

        .action-delete:hover {
            background: #f4d1d6;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #929184;
        }

        .empty-state .emoji {
            display: block;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .empty-state strong {
            color: #354c45;
        }

        .empty-state p {
            font-size: 13px;
        }

        /* CATATAN BAWAH */
        .bottom-note {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-top: 25px;
            padding: 18px 20px;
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
                padding: 25px 17px;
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

            .list-heading {
                align-items: flex-start;
            }

            .btn-add {
                width: 100%;
                justify-content: center;
            }

            th, td {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <?php include "../template/sidebar.php"; ?>

    <main class="content">

        <div class="top-label">
            KOLEKSI · BOOKSTOREYULITA
        </div>

        <header class="intro">
            <div class="intro-icon">📚</div>

            <div>
                <h1>Ruang Kategori.</h1>
                <p>Kelompokkan cerita, temukan dunia baru.</p>
            </div>
        </header>

        <hr class="soft-line">

        <section>
            <div class="list-heading">
                <div>
                    <h2>Daftar kategori</h2>
                    <p>Kelola kategori koleksi bukumu.</p>
                </div>

                <a href="tambah_kategori.php" class="btn-add">
                    <span>＋</span>
                    Tambah Kategori
                </a>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 90px;">NO.</th>
                            <th>NAMA KATEGORI</th>
                            <th style="width: 190px;">AKSI</th>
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
                                    <span class="category-name">
                                        <?= htmlspecialchars($row['nama_kategori']); ?>
                                    </span>
                                    <span class="category-subtitle">
                                        Kategori koleksi
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="edit_kategori.php?id=<?= (int)$row['id_kategori']; ?>"
                                            class="action-edit">
                                            ✎ Edit
                                        </a>

                                        <a
                                            href="hapus_kategori.php?id=<?= (int)$row['id_kategori']; ?>"
                                            class="action-delete"
                                            onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            ♧ Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="3" class="empty-state">
                                    <span class="emoji">📖</span>
                                    <strong>Belum ada kategori</strong>
                                    <p>Tambahkan kategori pertama untuk koleksi bukumu.</p>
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
            <span>✦</span>
            <div>
                <strong>Catatan kecil</strong><br>
                Gunakan nama kategori yang jelas dan konsisten supaya
                pengunjung lebih mudah menemukan buku yang mereka cari.
            </div>
        </div>

    </main>

</body>
</html>