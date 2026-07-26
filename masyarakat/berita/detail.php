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

$stmt = mysqli_prepare(

    $conn,

    "SELECT *
    FROM berita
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

<div class="container-fluid">

<div class="card shadow">

<div class="card-header">

<h4>

<?= htmlspecialchars($data['judul']); ?>

</h4>

<small class="text-muted">

<i class="fas fa-calendar-alt"></i>

<?= date('d-m-Y', strtotime($data['tanggal'])); ?>

</small>

</div>

<div class="card-body">

<?php if(!empty($data['gambar'])) : ?>

<img
src="../../uploads/berita/<?= htmlspecialchars($data['gambar']); ?>"
class="img-fluid rounded mb-4"
style="width:100%; max-height:500px; object-fit:cover;">

<?php else : ?>

<img
src="../../assets/img/no-image.png"
class="img-fluid rounded mb-4"
style="width:100%; max-height:500px; object-fit:cover;">

<?php endif; ?>

<div style="text-align:justify; line-height:1.8; font-size:16px;">

<?= nl2br(htmlspecialchars($data['isi'])); ?>

</div>

<hr>

<div class="mt-3">

<a
href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Kembali

</a>

</div>

</div>

</div>

</div>

<?php
require_once "../../includes/footer.php";
?>