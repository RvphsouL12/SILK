<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../../login/index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="row">

        <?php

        $query = mysqli_query(

            $conn,

            "SELECT *
            FROM nomor_darurat
            ORDER BY nama_instansi ASC"

        );

        if(mysqli_num_rows($query) > 0):

        while($row = mysqli_fetch_assoc($query)) :

        ?>

        <div class="col-md-4 mb-4">

            <div class="card shadow-sm h-100">

                <div class="card-header bg-danger text-white">

                    <h5 class="mb-0">

                        <i class="fas fa-phone-alt"></i>

                        <?= htmlspecialchars($row['nama_instansi']); ?>

                    </h5>

                </div>

                <div class="card-body d-flex flex-column">

                    <h4 class="text-primary">

                        <?= htmlspecialchars($row['nomor_telepon']); ?>

                    </h4>

                    <p class="text-muted">

                        <?= substr(strip_tags($row['deskripsi']),0,120); ?>...

                    </p>

                    <div class="mt-auto">

                        <a
                            href="detail.php?id=<?= $row['id']; ?>"
                            class="btn btn-info btn-sm">

                            <i class="fas fa-eye"></i>

                            Detail

                        </a>

                        <a
                            href="tel:<?= htmlspecialchars($row['nomor_telepon']); ?>"
                            class="btn btn-success btn-sm">

                            <i class="fas fa-phone"></i>

                            Hubungi

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <?php

        endwhile;

        else:

        ?>

        <div class="col-12">

            <div class="alert alert-warning">

                Belum ada data nomor darurat.

            </div>

        </div>

        <?php endif; ?>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>