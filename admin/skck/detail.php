<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../../login/index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare(

    $conn,

    "SELECT
        skck.*,
        users.nama,
        users.email
    FROM skck
    JOIN users
        ON skck.id_user = users.id
    WHERE skck.id = ?"

);

mysqli_stmt_bind_param($stmt, "i", $id);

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

            <h4>Detail Permohonan SKCK</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="30%">Nama Pemohon</th>

                    <td><?= htmlspecialchars($data['nama']); ?></td>

                </tr>

                <tr>

                    <th>Email</th>

                    <td><?= htmlspecialchars($data['email']); ?></td>

                </tr>

                <tr>

                    <th>NIK</th>

                    <td><?= htmlspecialchars($data['nik']); ?></td>

                </tr>

                <tr>

                    <th>Tempat Lahir</th>

                    <td><?= htmlspecialchars($data['tempat_lahir']); ?></td>

                </tr>

                <tr>

                    <th>Tanggal Lahir</th>

                    <td><?= htmlspecialchars($data['tanggal_lahir']); ?></td>

                </tr>

                <tr>

                    <th>Jenis Kelamin</th>

                    <td><?= htmlspecialchars($data['jenis_kelamin']); ?></td>

                </tr>

                <tr>

                    <th>Alamat</th>

                    <td><?= nl2br(htmlspecialchars($data['alamat'])); ?></td>

                </tr>

                <tr>

                    <th>Pekerjaan</th>

                    <td><?= htmlspecialchars($data['pekerjaan']); ?></td>

                </tr>

                <tr>

                    <th>Keperluan</th>

                    <td><?= htmlspecialchars($data['keperluan']); ?></td>

                </tr>

                <tr>

                    <th>Tanggal Pengajuan</th>

                    <td><?= date('d-m-Y', strtotime($data['tanggal'])); ?></td>

                </tr>

                <tr>

                    <th>Status</th>

                    <td>

                        <?php

                        switch($data['status']){

                            case "Menunggu":
                                echo "<span class='badge bg-warning'>Menunggu</span>";
                            break;

                            case "Diproses":
                                echo "<span class='badge bg-info'>Diproses</span>";
                            break;

                            case "Selesai":
                                echo "<span class='badge bg-success'>Selesai</span>";
                            break;

                            default:
                                echo "<span class='badge bg-danger'>Ditolak</span>";

                        }

                        ?>

                    </td>

                </tr>

                <tr>

                    <th>Foto KTP</th>

                    <td>

                        <?php if (!empty($data['foto_ktp'])) : ?>

                            <img
                                src="../../uploads/skck/<?= htmlspecialchars($data['foto_ktp']); ?>"
                                width="350"
                                class="img-thumbnail">

                        <?php else : ?>

                            <span class="text-muted">

                                Tidak ada foto KTP.

                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

            </table>

            <div class="mt-3">

                <a
                    href="index.php"
                    class="btn btn-secondary">

                    Kembali

                </a>

                <?php if($data['status']=="Menunggu") : ?>

                    <a
                        href="verifikasi.php?id=<?= $data['id']; ?>"
                        class="btn btn-primary">

                        Verifikasi

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>