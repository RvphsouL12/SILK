<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../../login/index.php");
    exit;
}

require_once "../../includes/header.php";
?>

<!-- Leaflet CSS -->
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
            <h4>Tambah Pengaduan</h4>
        </div>

        <div class="card-body">

            <form
                action="../../controllers/PengaduanController.php"
                method="POST"
                enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="aksi"
                    value="tambah">

                <div class="mb-3">

                    <label class="form-label">
                        Judul Pengaduan
                    </label>

                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        placeholder="Masukkan Judul Pengaduan"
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

                        <option value="">-- Pilih Kategori --</option>
                        <option value="Kriminal">Kriminal</option>
                        <option value="Lalu Lintas">Lalu Lintas</option>
                        <option value="Kehilangan">Kehilangan</option>
                        <option value="Narkoba">Narkoba</option>
                        <option value="Kekerasan">Kekerasan</option>
                        <option value="Lainnya">Lainnya</option>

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
                        placeholder="Tuliskan isi laporan..."
                        required></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Upload Foto
                    </label>

                    <input
                        type="file"
                        name="foto"
                        class="form-control"
                        accept=".jpg,.jpeg,.png">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG (Maksimal 2 MB)
                    </small>

                </div>

                <hr>

                <h5>
                    Lokasi Kejadian
                </h5>

                <div class="mb-3">

                    <div
                        id="map"
                        style="
                            height:400px;
                            border:1px solid #ccc;
                            border-radius:10px;
                        ">
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">

                        <label class="form-label">
                            Latitude
                        </label>

                        <input
                            type="text"
                            name="latitude"
                            id="latitude"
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
                            name="longitude"
                            id="longitude"
                            class="form-control"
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
                        class="btn btn-primary">

                        Simpan Pengaduan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

// Lokasi awal (Padang)
var map = L.map('map').setView([-0.947083, 100.417181], 13);

// Tile OpenStreetMap
L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap'
    }
).addTo(map);

// Marker
var marker;

// Klik pada peta
map.on('click', function(e){

    var lat = e.latlng.lat;
    var lng = e.latlng.lng;

    // Hapus marker lama
    if(marker){

        map.removeLayer(marker);

    }

    // Tambah marker baru
    marker = L.marker([lat, lng], {
        draggable: true
    }).addTo(map);

    // Isi textbox
    document.getElementById('latitude').value = lat.toFixed(8);
    document.getElementById('longitude').value = lng.toFixed(8);

    // Jika marker digeser
    marker.on('dragend', function(event){

        var posisi = event.target.getLatLng();

        document.getElementById('latitude').value = posisi.lat.toFixed(8);
        document.getElementById('longitude').value = posisi.lng.toFixed(8);

    });

});

// Ambil lokasi GPS pengguna
if(navigator.geolocation){

    navigator.geolocation.getCurrentPosition(

        function(position){

            var lat = position.coords.latitude;
            var lng = position.coords.longitude;

            map.setView([lat, lng], 16);

            marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);

            document.getElementById('latitude').value = lat.toFixed(8);
            document.getElementById('longitude').value = lng.toFixed(8);

            marker.on('dragend', function(event){

                var posisi = event.target.getLatLng();

                document.getElementById('latitude').value = posisi.lat.toFixed(8);
                document.getElementById('longitude').value = posisi.lng.toFixed(8);

            });

        },

        function(){

            console.log("Lokasi pengguna tidak diizinkan.");

        }

    );

}

</script>

<?php require_once "../../includes/footer.php"; ?>