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
        sim.*,
        users.nama
    FROM sim
    JOIN users
        ON sim.id_user = users.id
    ORDER BY sim.id DESC"

);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Cetak Data Permohonan SIM</title>

<style>

body{

    font-family:Arial, Helvetica, sans-serif;
    font-size:13px;

}

h2{

    text-align:center;

}

table{

    width:100%;
    border-collapse:collapse;
    margin-top:20px;

}

table th,
table td{

    border:1px solid #000;
    padding:8px;

}

table th{

    background:#f2f2f2;

}

</style>

</head>

<body onload="window.print()">

<h2>

DATA PERMOHONAN SIM

</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>NIK</th>

<th>Jenis SIM</th>

<th>Jenis Permohonan</th>

<th>Status</th>

<th>Tanggal</th>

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

<td><?= htmlspecialchars($row['nik']); ?></td>

<td><?= htmlspecialchars($row['jenis_sim']); ?></td>

<td><?= htmlspecialchars($row['jenis_permohonan']); ?></td>

<td><?= htmlspecialchars($row['status']); ?></td>

<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</body>

</html>