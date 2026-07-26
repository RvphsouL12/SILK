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
        skck.*,
        users.nama
    FROM skck
    JOIN users
        ON skck.id_user = users.id
    ORDER BY skck.id DESC"
);
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Cetak Data SKCK</title>

    <style>

        body{
            font-family: Arial, Helvetica, sans-serif;
            font-size:13px;
        }

        h2{
            text-align:center;
            margin-bottom:5px;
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

            background:#f1f1f1;

        }

    </style>

</head>

<body onload="window.print()">

<h2>

DATA PERMOHONAN SKCK

</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>NIK</th>

<th>Keperluan</th>

<th>Status</th>

<th>Tanggal</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($query)) :

?>

<tr>

<td><?= $no++; ?></td>

<td><?= htmlspecialchars($row['nama']); ?></td>

<td><?= htmlspecialchars($row['nik']); ?></td>

<td><?= htmlspecialchars($row['keperluan']); ?></td>

<td><?= htmlspecialchars($row['status']); ?></td>

<td><?= date('d-m-Y',strtotime($row['tanggal'])); ?></td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</body>

</html>