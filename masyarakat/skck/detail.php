<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {

    header("Location: ../../login/index.php");
    exit;

}

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit;

}

$id = (int)$_GET['id'];
$id_user = $_SESSION['id'];

// Ambil data antrian milik user
$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM antrian_skck
     WHERE id = ? AND id_user = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $id_user);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    header("Location: index.php");
    exit;

}

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h4>Detail Antrian SKCK</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="30%">Nomor Antrian</th>

                    <td><?= htmlspecialchars($data['nomor_antrian']); ?></td>

                </tr>

                <tr>

                    <th>Nama</th>

                    <td><?= htmlspecialchars($data['nama']); ?></td>

                </tr>

                <tr>

                    <th>NIK</th>

                    <td><?= htmlspecialchars($data['nik']); ?></td>

                </tr>

                <tr>

                    <th>Nomor HP</th>

                    <td><?= htmlspecialchars($data['nomor_hp']); ?></td>

                </tr>

                <tr>

                    <th>Keperluan</th>

                    <td><?= htmlspecialchars($data['keperluan']); ?></td>

                </tr>

                <tr>

                    <th>Tanggal</th>

                    <td><?= date('d-m-Y', strtotime($data['tanggal'])); ?></td>

                </tr>

                <tr>

                    <th>Jam</th>

                    <td><?= substr($data['jam'], 0, 5); ?></td>

                </tr>

                <tr>

                    <th>Status</th>

                    <td>

                        <?php

                        switch ($data['status']) {

                            case "Menunggu":

                                echo "<span class='badge bg-warning'>Menunggu</span>";

                            break;

                            case "Dipanggil":

                                echo "<span class='badge bg-info'>Dipanggil</span>";

                            break;

                            case "Selesai":

                                echo "<span class='badge bg-success'>Selesai</span>";

                            break;

                            default:

                                echo "<span class='badge bg-danger'>Batal</span>";

                            break;

                        }

                        ?>

                    </td>

                </tr>

            </table>

            <div class="mt-3">

                <a href="index.php" class="btn btn-secondary">

                    Kembali

                </a>

                <?php if ($data['status'] == "Menunggu") : ?>

                    <a
                        href="batal.php?id=<?= $data['id']; ?>"
                        class="btn btn-danger">

                        Batalkan Antrian

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>