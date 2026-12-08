```php
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 255px;
        height: 100vh;
        padding: 27px 17px;
        background: #354c45;
        color: #fff;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        z-index: 1000;
        box-shadow: 4px 0 20px rgba(53, 76, 69, 0.08);
    }

    .sidebar-logo {
        padding: 8px 10px 25px;
        margin-bottom: 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        color: #f4e5a8;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 19px;
        font-weight: bold;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    .sidebar .menu {
        display: flex;
        flex-direction: column;
        gap: 7px;
        flex: 1;
    }

    .sidebar .menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 13px 14px;
        border-radius: 10px;
        color: #e7ece6;
        font-family: "Segoe UI", Arial, sans-serif;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .sidebar .menu a:hover {
        background: #465f54;
        color: #f4e5a8;
        transform: translateX(3px);
    }

    .sidebar .menu a.active {
        background: #f4e5a8;
        color: #354c45;
        font-weight: 700;
    }

    .sidebar .menu a.logout {
        margin-top: auto;
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #f5d9d9;
    }

    .sidebar .menu a.logout:hover {
        background: #684d4d;
        color: #fff;
    }

    /* Geser konten ke kanan sidebar */
    body {
        margin: 0;
        min-height: 100vh;
    }

    .content {
        margin-left: 255px !important;
        width: auto;
        max-width: none !important;
        padding: 38px 35px;
    }

    /* Tampilan layar kecil */
    @media (max-width: 768px) {
        .sidebar {
            width: 76px;
            padding: 20px 9px;
        }

        .sidebar-logo {
            padding: 8px 0 20px;
            font-size: 0;
            text-align: center;
        }

        .sidebar-logo::after {
            content: "📚";
            font-size: 25px;
        }

        .sidebar .menu {
            gap: 9px;
        }

        .sidebar .menu a {
            justify-content: center;
            padding: 13px 5px;
            font-size: 0;
            gap: 0;
            overflow: hidden;
        }

        .sidebar .menu a::first-letter {
            font-size: 20px;
        }

        .sidebar .menu a:hover {
            transform: none;
        }

        .content {
            margin-left: 76px !important;
            padding: 24px 14px;
        }
    }
</style>

<aside class="sidebar">

    <div class="sidebar-logo">
        📚 CBI BOOKMART
    </div>

    <nav class="menu">

        <a href="index.php"
           class="<?= $current_page == 'index.php' ? 'active' : ''; ?>">
            🏠 Dashboard
        </a>

        <a href="kategori.php"
           class="<?= $current_page == 'kategori.php' ? 'active' : ''; ?>">
            📂 Kategori Buku
        </a>

        <a href="buku.php"
           class="<?= in_array($current_page, ['buku.php', 'data_buku.php']) ? 'active' : ''; ?>">
            📚 Data Buku
        </a>

        <a href="pesanan.php"
           class="<?= $current_page == 'pesanan.php' ? 'active' : ''; ?>">
            🛒 Pesanan
        </a>

        <a href="user.php"
           class="<?= $current_page == 'user.php' ? 'active' : ''; ?>">
            👥 User
        </a>

        <a href="pesan.php"
           class="<?= $current_page == 'pesan.php' ? 'active' : ''; ?>">
            📩 Pesan User
        </a>

        <a href="pemasukan.php"
           class="<?= $current_page == 'pemasukan.php' ? 'active' : ''; ?>">
            💰 Pemasukan
        </a>

        <a href="../logout.php" class="logout">
            🚪 Logout
        </a>

    </nav>

</aside>
```