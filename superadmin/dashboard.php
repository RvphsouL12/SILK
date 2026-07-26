<?php

require_once "../config/auth.php";

if ($_SESSION['role'] != "superadmin") {
    header("Location: ../login/index.php");
    exit;
}

require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/sidebar.php";
?>

<h2>Dashboard Super Admin</h2>

<p>Selamat datang, <b><?= $_SESSION['nama']; ?></b></p>

<?php
require_once "../includes/footer.php";
?>