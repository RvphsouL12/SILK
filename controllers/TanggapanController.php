<?php
session_start();
require_once "../config/koneksi.php";

// Pastikan admin sudah login
if (!isset($_SESSION['login']) || $_SESSION['role'] != "admin") {
    header("Location: ../login/index.php");
    exit;
}

$aksi = $_POST['aksi'] ?? '';

switch ($aksi) {

    // ===========================
    // TAMBAH TANGGAPAN
    // ===========================
    case "tambah":

        $id_pengaduan = (int)$_POST['id_pengaduan'];
        $id_admin     = $_SESSION['id'];
        $status       = trim($_POST['status']);
        $tanggapan    = trim($_POST['tanggapan']);
        $tanggal      = date("Y-m-d");

        // Cek apakah pengaduan ada
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id
             FROM pengaduan
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id_pengaduan);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {

            $_SESSION['error'] = "Pengaduan tidak ditemukan.";

            header("Location: ../admin/pengaduan/index.php");
            exit;
        }

        mysqli_stmt_close($stmt);

        // Simpan tanggapan
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO tanggapan
            (id_pengaduan, id_admin, tanggapan, tanggal)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iiss",
            $id_pengaduan,
            $id_admin,
            $tanggapan,
            $tanggal
        );

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            // Update status pengaduan
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE pengaduan
                 SET status = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $status,
                $id_pengaduan
            );

            mysqli_stmt_execute($stmt);

            $_SESSION['success'] = "Tanggapan berhasil disimpan.";

        } else {

            $_SESSION['error'] = "Tanggapan gagal disimpan.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../admin/pengaduan/index.php");
        exit;

    break;

    default:

        header("Location: ../admin/pengaduan/index.php");
        exit;

}

mysqli_close($conn);
?>