<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../../login/index.php");
    exit;
}

$query = mysqli_query(
    $conn,
    "SELECT * FROM berita ORDER BY tanggal DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Cetak Data Berita</title>

<style>

body{

    font-family:Arial, Helvetica, sans-serif;
    font-size:13px;

}

h2{

    text-align:center;
    margin-bottom:5px;

}

p{

    text-align:center;
    margin-top:0;
    margin-bottom:20px;

}

table{

    width:100%;
    border-collapse:collapse;

}

table th,
table td{

    border:1px solid #000;
    padding:8px;
    vertical-align:top;

}

table th{

    background:#f2f2f2;

}

img{

    max-width:120px;

}

</style>

</head>

<body onload="window.print()">

<h2>

LAPORAN DATA BERITA

</h2>

<p>

Sistem Informasi Layanan Kepolisian

</p>

<table>

<thead>

<tr>

<th>No</th>

<th>Judul</th>

<th>Isi Berita</th>

<th>Tanggal</th>

<th>Gambar</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($query)) :

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['judul']); ?></td>

<td><?= nl2br(htmlspecialchars(substr($row['isi'],0,200))); ?>...</td>

<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

<td>

<?php if(!empty($row['gambar'])) : ?>

<img
src="../../uploads/berita/<?= htmlspecialchars($row['gambar']); ?>">

<?php else : ?>

-

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

<br><br>

<div style="width:300px; float:right; text-align:center;">

<p>

______________, <?= date('d-m-Y'); ?>

</p>

<br><br><br>

<p>

<b>Admin Kepolisian</b>

</p>

</div>

</body>

</html>