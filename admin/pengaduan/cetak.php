<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../../login/index.php");
    exit;
}

$query = mysqli_query(

    $conn,

    "SELECT
        pengaduan.*,
        users.nama
    FROM pengaduan
    JOIN users
        ON pengaduan.id_user = users.id
    ORDER BY pengaduan.id DESC"

);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Cetak Data Pengaduan</title>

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
    text-align:left;

}

table th{

    background:#f2f2f2;

}

</style>

</head>

<body onload="window.print()">

<h2>

LAPORAN DATA PENGADUAN MASYARAKAT

</h2>

<p>

Sistem Informasi Layanan Kepolisian

</p>

<table>

<thead>

<tr>

<th>No</th>

<th>Pelapor</th>

<th>Judul</th>

<th>Kategori</th>

<th>Tanggal</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($query)) :

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['nama']); ?></td>

<td><?= htmlspecialchars($row['judul']); ?></td>

<td><?= htmlspecialchars($row['kategori']); ?></td>

<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

<td><?= htmlspecialchars($row['status']); ?></td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

<br><br>

<div style="width:300px; float:right; text-align:center;">

    <p>
        ____________, <?= date('d-m-Y'); ?>
    </p>

    <br><br><br>

    <p>

        <b>Admin Kepolisian</b>

    </p>

</div>

</body>

</html>