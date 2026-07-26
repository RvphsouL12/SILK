<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../../login/index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h4>Riwayat Permohonan SIM</h4>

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

                        <th>No</th>
                        <th>Nama Pemohon</th>
                        <th>NIK</th>
                        <th>Jenis SIM</th>
                        <th>Jenis Permohonan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="120">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;

                $query = mysqli_query(

                    $conn,

                    "SELECT
                        sim.*,
                        users.nama
                    FROM sim
                    JOIN users
                        ON sim.id_user = users.id
                    WHERE sim.status <> 'Menunggu'
                    ORDER BY sim.id DESC"

                );

                while($row = mysqli_fetch_assoc($query)) :

                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= htmlspecialchars($row['nama']); ?></td>

                    <td><?= htmlspecialchars($row['nik']); ?></td>

                    <td><?= htmlspecialchars($row['jenis_sim']); ?></td>

                    <td><?= htmlspecialchars($row['jenis_permohonan']); ?></td>

                    <td>

                        <?php

                        switch($row['status']){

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

                        <?= date('d-m-Y', strtotime($row['tanggal'])); ?>

                    </td>

                    <td>

                        <a
                            href="detail.php?id=<?= $row['id']; ?>"
                            class="btn btn-info btn-sm">

                            <i class="fas fa-eye"></i>

                            Detail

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