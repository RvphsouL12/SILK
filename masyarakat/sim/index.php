<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../../login/index.php");
    exit;
}

$id_user = $_SESSION['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT *
    FROM antrian_sim
    WHERE id_user = ?
    ORDER BY tanggal DESC, jam DESC"
);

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

            <h4>Data Antrian SIM</h4>

            <a href="daftar.php" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Ambil Antrian
            </a>

        </div>

        <div class="card-body">

            <table id="datatable" class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nomor Antrian</th>
                        <th>Jenis SIM</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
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

                    <td>
                        <?= htmlspecialchars($row['nomor_antrian']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['jenis_sim']); ?>
                    </td>

                    <td>
                        <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                    </td>

                    <td>
                        <?= substr($row['jam'],0,5); ?>
                    </td>

                    <td>

                        <?php

                        switch($row['status']){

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

                    <td>

                        <a
                        href="detail.php?id=<?= $row['id']; ?>"
                        class="btn btn-info btn-sm">

                            Detail

                        </a>

                        <?php if($row['status']=="Menunggu"): ?>

                        <a
                        href="batal.php?id=<?= $row['id']; ?>"
                        class="btn btn-danger btn-sm">

                            Batal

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

$(document).ready(function(){

    $('#datatable').DataTable({

        responsive:true,
        autoWidth:false

    });

});

</script>

<?php require_once "../../includes/footer.php"; ?>