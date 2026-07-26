<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../../login/index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: ../pengaduan/index.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = mysqli_prepare(

    $conn,

    "SELECT
        pengaduan.*,
        users.nama
    FROM pengaduan
    JOIN users
        ON pengaduan.id_user = users.id
    WHERE pengaduan.id = ?"

);

mysqli_stmt_bind_param($stmt,"i",$id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){

    header("Location: ../pengaduan/index.php");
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

<h4>Berikan Tanggapan</h4>

</div>

<div class="card-body">

<form
action="../../controllers/TanggapanController.php"
method="POST">

<input
type="hidden"
name="aksi"
value="tambah">

<input
type="hidden"
name="id_pengaduan"
value="<?= $data['id']; ?>">

<div class="mb-3">

<label class="form-label">

Nama Pelapor

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($data['nama']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Judul Pengaduan

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($data['judul']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Isi Pengaduan

</label>

<textarea
class="form-control"
rows="5"
readonly><?= htmlspecialchars($data['isi_laporan']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Status

</label>

<select
name="status"
class="form-select"
required>

<option value="Diproses">

Diproses

</option>

<option value="Selesai">

Selesai

</option>

<option value="Ditolak">

Ditolak

</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Tanggapan

</label>

<textarea
name="tanggapan"
class="form-control"
rows="6"
required></textarea>

</div>

<div class="text-end">

<a
href="../pengaduan/index.php"
class="btn btn-secondary">

Kembali

</a>

<button
type="submit"
class="btn btn-primary">

Simpan Tanggapan

</button>

</div>

</form>

</div>

</div>

</div>

<?php
require_once "../../includes/footer.php";
?>