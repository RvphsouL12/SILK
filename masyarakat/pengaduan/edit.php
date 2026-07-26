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

$id = (int) $_GET['id'];
$id_user = $_SESSION['id'];

// Ambil data pengaduan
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

// Tidak boleh diedit jika sudah diproses
if ($data['status'] != "Menunggu") {

    $_SESSION['error'] = "Pengaduan yang sudah diproses tidak dapat diedit.";

    header("Location: index.php");
    exit;

}

require_once "../../includes/header.php";
?>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<?php
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h4>Edit Pengaduan</h4>

</div>

<div class="card-body">

<form
action="../../controllers/PengaduanController.php"
method="POST"
enctype="multipart/form-data">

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

Judul Pengaduan

</label>

<input
type="text"
name="judul"
class="form-control"
value="<?= htmlspecialchars($data['judul']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Kategori

</label>

<select
name="kategori"
class="form-select"
required>

<?php

$kategori = [

"Kriminal",
"Lalu Lintas",
"Kehilangan",
"Narkoba",
"Kekerasan",
"Lainnya"

];

foreach($kategori as $k){

$selected = ($data['kategori']==$k) ? "selected" : "";

echo "<option value='$k' $selected>$k</option>";

}

?>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Isi Laporan

</label>

<textarea
name="isi_laporan"
rows="6"
class="form-control"
required><?= htmlspecialchars($data['isi_laporan']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Foto Lama

</label>

<br>

<?php if(!empty($data['foto'])): ?>

<img
src="../../uploads/pengaduan/<?= htmlspecialchars($data['foto']); ?>"
width="250"
class="img-thumbnail">

<?php else: ?>

<p class="text-muted">

Tidak ada foto.

</p>

<?php endif; ?>

</div>

<div class="mb-3">

<label class="form-label">

Ganti Foto (Opsional)

</label>

<input
type="file"
name="foto"
class="form-control"
accept=".jpg,.jpeg,.png">

<small class="text-muted">

Kosongkan jika tidak ingin mengganti foto.

</small>

</div>

<hr>

<h5>Lokasi Kejadian</h5>

<div
id="map"
style="height:400px;border-radius:10px;border:1px solid #ccc;">
</div>

<br>

<div class="row">

<div class="col-md-6">

<label>Latitude</label>

<input
type="text"
name="latitude"
id="latitude"
class="form-control"
value="<?= htmlspecialchars($data['latitude']); ?>"
readonly
required>

</div>

<div class="col-md-6">

<label>Longitude</label>

<input
type="text"
name="longitude"
id="longitude"
class="form-control"
value="<?= htmlspecialchars($data['longitude']); ?>"
readonly
required>

</div>

</div>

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

Update Pengaduan

</button>

</div>

</form>

</div>

</div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

// Ambil koordinat dari database
var latitude = parseFloat(document.getElementById("latitude").value);
var longitude = parseFloat(document.getElementById("longitude").value);

// Jika belum ada koordinat gunakan lokasi default (Padang)
if (isNaN(latitude) || isNaN(longitude)) {

    latitude = -0.947083;
    longitude = 100.417181;

}

// Inisialisasi peta
var map = L.map('map').setView([latitude, longitude], 13);

// Tile OpenStreetMap
L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap'
    }
).addTo(map);

// Marker awal
var marker = L.marker(
    [latitude, longitude],
    {
        draggable: true
    }
).addTo(map);

// Update input saat marker digeser
marker.on('dragend', function(e){

    var posisi = marker.getLatLng();

    document.getElementById("latitude").value =
        posisi.lat.toFixed(8);

    document.getElementById("longitude").value =
        posisi.lng.toFixed(8);

});

// Klik peta untuk memindahkan marker
map.on('click', function(e){

    marker.setLatLng(e.latlng);

    document.getElementById("latitude").value =
        e.latlng.lat.toFixed(8);

    document.getElementById("longitude").value =
        e.latlng.lng.toFixed(8);

});

// Tombol lokasi saya (opsional)
L.control.locate = function(opts) {

    var control = L.control({position:'topleft'});

    control.onAdd = function(map){

        var btn = L.DomUtil.create('button');

        btn.innerHTML = "📍";

        btn.title = "Lokasi Saya";

        btn.style.background = "#fff";
        btn.style.border = "1px solid #ccc";
        btn.style.padding = "8px";
        btn.style.cursor = "pointer";

        btn.onclick = function(){

            if(navigator.geolocation){

                navigator.geolocation.getCurrentPosition(function(pos){

                    var lat = pos.coords.latitude;
                    var lng = pos.coords.longitude;

                    map.setView([lat,lng],16);

                    marker.setLatLng([lat,lng]);

                    document.getElementById("latitude").value =
                        lat.toFixed(8);

                    document.getElementById("longitude").value =
                        lng.toFixed(8);

                });

            }

        };

        return btn;

    };

    return control;

};

L.control.locate().addTo(map);

</script>

<?php
require_once "../../includes/footer.php";
?>