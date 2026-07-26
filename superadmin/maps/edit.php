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

<h4>Edit Lokasi Kantor Polisi</h4>

</div>

<div class="card-body">

<form
action="../../controllers/MapsController.php"
method="POST">

<input
type="hidden"
name="aksi"
value="edit">

<input
type="hidden"
name="id"
value="<?= $data['id']; ?>">

<div class="mb-3">

<label class="form-label">

Nama Kantor

</label>

<input
type="text"
name="nama_kantor"
class="form-control"
value="<?= htmlspecialchars($data['nama_kantor']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Alamat

</label>

<textarea
name="alamat"
class="form-control"
rows="3"
required><?= htmlspecialchars($data['alamat']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Telepon

</label>

<input
type="text"
name="telepon"
class="form-control"
value="<?= htmlspecialchars($data['telepon']); ?>">

</div>

<div class="row">

<div class="col-md-6">

<label class="form-label">

Latitude

</label>

<input
type="text"
id="latitude"
name="latitude"
class="form-control"
value="<?= $data['latitude']; ?>"
readonly
required>

</div>

<div class="col-md-6">

<label class="form-label">

Longitude

</label>

<input
type="text"
id="longitude"
name="longitude"
class="form-control"
value="<?= $data['longitude']; ?>"
readonly
required>

</div>

</div>

<br>

<label class="form-label">

Pilih Lokasi Baru

</label>

<div
id="map"
style="height:450px;"></div>

<br>

<div class="d-flex justify-content-end">

<a
href="index.php"
class="btn btn-secondary me-2">

Kembali

</a>

<button
type="submit"
class="btn btn-warning">

Update

</button>

</div>

</form>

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

var marker = L.marker([lat,lng]).addTo(map);

map.on('click',function(e){

marker.setLatLng(e.latlng);

document.getElementById('latitude').value = e.latlng.lat;
document.getElementById('longitude').value = e.latlng.lng;

});

</script>

<?php
require_once "../../includes/footer.php";
?>