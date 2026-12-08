```php
<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("location:../login.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT * FROM users ORDER BY id_user DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data User | BookstoreYulita</title>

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
            background: #e5e0f2;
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

        /* JUDUL DAFTAR */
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

        .member-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border-radius: 9px;
            background: #e1eef5;
            color: #42677c;
            font-size: 12px;
            font-weight: 700;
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
            min-width: 850px;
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

        /* IDENTITAS USER */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 160px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 13px;
            background: #f5e5d5;
            color: #8b6a4b;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .avatar.admin-avatar {
            background: #e5e0f2;
            color: #76629b;
        }

        .user-name {
            color: #354c45;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .email {
            color: #718a98;
            overflow-wrap: anywhere;
        }

        .address {
            min-width: 170px;
            max-width: 280px;
            color: #858c80;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        /* BADGE ROLE */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 750;
        }

        .role-admin {
            background: #e5e0f2;
            color: #76629b;
        }

        .role-user {
            background: #e1eef5;
            color: #42677c;
        }

        /* AKSI */
        .action-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 12px;
            border-radius: 8px;
            background: #f9e3e5;
            color: #b56770;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            transition: 0.2s;
        }

        .action-delete:hover {
            background: #f4d1d6;
        }

        .protected-label {
            color: #aaa698;
            font-size: 12px;
            font-style: italic;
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

            .list-heading {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <?php include "../template/sidebar.php"; ?>

    <main class="content">

        <div class="top-label">
            MEMBERSHIP · BOOKSTOREYULITA
        </div>

        <header class="intro">
            <div class="intro-icon">👥</div>

            <div>
                <h1>Ruang Anggota.</h1>
                <p>Mengenal pembaca, merawat komunitas pecinta buku.</p>
            </div>
        </header>

        <hr class="soft-line">

        <section>
            <div class="list-heading">
                <div>
                    <h2>Daftar pengguna</h2>
                    <p>Informasi akun yang terdaftar di BookstoreYulita.</p>
                </div>

                <div class="member-label">
                    ♧ Data anggota
                </div>
            </div>

            <div class="table-box">
                <table>
                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>NAMA PENGGUNA</th>
                            <th>EMAIL</th>
                            <th>ALAMAT</th>
                            <th>ROLE</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if ($data && mysqli_num_rows($data) > 0) {
                            while ($row = mysqli_fetch_assoc($data)) {
                                $role = $row['role'] ?? '';
                                $nama = $row['nama'] ?? '';
                                $inisial = function_exists('mb_substr')
                                    ? mb_substr(trim($nama), 0, 1, 'UTF-8')
                                    : substr(trim($nama), 0, 1);
                        ?>
                            <tr>
                                <td>
                                    <span class="number">
                                        <?= sprintf("%02d", $no++); ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="user-profile">
                                        <div class="avatar <?= $role == 'admin' ? 'admin-avatar' : ''; ?>">
                                            <?= htmlspecialchars($inisial !== '' ? $inisial : '?'); ?>
                                        </div>

                                        <span class="user-name">
                                            <?= htmlspecialchars($nama); ?>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="email">
                                        <?= htmlspecialchars($row['email'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="address">
                                        <?= htmlspecialchars($row['alamat'] ?? '-'); ?>
                                    </div>
                                </td>

                                <td>
                                    <?php if ($role == "admin") { ?>
                                        <span class="role-badge role-admin">
                                            ✦ Admin
                                        </span>
                                    <?php } else { ?>
                                        <span class="role-badge role-user">
                                            ♡ User
                                        </span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php if ($role != "admin") { ?>
                                        <a
                                            href="hapus_user.php?id=<?= (int)$row['id_user']; ?>"
                                            class="action-delete"
                                            onclick="return confirm('Yakin ingin menghapus user ini?')">
                                            Hapus
                                        </a>
                                    <?php } else { ?>
                                        <span class="protected-label">
                                            Akun terlindungi
                                        </span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <span class="emoji">👥</span>
                                    <strong>Belum ada pengguna</strong>
                                    <br>
                                    Data anggota akan muncul di sini.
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
            Jaga kerahasiaan informasi pengguna. Akun admin tidak menyediakan
            tombol hapus pada halaman ini untuk membantu mencegah penghapusan
            akun pengelola secara tidak sengaja.
        </div>

    </main>

</body>
</html>
```