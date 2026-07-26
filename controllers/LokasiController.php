<?php
session_start();

require_once "../config/koneksi.php";

if (!isset($_SESSION['role'])) {

    header("Location: ../login/index.php");
    exit;

}

$aksi = isset($_REQUEST['aksi']) ? $_REQUEST['aksi'] : "";

switch ($aksi) {

    // ==========================================
    // TAMBAH LOKASI KANTOR
    // ==========================================

    case "tambah":

        $nama_kantor = mysqli_real_escape_string($conn, $_POST['nama_kantor']);
        $alamat      = mysqli_real_escape_string($conn, $_POST['alamat']);
        $telepon     = mysqli_real_escape_string($conn, $_POST['telepon']);
        $latitude    = mysqli_real_escape_string($conn, $_POST['latitude']);
        $longitude   = mysqli_real_escape_string($conn, $_POST['longitude']);

        $stmt = mysqli_prepare(

            $conn,

            "INSERT INTO lokasi_kantor
            (nama_kantor, alamat, telepon, latitude, longitude)
            VALUES (?, ?, ?, ?, ?)"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "sssss",

            $nama_kantor,
            $alamat,
            $telepon,
            $latitude,
            $longitude

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Lokasi kantor berhasil ditambahkan.";

        } else {

            $_SESSION['error'] = "Lokasi kantor gagal ditambahkan.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/maps/index.php");

        exit;

    break;

    // ==========================================
    // EDIT LOKASI KANTOR
    // ==========================================
        case "edit":

        $id = (int) $_POST['id'];

        $nama_kantor = mysqli_real_escape_string(
            $conn,
            $_POST['nama_kantor']
        );

        $alamat = mysqli_real_escape_string(
            $conn,
            $_POST['alamat']
        );

        $telepon = mysqli_real_escape_string(
            $conn,
            $_POST['telepon']
        );

        $latitude = mysqli_real_escape_string(
            $conn,
            $_POST['latitude']
        );

        $longitude = mysqli_real_escape_string(
            $conn,
            $_POST['longitude']
        );

        // Pastikan data ada
        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM lokasi_kantor
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $cek,

            "i",

            $id

        );

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) == 0) {

            $_SESSION['error'] = "Data lokasi kantor tidak ditemukan.";

            header("Location: ../superadmin/maps/index.php");

            exit;

        }

        mysqli_stmt_close($cek);

        $stmt = mysqli_prepare(

            $conn,

            "UPDATE lokasi_kantor
            SET
                nama_kantor = ?,
                alamat = ?,
                telepon = ?,
                latitude = ?,
                longitude = ?
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "sssssi",

            $nama_kantor,
            $alamat,
            $telepon,
            $latitude,
            $longitude,
            $id

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Lokasi kantor berhasil diperbarui.";

        } else {

            $_SESSION['error'] = "Lokasi kantor gagal diperbarui.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/maps/index.php");

        exit;

    break;

    // ==========================================
    // HAPUS LOKASI KANTOR
    // ==========================================
        case "hapus":

        if (!isset($_GET['id'])) {

            header("Location: ../superadmin/maps/index.php");
            exit;

        }

        $id = (int) $_GET['id'];

        // Pastikan data ada
        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM lokasi_kantor
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $cek,

            "i",

            $id

        );

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) == 0) {

            $_SESSION['error'] = "Data lokasi kantor tidak ditemukan.";

            header("Location: ../superadmin/maps/index.php");

            exit;

        }

        mysqli_stmt_close($cek);

        // Hapus data
        $stmt = mysqli_prepare(

            $conn,

            "DELETE FROM lokasi_kantor
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "i",

            $id

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Lokasi kantor berhasil dihapus.";

        } else {

            $_SESSION['error'] = "Lokasi kantor gagal dihapus.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/maps/index.php");

        exit;

    break;

    default:

        $_SESSION['error'] = "Aksi tidak ditemukan.";

        header("Location: ../superadmin/maps/index.php");

    break;

}

mysqli_close($conn);