<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "superadmin") {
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

    "SELECT *
    FROM lokasi_kantor
    WHERE id = ?"

);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){

    header("Location: index.php");
    exit;

}

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h4>Detail Lokasi Kantor Polisi</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="25%">

Nama Kantor

</th>

<td>

<?= htmlspecialchars($data['nama_kantor']); ?>

</td>

</tr>

<tr>

<th>

Alamat

</th>

<td>

<?= nl2br(htmlspecialchars($data['alamat'])); ?>

</td>

</tr>

<tr>

<th>

Telepon

</th>

<td>

<?= htmlspecialchars($data['telepon']); ?>

</td>

</tr>

<tr>

<th>

Latitude

</th>

<td>

<?= $data['latitude']; ?>

</td>

</tr>

<tr>

<th>

Longitude

</th>

<td>

<?= $data['longitude']; ?>

</td>

</tr>

<?php if(isset($data['created_at'])) : ?>

<tr>

<th>

Dibuat Pada

</th>

<td>

<?= date('d-m-Y H:i', strtotime($data['created_at'])); ?>

</td>

</tr>

<?php endif; ?>

<tr>

<th>

Lokasi Kantor

</th>

<td>

<div
id="map"
style="height:450px;"></div>

</td>

</tr>

</table>

<div class="mt-3">

<a
href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Kembali

</a>

<a
href="edit.php?id=<?= $data['id']; ?>"
class="btn btn-warning">

<i class="fas fa-edit"></i>

Edit

</a>

</div>

</div>

</div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var lat = <?= $data['latitude']; ?>;
var lng = <?= $data['longitude']; ?>;

var map = L.map('map').setView([lat,lng],15);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19,
attribution:'© OpenStreetMap'
}
).addTo(map);

L.marker([lat,lng])
.addTo(map)
.bindPopup(
"<b><?= htmlspecialchars($data['nama_kantor'], ENT_QUOTES); ?></b><br><?= htmlspecialchars($data['alamat'], ENT_QUOTES); ?>"
)
.openPopup();

</script>

<?php
require_once "../../includes/footer.php";
?>