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
            FROM berita
            ORDER BY tanggal DESC"

        );

        if(mysqli_num_rows($query) > 0):

        while($row = mysqli_fetch_assoc($query)) :

        ?>

        <div class="col-md-4 mb-4">

            <div class="card h-100 shadow-sm">

                <?php if(!empty($row['gambar'])) : ?>

                <img
                    src="../../uploads/berita/<?= htmlspecialchars($row['gambar']); ?>"
                    class="card-img-top"
                    style="height:220px; object-fit:cover;">

                <?php else : ?>

                <img
                    src="../../assets/img/no-image.png"
                    class="card-img-top"
                    style="height:220px; object-fit:cover;">

                <?php endif; ?>

                <div class="card-body d-flex flex-column">

                    <h5 class="card-title">

                        <?= htmlspecialchars($row['judul']); ?>

                    </h5>

                    <small class="text-muted">

                        <i class="fas fa-calendar-alt"></i>

                        <?= date('d-m-Y', strtotime($row['tanggal'])); ?>

                    </small>

                    <p class="card-text mt-3">

                        <?= substr(strip_tags($row['isi']),0,150); ?>...

                    </p>

                    <div class="mt-auto">

                        <a
                            href="detail.php?id=<?= $row['id']; ?>"
                            class="btn btn-primary btn-sm">

                            <i class="fas fa-book-open"></i>

                            Baca Selengkapnya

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

            <div class="alert alert-info">

                Belum ada berita yang dipublikasikan.

            </div>

        </div>

        <?php endif; ?>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>