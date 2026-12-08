<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT buku.*, kategori.nama_kategori
     FROM buku
     INNER JOIN kategori
     ON buku.id_kategori = kategori.id_kategori
     ORDER BY id_buku DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Buku | BookstoreYulita</title>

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
            margin-bottom: 34px;
        }

        .intro-icon {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #d8eaf5;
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

        /* JUDUL DAN TOMBOL */
        .list-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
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
            justify-content: center;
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
            min-width: 1050px;
            border-collapse: collapse;
        }

        thead {
            background: #f2efe7;
        }

        th {
            padding: 16px 15px;
            color: #929184;
            text-align: left;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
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

        /* COVER BUKU */
        .book-image {
            display: block;
            width: 58px;
            height: 78px;
            object-fit: cover;
            border-radius: 5px;
            background: #f2efe7;
            border: 1px solid #e8e2d8;
        }

        .no-image {
            width: 58px;
            height: 78px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            background: #e8f0e9;
            font-size: 25px;
        }

        .book-title {
            min-width: 140px;
            max-width: 230px;
            color: #354c45;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.6;
        }

        .category-tag {
            display: inline-block;
            padding: 6px 9px;
            background: #e1eef5;
            color: #42677c;
            border-radius: 7px;
            font-size: 11px;
            white-space: nowrap;
        }

        .price {
            color: #63836b;
            font-weight: 750;
            white-space: nowrap;
        }

        .stock {
            display: inline-block;
            min-width: 35px;
            padding: 6px 9px;
            text-align: center;
            background: #f4efe1;
            color: #81704b;
            border-radius: 7px;
            font-weight: 700;
        }

        .stock-empty {
            background: #f9e3e5;
            color: #b56770;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-edit,
        .action-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 10px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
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
                gap: 13px;
                align-items: flex-start;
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
            <div class="intro-icon">📖</div>

            <div>
                <h1>Arsip Buku.</h1>
                <p>Setiap buku punya cerita, setiap koleksi punya tempat.</p>
            </div>
        </header>

        <hr class="soft-line">

        <section>
            <div class="list-heading">
                <div>
                    <h2>Koleksi buku</h2>
                    <p>Informasi judul, kategori, harga, dan stok buku.</p>
                </div>

                <a href="tambah_buku.php" class="btn-add">
                    <span>＋</span> Tambah Buku
                </a>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>COVER</th>
                            <th>JUDUL BUKU</th>
                            <th>KATEGORI</th>
                            <th>PENULIS</th>
                            <th>PENERBIT</th>
                            <th>HARGA</th>
                            <th>STOK</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if ($data && mysqli_num_rows($data) > 0) {
                            while ($row = mysqli_fetch_assoc($data)) {
                                $gambar = trim($row['gambar'] ?? '');
                                $pathGambar = "../images/buku/" . $gambar;
                        ?>
                            <tr>
                                <td>
                                    <span class="number">
                                        <?= sprintf("%02d", $no++); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($gambar !== '') { ?>
                                        <img
                                            src="<?= htmlspecialchars($pathGambar, ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="Cover <?= htmlspecialchars($row['judul_buku']); ?>"
                                            class="book-image"
                                            loading="lazy"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                        <div class="no-image" style="display:none;">
                                            📚
                                        </div>
                                    <?php } else { ?>
                                        <div class="no-image">📚</div>
                                    <?php } ?>
                                </td>

                                <td>
                                    <div class="book-title">
                                        <?= htmlspecialchars($row['judul_buku']); ?>
                                    </div>
                                </td>

                                <td>
                                    <span class="category-tag">
                                        <?= htmlspecialchars($row['nama_kategori']); ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['penulis']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['penerbit']); ?>
                                </td>

                                <td>
                                    <span class="price">
                                        Rp <?= number_format((float)$row['harga'], 0, ',', '.'); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="stock <?= (int)$row['stok'] <= 0 ? 'stock-empty' : ''; ?>">
                                        <?= (int)$row['stok']; ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="edit_buku.php?id=<?= (int)$row['id_buku']; ?>"
                                            class="action-edit">
                                            ✎ Edit
                                        </a>

                                        <a
                                            href="hapus_buku.php?id=<?= (int)$row['id_buku']; ?>"
                                            class="action-delete"
                                            onclick="return confirm('Yakin ingin menghapus buku ini?')">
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
                                <td colspan="9" class="empty-state">
                                    <span class="emoji">📚</span>
                                    <strong>Belum ada buku di koleksi</strong>
                                    <br>
                                    Tambahkan buku pertama untuk mulai mengisi katalog.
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
            ✦ <strong>Catatan:</strong>
            Pastikan informasi buku, harga, kategori, dan stok selalu diperbarui
            agar katalog BookstoreYulita tetap tertata.
        </div>

    </main>

</body>
</html>