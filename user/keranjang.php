<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header("location:../login.php");
    exit;
}

// Pastikan session cart tersedia
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Migrasi format cart lama menjadi id_buku => jumlah
if (!empty($_SESSION['cart'])) {
    $keys = array_keys($_SESSION['cart']);
    $isSequential = ($keys === range(0, count($keys) - 1));

    if ($isSequential) {
        $cartBaru = [];

        foreach ($_SESSION['cart'] as $idLama) {
            $idLama = (int) $idLama;

            if ($idLama > 0) {
                if (!isset($cartBaru[$idLama])) {
                    $cartBaru[$idLama] = 1;
                } else {
                    $cartBaru[$idLama]++;
                }
            }
        }

        $_SESSION['cart'] = $cartBaru;
    }
}

// Proses tombol tambah dan kurang
if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $id = (int) $_GET['id'];

    if ($id > 0 && isset($_SESSION['cart'][$id])) {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_buku, stok FROM buku WHERE id_buku = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $bukuCek = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($bukuCek) {
            $stok = (int) $bukuCek['stok'];

            if ($action === 'plus') {
                if ($_SESSION['cart'][$id] < $stok) {
                    $_SESSION['cart'][$id]++;
                } else {
                    $_SESSION['cart_message'] =
                        "Jumlah buku sudah mencapai stok yang tersedia.";
                }
            }

            if ($action === 'minus') {
                $_SESSION['cart'][$id]--;

                if ($_SESSION['cart'][$id] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
    }

    header("location:keranjang.php");
    exit;
}

// Tambah buku melalui URL lama: keranjang.php?id=1
if (isset($_GET['id']) && !isset($_GET['action'])) {
    $id = (int) $_GET['id'];

    if ($id > 0) {
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_buku, stok FROM buku WHERE id_buku = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $bukuCek = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($bukuCek) {
            $stok = (int) $bukuCek['stok'];

            if ($stok <= 0) {
                $_SESSION['cart_message'] = "Maaf, stok buku sedang habis.";
            } elseif (!isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] = 1;
            } elseif ($_SESSION['cart'][$id] < $stok) {
                $_SESSION['cart'][$id]++;
            } else {
                $_SESSION['cart_message'] =
                    "Jumlah buku sudah mencapai stok yang tersedia.";
            }
        }
    }

    header("location:keranjang.php");
    exit;
}

// Ambil detail buku yang ada di keranjang
$items = [];
$total = 0;

foreach ($_SESSION['cart'] as $id => $jumlah) {
    $id = (int) $id;
    $jumlah = (int) $jumlah;

    if ($id <= 0 || $jumlah <= 0) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_buku, judul_buku, harga, stok
         FROM buku WHERE id_buku = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $buku = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$buku) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $stok = (int) $buku['stok'];

    // Sesuaikan jumlah keranjang jika stok berubah
    if ($stok <= 0) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    if ($jumlah > $stok) {
        $jumlah = $stok;
        $_SESSION['cart'][$id] = $jumlah;
    }

    $buku['jumlah'] = $jumlah;
    $buku['subtotal'] = (int) $buku['harga'] * $jumlah;

    $total += $buku['subtotal'];
    $items[] = $buku;
}

$hasItems = !empty($items);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja | CBI BOOKMART</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        :root {
            --cart-blue: #B9E5F8;
            --cart-blue-light: #EDF9FF;
            --cart-blue-dark: #1769AA;
            --cart-yellow: #FFE58A;
            --cart-yellow-light: #FFF9E6;
            --cart-white: #FFFFFF;
            --cart-text: #203B63;
            --cart-muted: #718096;
            --cart-border: #D5EAF7;
            --cart-shadow: 0 10px 30px rgba(39, 111, 160, .09);
        }

        body {
            background: #F5FAFE;
            color: var(--cart-text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .content-user {
            width: min(1120px, 94%);
            margin: 38px auto 60px;
            min-height: 65vh;
        }

        .cart-heading {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 24px 28px;
            background: linear-gradient(115deg, #DDF3FF, #F1FAFF);
            border: 1px solid var(--cart-border);
            border-radius: 18px 18px 0 0;
        }

        .cart-heading-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            background: white;
            border-radius: 15px;
            font-size: 28px;
            box-shadow: 0 4px 12px #1769aa12;
        }

        .cart-heading h1 {
            margin: 0;
            font-size: clamp(23px, 3vw, 32px);
            color: #164B88;
        }

        .cart-subtitle {
            margin: 5px 0 0;
            color: var(--cart-muted);
            font-size: 14px;
        }

        .cart-panel {
            background: var(--cart-white);
            padding: 26px;
            border: 1px solid var(--cart-border);
            border-top: none;
            border-radius: 0 0 18px 18px;
            box-shadow: var(--cart-shadow);
        }

        .cart-alert {
            margin-bottom: 20px;
            padding: 14px 17px;
            border-radius: 12px;
            background: var(--cart-yellow-light);
            border: 1px solid #F5D979;
            color: #795B0B;
            font-size: 14px;
        }

        .cart-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--cart-border);
            border-radius: 13px;
        }

        .cart-table {
            width: 100%;
            min-width: 680px;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
        }

        .cart-table th {
            padding: 17px 14px;
            background: #E6F5FF;
            color: #20568D;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid var(--cart-border);
            white-space: nowrap;
        }

        .cart-table td {
            padding: 20px 14px;
            text-align: center;
            border-bottom: 1px solid #EDF3F8;
            font-size: 14px;
        }

        .cart-table tbody tr:last-child td {
            border-bottom: none;
        }

        .cart-table tbody tr:not(.cart-total-row):hover {
            background: #FAFDFF;
        }

        .cart-table td:first-child {
            text-align: left;
        }

        .book-name {
            color: #214C7B;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
        }

        .cart-stock {
            display: inline-block;
            margin-top: 6px;
            color: #74869A;
            font-size: 12px;
        }

        .qty-control {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 5px 7px;
            border: 1px solid #D2E8F7;
            border-radius: 10px;
            background: #F8FCFF;
        }

        .qty-btn {
            display: grid;
            place-items: center;
            width: 27px;
            height: 27px;
            border-radius: 7px;
            background: var(--cart-blue);
            color: #145B91;
            font-size: 19px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .qty-btn:hover {
            background: #8CD2F2;
        }

        .qty-number {
            min-width: 15px;
            font-weight: 700;
        }

        .price-text {
            white-space: nowrap;
            font-weight: 600;
        }

        .action-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 12px;
            background: #FFF0F0;
            color: #D34455;
            border: 1px solid #FFD9DD;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .action-delete:hover {
            background: #FFDEE1;
        }

        .cart-total-row td {
            background: var(--cart-yellow-light);
            border-top: 1px solid #F5E2A5;
            padding: 22px 18px;
        }

        .cart-total-label {
            color: #5E512B;
            font-size: 16px;
            font-weight: 700;
        }

        .cart-grand-total {
            color: #174C89;
            font-size: clamp(18px, 2.5vw, 23px);
            font-weight: 800;
            white-space: nowrap;
        }

        .cart-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 25px;
        }

        .cart-actions-right {
            display: flex;
            gap: 12px;
        }

        .cart-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 47px;
            padding: 12px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .2s, box-shadow .2s;
        }

        .cart-btn:hover {
            transform: translateY(-2px);
        }

        .btn-secondary-cart {
            background: white;
            color: #1769AA;
            border: 1.5px solid #65B7E8;
        }

        .btn-checkout-cart {
            background: var(--cart-yellow);
            color: #28435F;
            border: 1px solid #F3D56C;
            box-shadow: 0 4px 0 #E8CC65;
        }

        .btn-checkout-cart:hover {
            background: #FFDC62;
        }

        .empty-cart-box {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-cart-icon {
            width: 85px;
            height: 85px;
            display: grid;
            place-items: center;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #E8F7FF;
            font-size: 39px;
        }

        .empty-cart-box h2 {
            margin: 0 0 8px;
            color: #20568D;
        }

        .empty-cart-box p {
            margin: 0 0 22px;
            color: var(--cart-muted);
        }

        @media (max-width: 650px) {
            .content-user {
                width: 94%;
                margin: 22px auto 35px;
            }

            .cart-heading {
                padding: 20px 16px;
                gap: 12px;
            }

            .cart-heading-icon {
                width: 45px;
                height: 45px;
                font-size: 23px;
            }

            .cart-panel {
                padding: 14px;
            }

            .cart-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .cart-actions-right {
                width: 100%;
            }

            .cart-btn {
                flex: 1;
                padding: 12px 10px;
                font-size: 13px;
            }

            .cart-total-row td {
                padding: 17px 10px;
            }
        }
    </style>
</head>

<body>

<?php include "../template/navbar.php"; ?>

<main class="content-user">

    <div class="cart-heading">
        <div class="cart-heading-icon">🛒</div>
        <div>
            <h1>Keranjang Belanja</h1>
            <p class="cart-subtitle">
                Periksa buku pilihanmu sebelum melanjutkan belanja.
            </p>
        </div>
    </div>

    <section class="cart-panel">

        <?php if (isset($_SESSION['cart_message'])): ?>
            <div class="cart-alert" role="status">
                ⚠️ <?= htmlspecialchars($_SESSION['cart_message']); ?>
            </div>
            <?php unset($_SESSION['cart_message']); ?>
        <?php endif; ?>

        <?php if ($hasItems): ?>

            <div class="cart-wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($items as $index => $buku): ?>
                            <tr>
                                <td><?= $index + 1; ?></td>

                                <td>
                                    <div class="book-name">
                                        <?= htmlspecialchars($buku['judul_buku']); ?>
                                    </div>
                                    <div class="cart-stock">
                                        Stok tersedia: <?= (int) $buku['stok']; ?>
                                    </div>
                                </td>

                                <td class="price-text">
                                    Rp <?= number_format((float)$buku['harga'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <div class="qty-control">
                                        <a
                                            href="keranjang.php?action=minus&id=<?= (int)$buku['id_buku']; ?>"
                                            class="qty-btn"
                                            aria-label="Kurangi jumlah">−</a>

                                        <span class="qty-number">
                                            <?= (int)$buku['jumlah']; ?>
                                        </span>

                                        <a
                                            href="keranjang.php?action=plus&id=<?= (int)$buku['id_buku']; ?>"
                                            class="qty-btn"
                                            aria-label="Tambah jumlah">+</a>
                                    </div>
                                </td>

                                <td class="price-text">
                                    Rp <?= number_format((float)$buku['subtotal'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <a
                                        href="hapus_cart.php?id=<?= (int)$buku['id_buku']; ?>"
                                        class="action-delete"
                                        onclick="return confirm('Hapus buku ini dari keranjang?')">
                                        🗑 Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="cart-total-row">
                            <td colspan="4" class="cart-total-label">
                                Total Belanja
                            </td>
                            <td colspan="2">
                                <span class="cart-grand-total">
                                    Rp <?= number_format($total, 0, ',', '.'); ?>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="cart-actions">
                <a href="katalog.php" class="cart-btn btn-secondary-cart">
                    ← Lanjut Belanja
                </a>

                <div class="cart-actions-right">
                    <a href="checkout.php" class="cart-btn btn-checkout-cart">
                        🛒 Checkout →
                    </a>
                </div>
            </div>

        <?php else: ?>

            <div class="empty-cart-box">
                <div class="empty-cart-icon">📚</div>
                <h2>Keranjangmu masih kosong</h2>
                <p>Yuk, temukan buku menarik untuk menemani harimu!</p>

                <a href="katalog.php" class="cart-btn btn-checkout-cart">
                    Jelajahi Katalog →
                </a>
            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>