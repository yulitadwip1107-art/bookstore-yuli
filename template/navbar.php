<?php

if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

?>
<style>
    /* NAVBAR BAGIAN ATAS */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 40px;
    background-color: #ffffff;
    width: 100%;
    box-sizing: border-box;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    flex-wrap: wrap;
    gap: 20px;
}

/* LOGO BOOKSTORE */
.navbar .logo {
    font-size: 22px;
    font-weight: bold;
    color: #263746;
    white-space: nowrap;
}

/* MENU HORIZONTAL */
.navbar .nav-menu {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: flex-end;
    gap: 25px;
    list-style: none;
    margin: 0;
    padding: 0;
}

/* LINK MENU */
.navbar .nav-menu li a {
    display: block;
    text-decoration: none;
    color: #263746;
    font-size: 15px;
    font-weight: 600;
    white-space: nowrap;
    transition: color 0.3s ease;
}

.navbar .nav-menu li a:hover {
    color: #4c9fc4;
}

/* RESPONSIVE UNTUK HP */
@media (max-width: 700px) {
    .navbar {
        justify-content: center;
        padding: 16px 20px;
    }

    .navbar .nav-menu {
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }
}
</style>

<nav class="navbar">

    <div class="logo">

        📚 CBI BOOKMART

    </div>

    <ul class="nav-menu">

        <li>

            <a href="../user/index.php">

                Home

            </a>

        </li>

        <li>

            <a href="../user/katalog.php">

                Katalog

            </a>

        </li>

        <li>

            <a href="../user/about.php">

                About

            </a>

        </li>

        <li>

            <a href="../user/contact.php">

                Contact

            </a>

        </li>

        <li>

            <a href="../user/pesan_saya.php">

                Pesan Saya

            </a>

        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == "user") { ?>

            <li>

                <a href="../logout.php">

                    Logout

                </a>

            </li>

        <?php } else { ?>

            <li>

                <a href="../login.php">

                    Login

                </a>

            </li>

        <?php } ?>

    </ul>

</nav>