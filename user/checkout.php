<?php

session_start();

include "../config/koneksi.php";

if (
    !isset($_SESSION['role'])
    ||
    $_SESSION['role'] != "user"
) {

    header("location:../login.php");

    exit;
}

// ==========================================
// CEK KERANJANG
// ==========================================

if (
    !isset($_SESSION['cart'])
    ||
    !is_array($_SESSION['cart'])
    ||
    count($_SESSION['cart']) == 0
) {

    echo "

    <script>

        alert('Keranjang masih kosong');

        window.location='katalog.php';

    </script>

    ";

    exit;
}

// ==========================================
// MIGRASI CART LAMA
// ==========================================

$keys = array_keys(
    $_SESSION['cart']
);

if (
    !empty($keys)
    &&
    $keys === range(
        0,
        count($keys) - 1
    )
) {

    $cartBaru = [];

    foreach (
        $_SESSION['cart']
        as
        $idLama
    ) {

        $idLama = (int) $idLama;

        if ($idLama > 0) {

            if (
                !isset($cartBaru[$idLama])
            ) {

                $cartBaru[$idLama] = 1;
            } else {

                $cartBaru[$idLama]++;
            }
        }
    }

    $_SESSION['cart'] = $cartBaru;
}

$id_user
    =
    (int) $_SESSION['id_user'];

// ==========================================
// HITUNG TOTAL DAN VALIDASI STOK
// ==========================================

$total_checkout = 0;

$checkout_items = [];

foreach (
    $_SESSION['cart']
    as
    $id_buku => $jumlah
) {

    $id_buku = (int) $id_buku;

    $jumlah = (int) $jumlah;

    if (
        $id_buku <= 0
        ||
        $jumlah <= 0
    ) {

        continue;
    }

    $data_buku = mysqli_query(

        $conn,

        "SELECT
            id_buku,
            judul_buku,
            harga,
            stok
        FROM buku
        WHERE id_buku='$id_buku'
        LIMIT 1"

    );

    $buku = mysqli_fetch_assoc(
        $data_buku
    );

    if (!$buku) {

        unset(
            $_SESSION['cart'][$id_buku]
        );

        continue;
    }

    $stok
        =
        (int) $buku['stok'];

    // =====================================
    // CEK JUMLAH TIDAK BOLEH > STOK
    // =====================================

    if (
        $jumlah > $stok
    ) {

        echo "

        <script>

            alert(
            'Jumlah buku "
            .
            addslashes(
                $buku['judul_buku']
            )
            .
            " melebihi stok yang tersedia. Silakan periksa keranjang.'
            );

            window.location='keranjang.php';

        </script>

        ";

        exit;
    }

    $harga
        =
        (int) $buku['harga'];

    $subtotal
        =
        $harga * $jumlah;

    $total_checkout
        +=
        $subtotal;

    $checkout_items[] = [

        'id_buku'
        =>
        $id_buku,

        'judul_buku'
        =>
        $buku['judul_buku'],

        'harga'
        =>
        $harga,

        'jumlah'
        =>
        $jumlah,

        'subtotal'
        =>
        $subtotal

    ];
}

// Jika semua barang ternyata invalid

if (
    count($checkout_items) == 0
) {

    echo "

    <script>

        alert('Keranjang masih kosong');

        window.location='katalog.php';

    </script>

    ";

    exit;
}

// ==========================================
// PROSES CHECKOUT
// ==========================================

if (
    isset($_POST['checkout'])
) {

    $metode_pembayaran
        =
        isset($_POST['metode_pembayaran'])

        ? trim(
            $_POST['metode_pembayaran']
        )

        : '';

    // Metode pembayaran yang diperbolehkan

    $metodeDiizinkan = [

        'Transfer Bank',

        'E-Wallet',

        'COD'

    ];

    if (
        !in_array(
            $metode_pembayaran,
            $metodeDiizinkan,
            true
        )
    ) {

        echo "

        <script>

            alert(
                'Metode pembayaran tidak valid'
            );

            window.location='checkout.php';

        </script>

        ";

        exit;
    }

    $tanggal
        =
        date('Y-m-d');

    $status
        =
        "Menunggu Pembayaran";

    $status_pembayaran
        =
        "Belum Bayar";

    // Escape data

    $metode_pembayaran_db
        =
        mysqli_real_escape_string(
            $conn,
            $metode_pembayaran
        );

    $status_db
        =
        mysqli_real_escape_string(
            $conn,
            $status
        );

    $status_pembayaran_db
        =
        mysqli_real_escape_string(
            $conn,
            $status_pembayaran
        );

    // ======================================
    // DATABASE TRANSACTION
    // ======================================

    mysqli_begin_transaction(
        $conn
    );

    try {

        // ==================================
        // SIMPAN PESANAN UTAMA
        // ==================================

        $query = mysqli_query(

            $conn,

            "INSERT INTO pesanan

            (

                id_user,

                tanggal,

                total,

                status,

                metode_pembayaran,

                status_pembayaran

            )

            VALUES

            (

                '$id_user',

                '$tanggal',

                '$total_checkout',

                '$status_db',

                '$metode_pembayaran_db',

                '$status_pembayaran_db'

            )"

        );

        if (!$query) {

            throw new Exception(
                mysqli_error($conn)
            );
        }

        $id_pesanan
            =
            mysqli_insert_id(
                $conn
            );

        // ==================================
        // SIMPAN DETAIL PESANAN
        // ==================================

        foreach (
            $checkout_items
            as
            $item
        ) {

            $id_buku
                =
                (int) $item['id_buku'];

            $jumlah
                =
                (int) $item['jumlah'];

            $query_detail
                =
                mysqli_query(

                    $conn,

                    "INSERT INTO detail_pesanan

                (

                    id_pesanan,

                    id_buku,

                    jumlah

                )

                VALUES

                (

                    '$id_pesanan',

                    '$id_buku',

                    '$jumlah'

                )"

                );

            if (!$query_detail) {

                throw new Exception(
                    mysqli_error($conn)
                );
            }
        }
 // ==================================
// KURANGI STOK BUKU
// ==================================

$query_stok = mysqli_query(
    $conn,
    "UPDATE buku
     SET stok = stok - $jumlah
     WHERE id_buku = $id_buku
     AND stok >= $jumlah"
);

if (!$query_stok || mysqli_affected_rows($conn) !== 1) {
    throw new Exception(
        "Stok buku tidak cukup atau gagal diperbarui."
    );
}

        // Jika semuanya berhasil

        mysqli_commit(
            $conn
        );

        // Kosongkan keranjang

        unset(
            $_SESSION['cart']
        );

        echo "

        <script>

            alert(
                'Pesanan berhasil dibuat, silahkan lakukan pembayaran'
            );

            window.location='pesanan.php';

        </script>

        ";

        exit;
    } catch (Exception $e) {

        // Batalkan jika ada query gagal

        mysqli_rollback(
            $conn
        );

        echo "

        <script>

            alert(
                'Checkout gagal. Silakan coba lagi.'
            );

            window.location='keranjang.php';

        </script>

        ";

        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan | CBI BOOKMART</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        :root {
            --checkout-blue: #B9E5F8;
            --checkout-light: #EDF8FF;
            --checkout-dark: #164B88;
            --checkout-yellow: #FFE58A;
            --checkout-text: #29415E;
            --checkout-muted: #718096;
            --checkout-border: #D8EAF6;
        }

        body {
            background: #F5FAFE;
            color: var(--checkout-text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .content-user {
            width: min(1000px, 94%);
            margin: 35px auto 60px;
        }

        .checkout-heading {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 25px 28px;
            background: linear-gradient(120deg, #DDF3FF, #F1FAFF);
            border: 1px solid var(--checkout-border);
            border-radius: 18px 18px 0 0;
        }

        .checkout-heading-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 55px;
            height: 55px;
            border-radius: 15px;
            background: white;
            font-size: 27px;
        }

        .checkout-heading h1 {
            margin: 0;
            color: var(--checkout-dark);
            font-size: clamp(24px, 3vw, 31px);
        }

        .checkout-heading p {
            margin: 7px 0 0;
            color: #647D96;
            font-size: 14px;
            line-height: 1.6;
        }

        .checkout-panel {
            padding: 26px;
            background: white;
            border: 1px solid var(--checkout-border);
            border-top: none;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 10px 30px rgba(39, 111, 160, .08);
        }

        .checkout-section {
            margin-bottom: 25px;
            padding: 22px;
            border: 1px solid var(--checkout-border);
            border-radius: 14px;
            background: white;
        }

        .checkout-section h2,
        .checkout-section h3 {
            margin-top: 0;
            color: var(--checkout-dark);
        }

        .checkout-section h2 {
            margin-bottom: 18px;
            font-size: 19px;
        }

        .checkout-summary {
            overflow: hidden;
            border: 1px solid var(--checkout-border);
            border-radius: 12px;
        }

        .checkout-summary-heading {
            padding: 16px 18px;
            background: #E7F5FF;
            color: var(--checkout-dark);
            font-size: 17px;
            font-weight: 700;
        }

        .checkout-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 17px 18px;
            border-top: 1px solid #EDF3F8;
        }

        .checkout-item > div {
            min-width: 0;
        }

        .checkout-item strong {
            overflow-wrap: anywhere;
        }

        .checkout-item small {
            display: block;
            margin-top: 6px;
            color: var(--checkout-muted);
            font-size: 13px;
        }

        .checkout-item > strong {
            flex-shrink: 0;
            color: var(--checkout-dark);
            white-space: nowrap;
        }

        .checkout-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 20px 18px;
            background: #FFF9E7;
            border-top: 1px solid #F4E3AC;
        }

        .checkout-total span {
            color: #695727;
            font-weight: 700;
        }

        .checkout-total strong {
            color: var(--checkout-dark);
            font-size: clamp(19px, 3vw, 25px);
            white-space: nowrap;
        }

        .checkout-form {
            margin-top: 26px;
        }

        .checkout-form > label {
            display: block;
            margin-bottom: 10px;
            color: var(--checkout-dark);
            font-size: 15px;
            font-weight: 700;
        }

        .checkout-form select {
            display: block;
            width: 100%;
            min-height: 49px;
            padding: 12px 14px;
            border: 1px solid #C8DFEF;
            border-radius: 10px;
            background: #F9FCFF;
            color: var(--checkout-text);
            font: inherit;
            outline: none;
        }

        .checkout-form select:focus {
            border-color: #68B9E7;
            box-shadow: 0 0 0 3px rgba(104, 185, 231, .16);
        }

        .payment-info {
            margin-top: 24px;
            padding: 22px;
            border: 1px solid var(--checkout-border);
            border-radius: 14px;
            background: #FBFDFF;
        }

        .payment-info > h3 {
            margin: 0 0 8px;
            color: var(--checkout-dark);
            font-size: 19px;
        }

        .payment-intro {
            margin: 0 0 20px;
            color: var(--checkout-muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .payment-card {
            margin-top: 14px;
            padding: 17px;
            border: 1px solid #DFECF5;
            border-radius: 11px;
            background: white;
        }

        .payment-card h4 {
            margin: 0 0 10px;
            color: var(--checkout-dark);
            font-size: 15px;
        }

        .payment-card p {
            margin: 7px 0;
            color: #61758A;
            font-size: 14px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .payment-card strong {
            color: var(--checkout-text);
        }

        .payment-whatsapp {
            background: #F0FAF3;
            border-color: #D6EEDD;
        }

        .payment-number {
            color: #1769AA !important;
            font-size: 20px !important;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .checkout-note {
            margin-top: 18px;
            padding: 13px 15px;
            border-radius: 10px;
            background: #FFF9E7;
            color: #796126;
            font-size: 13px;
            line-height: 1.7;
        }

        .checkout-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 25px;
        }

        .checkout-back,
        .checkout-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 12px 22px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .checkout-back {
            border: 1px solid #83C7EB;
            background: white;
            color: #1769AA;
        }

        .checkout-submit {
            border: 1px solid #F0D16B;
            background: var(--checkout-yellow);
            color: #29415E;
            box-shadow: 0 3px 0 #E8CC65;
        }

        .checkout-back:hover,
        .checkout-submit:hover {
            transform: translateY(-2px);
        }

        .checkout-submit:hover {
            background: #FFDD65;
        }

        @media (max-width: 600px) {
            .content-user {
                margin: 22px auto 35px;
            }

            .checkout-heading {
                padding: 19px 15px;
                gap: 12px;
            }

            .checkout-heading-icon {
                width: 45px;
                height: 45px;
                font-size: 23px;
            }

            .checkout-panel {
                padding: 13px;
            }

            .checkout-section {
                padding: 14px;
            }

            .checkout-item {
                align-items: flex-start;
                padding: 14px 12px;
                gap: 10px;
                font-size: 13px;
            }

            .checkout-total {
                padding: 16px 12px;
            }

            .payment-info {
                padding: 14px;
            }

            .checkout-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .checkout-back,
            .checkout-submit {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body>

<?php include "../template/navbar.php"; ?>

<main class="content-user">

    <header class="checkout-heading">
        <div class="checkout-heading-icon">🛍️</div>
        <div>
            <h1>Checkout Pesanan</h1>
            <p>Periksa pesanan dan pilih metode pembayaran sebelum melanjutkan.</p>
        </div>
    </header>

    <div class="checkout-panel">

        <section class="checkout-section">
            <h2>📚 Ringkasan Pesanan</h2>

            <div class="checkout-summary">
                <div class="checkout-summary-heading">
                    Buku yang kamu pesan
                </div>

                <?php foreach ($checkout_items as $item): ?>
                    <div class="checkout-item">
                        <div>
                            <strong>
                                <?= htmlspecialchars($item['judul_buku']); ?>
                            </strong>

                            <small>
                                <?= (int)$item['jumlah']; ?> buku
                                × Rp <?= number_format($item['harga'], 0, ',', '.'); ?>
                            </small>
                        </div>

                        <strong>
                            Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?>
                        </strong>
                    </div>
                <?php endforeach; ?>

                <div class="checkout-total">
                    <span>Total Pembayaran</span>
                    <strong>
                        Rp <?= number_format($total_checkout, 0, ',', '.'); ?>
                    </strong>
                </div>
            </div>

            <form method="POST" class="checkout-form">

                <label for="metode_pembayaran">
                    💳 Metode Pembayaran
                </label>

                <select
                    name="metode_pembayaran"
                    id="metode_pembayaran"
                    required>

                    <option value="">-- Pilih Pembayaran --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="E-Wallet">E-Wallet</option>
                    <option value="COD">COD (Bayar di Tempat)</option>

                </select>

                <section class="payment-info">
                    <h3>Informasi Pembayaran</h3>
                    <p class="payment-intro">
                        Silakan periksa informasi berikut sesuai metode pembayaran
                        yang kamu pilih.
                    </p>

                    <div class="payment-card payment-whatsapp">
                        <h4>📱 Kirim Bukti Pembayaran</h4>
                        <p>
                            Setelah melakukan pembayaran, kirim bukti transfer
                            melalui WhatsApp Admin. Cantumkan nama pemesan dan
                            nomor pesanan agar transaksi dapat segera diproses.
                        </p>
                        <p>Nomor WhatsApp Admin:</p>
                        <p class="payment-number">0857-6688-9900</p>
                    </div>

                    <div class="payment-card">
                        <h4>🏦 Transfer Bank</h4>
                        <p>Bank: <strong>BCA</strong></p>
                        <p>
                            No. rekening:
                            <strong>1234567890</strong>
                        </p>
                        <p>
                            Atas nama:
                            <strong>CBI BOOKMART Indonesia</strong>
                        </p>
                    </div>

                    <div class="payment-card">
                        <h4>📲 E-Wallet</h4>
                        <p>DANA / OVO</p>
                        <p>
                            Nomor:
                            <strong>081234567890</strong>
                        </p>
                    </div>

                    <div class="payment-card">
                        <h4>📦 COD (Cash On Delivery)</h4>
                        <p>
                            Pembayaran dilakukan ketika buku diterima.
                            Pastikan kamu mengikuti petunjuk pengiriman dari toko.
                        </p>
                    </div>

                    <div class="checkout-note">
                        💡 Pastikan metode pembayaran yang kamu pilih sudah benar
                        sebelum menekan tombol Konfirmasi Pesanan.
                    </div>
                </section>

                <div class="checkout-actions">
                    <a href="keranjang.php" class="checkout-back">
                        ← Kembali ke Keranjang
                    </a>

                    <button
                        class="checkout-submit"
                        name="checkout"
                        type="submit">
                        ✓ Konfirmasi Pesanan
                    </button>
                </div>

            </form>
        </section>

    </div>
</main>

</body>
</html>