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

// Ambil data pengaduan milik user
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM pengaduan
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
?>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<?php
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

<th width="25%">
Judul
</th>

<td>
<?= htmlspecialchars($data['judul']); ?>
</td>

</tr>

<tr>

<th>
Kategori
</th>

<td>
<?= htmlspecialchars($data['kategori']); ?>
</td>

</tr>

<tr>

<th>
Isi Laporan
</th>

<td>
<?= nl2br(htmlspecialchars($data['isi_laporan'])); ?>
</td>

</tr>

<tr>

<th>
Tanggal
</th>

<td>
<?= date('d-m-Y',strtotime($data['tanggal'])); ?>
</td>

</tr>

<tr>

<th>
Status
</th>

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

break;

}

?>

</td>

</tr>

<tr>

<th>
Foto
</th>

<td>

<?php if(!empty($data['foto'])): ?>

<img
src="../../uploads/pengaduan/<?= htmlspecialchars($data['foto']); ?>"
class="img-fluid rounded"
width="350">

<?php else: ?>

<span class="text-muted">

Tidak ada foto.

</span>

<?php endif; ?>

</td>

</tr>

<tr>

<th>

Lokasi Kejadian

</th>

<td>

<?php

if(
!empty($data['latitude']) &&
!empty($data['longitude'])
):

?>

<div
id="map"
style="
height:400px;
border:1px solid #ccc;
border-radius:10px;
">
</div>

<br>

<div class="row">

<div class="col-md-6">

<label>

Latitude

</label>

<input
type="text"
class="form-control"
id="latitude"
value="<?= htmlspecialchars($data['latitude']); ?>"
readonly>

</div>

<div class="col-md-6">

<label>

Longitude

</label>

<input
type="text"
class="form-control"
id="longitude"
value="<?= htmlspecialchars($data['longitude']); ?>"
readonly>

</div>

</div>

<?php else: ?>

<span class="text-muted">

Lokasi belum tersedia.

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

<?php if($data['status']=="Menunggu"): ?>

<a
href="edit.php?id=<?= $data['id']; ?>"
class="btn btn-warning">

Edit

</a>

<?php endif; ?>

</div>

</div>

</div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<?php if(!empty($data['latitude']) && !empty($data['longitude'])): ?>

<script>

var latitude = parseFloat(
    document.getElementById("latitude").value
);

var longitude = parseFloat(
    document.getElementById("longitude").value
);

// Inisialisasi peta
var map = L.map('map').setView(
    [latitude, longitude],
    16
);

// Tile OpenStreetMap
L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap'
    }
).addTo(map);

// Marker lokasi (Read Only)
L.marker(
    [latitude, longitude]
).addTo(map)
.bindPopup("Lokasi Kejadian")
.openPopup();

</script>

<?php endif; ?>

<?php
require_once "../../includes/footer.php";
?>