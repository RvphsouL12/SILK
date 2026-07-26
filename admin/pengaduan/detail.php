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

$id = (int)$_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        pengaduan.*,
        users.nama,
        users.email
    FROM pengaduan
    JOIN users
        ON pengaduan.id_user = users.id
    WHERE pengaduan.id = ?"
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

            <h4>Detail Pengaduan</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">Nama Pelapor</th>
                    <td><?= htmlspecialchars($data['nama']); ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($data['email']); ?></td>
                </tr>

                <tr>
                    <th>Judul</th>
                    <td><?= htmlspecialchars($data['judul']); ?></td>
                </tr>

                <tr>
                    <th>Kategori</th>
                    <td><?= htmlspecialchars($data['kategori']); ?></td>
                </tr>

                <tr>
                    <th>Isi Laporan</th>
                    <td><?= nl2br(htmlspecialchars($data['isi_laporan'])); ?></td>
                </tr>

                <tr>
                    <th>Tanggal</th>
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

                <?php if(!empty($data['catatan'])) : ?>

                <tr>

                    <th>Catatan Admin</th>

                    <td>

                        <?= nl2br(htmlspecialchars($data['catatan'])); ?>

                    </td>

                </tr>

                <?php endif; ?>

                <tr>

                    <th>Foto Bukti</th>

                    <td>

                        <?php if(!empty($data['foto'])) : ?>

                            <img
                                src="../../uploads/pengaduan/<?= htmlspecialchars($data['foto']); ?>"
                                class="img-fluid rounded"
                                width="400">

                        <?php else : ?>

                            <span class="text-muted">

                                Tidak ada foto.

                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php if(!empty($data['latitude']) && !empty($data['longitude'])) : ?>

                <tr>

                    <th>Lokasi Kejadian</th>

                    <td>

                        <div id="map" style="height:350px;"></div>

                    </td>

                </tr>

                <?php endif; ?>

            </table>

            <div class="mt-3">

                <a
                    href="index.php"
                    class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

                <?php if($data['status']=="Menunggu") : ?>

                    <a
                        href="verifikasi.php?id=<?= $data['id']; ?>"
                        class="btn btn-warning">

                        <i class="fas fa-check-circle"></i>

                        Verifikasi

                    </a>

                <?php elseif($data['status']=="Diproses") : ?>

                    <a
                        href="../tanggapan/tambah.php?id=<?= $data['id']; ?>"
                        class="btn btn-primary">

                        <i class="fas fa-reply"></i>

                        Beri Tanggapan

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php if(!empty($data['latitude']) && !empty($data['longitude'])) : ?>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView(
[
<?= $data['latitude']; ?>,
<?= $data['longitude']; ?>
],
15
);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19
}
).addTo(map);

L.marker(
[
<?= $data['latitude']; ?>,
<?= $data['longitude']; ?>
]
).addTo(map)
.bindPopup("Lokasi Pengaduan")
.openPopup();

</script>

<?php endif; ?>

<?php require_once "../../includes/footer.php"; ?>