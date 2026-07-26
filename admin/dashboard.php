<?php
require_once "../config/auth.php";
require_once "../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../login/index.php");
    exit;
}

require_once "../includes/header.php";
require_once "../includes/navbar.php";
require_once "../includes/sidebar.php";

// ======================
// HITUNG DATA
// ======================

// Total Pengaduan
$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan");
$totalPengaduan = mysqli_fetch_assoc($q1)['total'];

// Pengaduan Menunggu
$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Menunggu'");
$totalMenunggu = mysqli_fetch_assoc($q2)['total'];

// Pengaduan Diproses
$q3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Diproses'");
$totalDiproses = mysqli_fetch_assoc($q3)['total'];

// Pengaduan Selesai
$q4 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengaduan WHERE status='Selesai'");
$totalSelesai = mysqli_fetch_assoc($q4)['total'];

// Total SKCK
$q5 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM skck");
$totalSkck = mysqli_fetch_assoc($q5)['total'];

// Total SIM
$q6 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sim");
$totalSim = mysqli_fetch_assoc($q6)['total'];
?>

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-4 col-6">

            <div class="small-box bg-primary">

                <div class="inner">

                    <h3><?= $totalPengaduan; ?></h3>

                    <p>Total Pengaduan</p>

                </div>

                <div class="icon">

                    <i class="fas fa-file-alt"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-6">

            <div class="small-box bg-warning">

                <div class="inner">

                    <h3><?= $totalMenunggu; ?></h3>

                    <p>Menunggu</p>

                </div>

                <div class="icon">

                    <i class="fas fa-clock"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-6">

            <div class="small-box bg-info">

                <div class="inner">

                    <h3><?= $totalDiproses; ?></h3>

                    <p>Diproses</p>

                </div>

                <div class="icon">

                    <i class="fas fa-spinner"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-lg-4 col-6">

            <div class="small-box bg-success">

                <div class="inner">

                    <h3><?= $totalSelesai; ?></h3>

                    <p>Selesai</p>

                </div>

                <div class="icon">

                    <i class="fas fa-check-circle"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-6">

            <div class="small-box bg-secondary">

                <div class="inner">

                    <h3><?= $totalSkck; ?></h3>

                    <p>Permohonan SKCK</p>

                </div>

                <div class="icon">

                    <i class="fas fa-id-card"></i>

                </div>

            </div>

        </div>

        <div class="col-lg-4 col-6">

            <div class="small-box bg-danger">

                <div class="inner">

                    <h3><?= $totalSim; ?></h3>

                    <p>Permohonan SIM</p>

                </div>

                <div class="icon">

                    <i class="fas fa-car"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
require_once "../includes/footer.php";
?>