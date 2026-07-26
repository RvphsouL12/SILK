<?php

require_once "../config/auth.php";
require_once "../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../login/index.php");
    exit;
}

require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/sidebar.php";

?>

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-12">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h3>

                        Selamat Datang,
                        <?= $_SESSION['nama']; ?>

                    </h3>

                    <p>

                        Selamat datang di
                        <b>SILK</b>
                        (Sistem Informasi Layanan Kepolisian)

                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-3">

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5>Pengaduan Saya</h5>

                    <h2>0</h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5>Antrian SIM</h5>

                    <h2>0</h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5>Antrian SKCK</h5>

                    <h2>0</h2>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-4">

        <div class="col-lg-12">

            <div class="card">

                <div class="card-header">

                    Berita Terbaru

                </div>

                <div class="card-body">

                    Belum ada berita.

                </div>

            </div>

        </div>

    </div>

</div>

<?php
require_once "../includes/footer.php";
?>