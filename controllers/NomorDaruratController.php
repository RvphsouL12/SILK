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
    // TAMBAH NOMOR DARURAT
    // ==========================================

    case "tambah":

        $nama_instansi = mysqli_real_escape_string($conn, $_POST['nama_instansi']);
        $nomor_telepon = mysqli_real_escape_string($conn, $_POST['nomor_telepon']);
        $deskripsi     = mysqli_real_escape_string($conn, $_POST['deskripsi']);

        $stmt = mysqli_prepare(

            $conn,

            "INSERT INTO nomor_darurat
            (nama_instansi, nomor_telepon, deskripsi)
            VALUES (?, ?, ?)"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "sss",

            $nama_instansi,
            $nomor_telepon,
            $deskripsi

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Nomor darurat berhasil ditambahkan.";

        } else {

            $_SESSION['error'] = "Nomor darurat gagal ditambahkan.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/nomor_darurat/index.php");

        exit;

    break;

    // ==========================================
    // EDIT NOMOR DARURAT
    // ==========================================
        case "edit":

        $id = (int) $_POST['id'];

        $nama_instansi = mysqli_real_escape_string(
            $conn,
            $_POST['nama_instansi']
        );

        $nomor_telepon = mysqli_real_escape_string(
            $conn,
            $_POST['nomor_telepon']
        );

        $deskripsi = mysqli_real_escape_string(
            $conn,
            $_POST['deskripsi']
        );

        // Pastikan data ada
        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM nomor_darurat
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

            $_SESSION['error'] = "Data nomor darurat tidak ditemukan.";

            header("Location: ../superadmin/nomor_darurat/index.php");

            exit;

        }

        mysqli_stmt_close($cek);

        $stmt = mysqli_prepare(

            $conn,

            "UPDATE nomor_darurat
            SET
                nama_instansi = ?,
                nomor_telepon = ?,
                deskripsi = ?
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "sssi",

            $nama_instansi,
            $nomor_telepon,
            $deskripsi,
            $id

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Nomor darurat berhasil diperbarui.";

        } else {

            $_SESSION['error'] = "Nomor darurat gagal diperbarui.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/nomor_darurat/index.php");

        exit;

    break;

    // ==========================================
    // HAPUS NOMOR DARURAT
    // ==========================================
        case "hapus":

        if (!isset($_GET['id'])) {

            header("Location: ../superadmin/nomor_darurat/index.php");
            exit;

        }

        $id = (int) $_GET['id'];

        // Pastikan data ada
        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM nomor_darurat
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

            $_SESSION['error'] = "Data nomor darurat tidak ditemukan.";

            header("Location: ../superadmin/nomor_darurat/index.php");

            exit;

        }

        mysqli_stmt_close($cek);

        // Hapus data
        $stmt = mysqli_prepare(

            $conn,

            "DELETE FROM nomor_darurat
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "i",

            $id

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Nomor darurat berhasil dihapus.";

        } else {

            $_SESSION['error'] = "Nomor darurat gagal dihapus.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/nomor_darurat/index.php");

        exit;

    break;

    default:

        $_SESSION['error'] = "Aksi tidak ditemukan.";

        header("Location: ../superadmin/nomor_darurat/index.php");

    break;

}

mysqli_close($conn);