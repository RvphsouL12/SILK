<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../../login/index.php");
    exit;
}

$id_user = $_SESSION['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM pengaduan WHERE id_user = ? ORDER BY tanggal DESC");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4>Data Pengaduan</h4>

            <a href="tambah.php" class="btn btn-primary">
                Tambah Pengaduan
            </a>

        </div>

        <div class="card-body">

            <table id="datatable" class="table table-bordered table-striped">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while ($row = mysqli_fetch_assoc($result)) :
                ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= htmlspecialchars($row['judul']); ?></td>

                        <td><?= htmlspecialchars($row['kategori']); ?></td>

                        <td><?= $row['tanggal']; ?></td>

                        <td>

                            <?php

                            switch ($row['status']) {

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

                        <td>

                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <?php if ($row['status'] == "Menunggu") : ?>

                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">
                                    Hapus
                                </a>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
$(document).ready(function () {
    $('#datatable').DataTable();
});
</script>

<?php require_once "../../includes/footer.php"; ?>