<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "superadmin") {
    header("Location: ../../login/index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4>Kelola Nomor Darurat</h4>

            <a href="tambah.php" class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Tambah Nomor Darurat

            </a>

        </div>

        <div class="card-body">

            <?php if(isset($_SESSION['success'])) : ?>

                <div class="alert alert-success">

                    <?= $_SESSION['success']; ?>

                </div>

            <?php unset($_SESSION['success']); endif; ?>

            <?php if(isset($_SESSION['error'])) : ?>

                <div class="alert alert-danger">

                    <?= $_SESSION['error']; ?>

                </div>

            <?php unset($_SESSION['error']); endif; ?>

            <table id="example1" class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th width="5%">No</th>
                        <th>Nama Instansi</th>
                        <th>Nomor Telepon</th>
                        <th>Deskripsi</th>
                        <th width="25%">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    $query = mysqli_query(

                        $conn,

                        "SELECT *
                         FROM nomor_darurat
                         ORDER BY id DESC"

                    );

                    while($row = mysqli_fetch_assoc($query)) :

                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= htmlspecialchars($row['nama_instansi']); ?></td>

                        <td><?= htmlspecialchars($row['nomor_telepon']); ?></td>

                        <td><?= htmlspecialchars($row['deskripsi']); ?></td>

                        <td>

                            <a
                                href="detail.php?id=<?= $row['id']; ?>"
                                class="btn btn-info btn-sm">

                                <i class="fas fa-eye"></i>

                                Detail

                            </a>

                            <a
                                href="edit.php?id=<?= $row['id']; ?>"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                                Edit

                            </a>

                            <a
                                href="../../controllers/NomorDaruratController.php?aksi=hapus&id=<?= $row['id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus nomor darurat ini?')">

                                <i class="fas fa-trash"></i>

                                Hapus

                            </a>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>