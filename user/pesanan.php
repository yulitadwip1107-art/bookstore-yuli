<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "user") {
    header("location:../login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM pesanan WHERE id_user = ? ORDER BY id_pesanan DESC"
);
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusClass($status) {
    switch (strtolower(trim((string)$status))) {
        case 'selesai':
        case 'sudah bayar':
            return 'status-success';
        case 'dikirim':
            return 'status-shipping';
        case 'belum bayar':
            return 'status-unpaid';
        case 'menunggu pembayaran':
            return 'status-pending';
        default:
            return 'status-process';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya | CBI BOOKMART</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        :root {
            --order-blue: #B9E5F8;
            --order-light: #EDF8FF;
            --order-dark: #164B88;
            --order-yellow: #FFE58A;
            --order-text: #29415E;
            --order-muted: #718096;
            --order-border: #D8EAF6;
        }

        body {
            background: #F5FAFE;
            color: var(--order-text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .content-user {
            width: min(1000px, 94%);
            margin: 35px auto 60px;
        }

        .orders-heading {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 25px 28px;
            background: linear-gradient(120deg, #DDF3FF, #F1FAFF);
            border: 1px solid var(--order-border);
            border-radius: 18px 18px 0 0;
        }

        .orders-icon {
            width: 55px;
            height: 55px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: white;
            font-size: 27px;
        }

        .orders-heading h1 {
            margin: 0;
            color: var(--order-dark);
            font-size: clamp(24px, 3vw, 31px);
        }

        .orders-heading p {
            margin: 7px 0 0;
            color: var(--order-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .orders-content {
            padding: 25px;
            background: white;
            border: 1px solid var(--order-border);
            border-top: none;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 10px 30px rgba(39, 111, 160, .08);
        }

        .orders-count {
            margin: 0 0 20px;
            color: var(--order-muted);
            font-size: 14px;
        }

        .order-card {
            margin-bottom: 20px;
            overflow: hidden;
            background: white;
            border: 1px solid var(--order-border);
            border-radius: 14px;
            transition: box-shadow .2s, transform .2s;
        }

        .order-card:last-child {
            margin-bottom: 0;
        }

        .order-card:hover {
            box-shadow: 0 7px 20px rgba(39, 111, 160, .09);
        }

        .order-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 18px 21px;
            background: #EAF7FF;
            border-bottom: 1px solid var(--order-border);
        }

        .order-card-header h2 {
            margin: 0;
            color: var(--order-dark);
            font-size: 18px;
        }

        .order-date {
            margin-top: 5px;
            color: var(--order-muted);
            font-size: 13px;
        }

        .order-card-body {
            padding: 20px 21px;
        }

        .order-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .info-label {
            display: block;
            margin-bottom: 7px;
            color: var(--order-muted);
            font-size: 13px;
        }

        .info-value {
            color: var(--order-text);
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .order-total {
            color: var(--order-dark);
            font-size: 20px;
            font-weight: 800;
        }

        .order-divider {
            height: 1px;
            margin: 21px 0;
            background: #E8F0F6;
            border: 0;
        }

        .order-statuses {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .status-group {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 9px;
        }

        .status-label {
            color: var(--order-muted);
            font-size: 13px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.4;
        }

        .status-success {
            background: #E5F8EC;
            color: #247443;
        }

        .status-shipping {
            background: #E5F3FF;
            color: #1769AA;
        }

        .status-unpaid {
            background: #FFF0EE;
            color: #C54D42;
        }

        .status-pending {
            background: #FFF5D9;
            color: #8B6813;
        }

        .status-process {
            background: #F0EDFF;
            color: #6650A4;
        }

        .order-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px 21px;
            background: #FBFDFF;
            border-top: 1px solid #E8F0F6;
        }

        .order-footer-note {
            color: var(--order-muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .order-detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 17px;
            border: 1px solid #F0D16B;
            border-radius: 10px;
            background: var(--order-yellow);
            color: #29415E;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .order-detail-btn:hover {
            background: #FFDD65;
            transform: translateY(-2px);
        }

        .empty-orders {
            padding: 48px 20px;
            text-align: center;
        }

        .empty-orders-icon {
            display: grid;
            place-items: center;
            width: 80px;
            height: 80px;
            margin: 0 auto 17px;
            border-radius: 50%;
            background: #EAF7FF;
            font-size: 36px;
        }

        .empty-orders h2 {
            margin: 0 0 9px;
            color: var(--order-dark);
            font-size: 22px;
        }

        .empty-orders p {
            margin: 0 0 22px;
            color: var(--order-muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .orders-catalog-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 20px;
            border-radius: 10px;
            background: var(--order-yellow);
            color: var(--order-text);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .content-user {
                margin: 22px auto 35px;
            }

            .orders-heading {
                padding: 19px 15px;
                gap: 12px;
            }

            .orders-icon {
                width: 45px;
                height: 45px;
                font-size: 23px;
            }

            .orders-content {
                padding: 13px;
            }

            .order-card-header,
            .order-card-body,
            .order-card-footer {
                padding: 15px;
            }

            .order-info,
            .order-statuses {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .order-total {
                font-size: 19px;
            }

            .order-card-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .order-detail-btn {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body>

<?php include "../template/navbar.php"; ?>

<main class="content-user">

    <header class="orders-heading">
        <div class="orders-icon">📦</div>
        <div>
            <h1>Pesanan Saya</h1>
            <p>Pantau status pesanan buku kamu dengan mudah.</p>
        </div>
    </header>

    <section class="orders-content">

        <?php if (mysqli_num_rows($data) > 0): ?>

            <p class="orders-count">
                Berikut daftar pesanan yang pernah kamu buat.
            </p>

            <?php while ($row = mysqli_fetch_assoc($data)): ?>

                <article class="order-card">

                    <div class="order-card-header">
                        <div>
                            <h2>
                                Pesanan #<?= (int)$row['id_pesanan']; ?>
                            </h2>
                            <div class="order-date">
                                📅 Tanggal:
                                <?= e($row['tanggal']); ?>
                            </div>
                        </div>

                        <span class="status-badge <?= statusClass($row['status']); ?>">
                            <?= e($row['status']); ?>
                        </span>
                    </div>

                    <div class="order-card-body">

                        <div class="order-info">

                            <div>
                                <span class="info-label">Total Pembayaran</span>
                                <div class="order-total">
                                    Rp <?= number_format((float)$row['total'], 0, ',', '.'); ?>
                                </div>
                            </div>

                            <div>
                                <span class="info-label">Metode Pembayaran</span>
                                <div class="info-value">
                                    💳 <?= e($row['metode_pembayaran']); ?>
                                </div>
                            </div>

                        </div>

                        <hr class="order-divider">

                        <div class="order-statuses">

                            <div class="status-group">
                                <span class="status-label">Status Pembayaran</span>

                                <span class="status-badge <?= statusClass($row['status_pembayaran']); ?>">
                                    <?= e($row['status_pembayaran']); ?>
                                </span>
                            </div>

                            <div class="status-group">
                                <span class="status-label">Status Pesanan</span>

                                <span class="status-badge <?= statusClass($row['status']); ?>">
                                    <?= e($row['status']); ?>
                                </span>
                            </div>

                        </div>

                    </div>

                    <footer class="order-card-footer">
                        <span class="order-footer-note">
                            Lihat detail untuk informasi lengkap pesananmu.
                        </span>

                        <a
                            href="detail_pesanan.php?id=<?= (int)$row['id_pesanan']; ?>"
                            class="order-detail-btn">
                            Lihat Detail →
                        </a>
                    </footer>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-orders">
                <div class="empty-orders-icon">📚</div>
                <h2>Belum Ada Pesanan</h2>
                <p>
                    Kamu belum memiliki pesanan buku.<br>
                    Yuk, temukan buku favoritmu di katalog!
                </p>

                <a href="katalog.php" class="orders-catalog-btn">
                    Jelajahi Katalog →
                </a>
            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
<?php
mysqli_stmt_close($stmt);
?>