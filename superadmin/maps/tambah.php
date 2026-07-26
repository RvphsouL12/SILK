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

<link
rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h4>Tambah Lokasi Kantor Polisi</h4>

</div>

<div class="card-body">

<form
action="../../controllers/MapsController.php"
method="POST">

<input
type="hidden"
name="aksi"
value="tambah">

<div class="mb-3">

<label class="form-label">

Nama Kantor

</label>

<input
type="text"
name="nama_kantor"
class="form-control"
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
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Telepon

</label>

<input
type="text"
name="telepon"
class="form-control">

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
readonly
required>

</div>

</div>

<br>

<label class="form-label">

Pilih Lokasi Kantor Polisi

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
class="btn btn-primary">

Simpan

</button>

</div>

</form>

</div>

</div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

var map = L.map('map').setView([-6.200000,106.816666],12);

// Ganti koordinat di atas dengan kota wilayahmu bila perlu.
// Contoh Medan:
// var map = L.map('map').setView([3.5952,98.6722],12);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
maxZoom:19,
attribution:'© OpenStreetMap'
}
).addTo(map);

var marker;

map.on('click',function(e){

var lat = e.latlng.lat;
var lng = e.latlng.lng;

document.getElementById('latitude').value = lat;
document.getElementById('longitude').value = lng;

if(marker){

marker.setLatLng(e.latlng);

}else{

marker = L.marker(e.latlng).addTo(map);

}

});

</script>

<?php
require_once "../../includes/footer.php";
?>