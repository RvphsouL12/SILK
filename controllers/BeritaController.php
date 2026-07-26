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
    // TAMBAH BERITA
    // ==========================================

    case "tambah":

        $judul   = mysqli_real_escape_string($conn, $_POST['judul']);
        $isi     = mysqli_real_escape_string($conn, $_POST['isi']);
        $tanggal = $_POST['tanggal'];

        $gambar = "";

        if (!empty($_FILES['gambar']['name'])) {

            $namaFile = $_FILES['gambar']['name'];
            $tmpFile  = $_FILES['gambar']['tmp_name'];
            $ukuran   = $_FILES['gambar']['size'];

            $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

            $allowed = ["jpg", "jpeg", "png"];

            if (!in_array($ext, $allowed)) {

                $_SESSION['error'] = "Format gambar harus JPG, JPEG, atau PNG.";

                header("Location: ../admin/berita/tambah.php");
                exit;

            }

            if ($ukuran > 2 * 1024 * 1024) {

                $_SESSION['error'] = "Ukuran gambar maksimal 2 MB.";

                header("Location: ../admin/berita/tambah.php");
                exit;

            }

            $gambar = time() . "_" . rand(1000,9999) . "." . $ext;

            move_uploaded_file(

                $tmpFile,

                "../uploads/berita/" . $gambar

            );

        }

        $stmt = mysqli_prepare(

            $conn,

            "INSERT INTO berita
            (judul, isi, gambar, tanggal)
            VALUES (?, ?, ?, ?)"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "ssss",

            $judul,

            $isi,

            $gambar,

            $tanggal

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Berita berhasil ditambahkan.";

        } else {

            $_SESSION['error'] = "Berita gagal ditambahkan.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../admin/berita/index.php");

        exit;

    break;

    // ==========================================
    // EDIT BERITA
    // ==========================================
        case "edit":

        $id       = (int) $_POST['id'];
        $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
        $isi      = mysqli_real_escape_string($conn, $_POST['isi']);
        $tanggal  = $_POST['tanggal'];

        // Ambil gambar lama
        $stmt = mysqli_prepare(
            $conn,
            "SELECT gambar FROM berita WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $data   = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        $gambar = $data['gambar'];

        // Jika upload gambar baru
        if (!empty($_FILES['gambar']['name'])) {

            $namaFile = $_FILES['gambar']['name'];
            $tmpFile  = $_FILES['gambar']['tmp_name'];
            $ukuran   = $_FILES['gambar']['size'];

            $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

            $allowed = ["jpg", "jpeg", "png"];

            if (!in_array($ext, $allowed)) {

                $_SESSION['error'] = "Format gambar harus JPG, JPEG, atau PNG.";

                header("Location: ../admin/berita/edit.php?id=".$id);
                exit;

            }

            if ($ukuran > 2 * 1024 * 1024) {

                $_SESSION['error'] = "Ukuran gambar maksimal 2 MB.";

                header("Location: ../admin/berita/edit.php?id=".$id);
                exit;

            }

            // Hapus gambar lama
            if (!empty($gambar) && file_exists("../uploads/berita/".$gambar)) {

                unlink("../uploads/berita/".$gambar);

            }

            $gambar = time() . "_" . rand(1000,9999) . "." . $ext;

            move_uploaded_file(
                $tmpFile,
                "../uploads/berita/" . $gambar
            );

        }

        $stmt = mysqli_prepare(

            $conn,

            "UPDATE berita
            SET judul = ?,
                isi = ?,
                gambar = ?,
                tanggal = ?
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "ssssi",

            $judul,
            $isi,
            $gambar,
            $tanggal,
            $id

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Berita berhasil diupdate.";

        } else {

            $_SESSION['error'] = "Berita gagal diupdate.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../admin/berita/index.php");

        exit;

    break;

    // ==========================================
    // HAPUS BERITA
    // ==========================================
        case "hapus":

        if (!isset($_GET['id'])) {

            header("Location: ../admin/berita/index.php");
            exit;

        }

        $id = (int) $_GET['id'];

        // Ambil nama gambar
        $stmt = mysqli_prepare(

            $conn,

            "SELECT gambar
            FROM berita
            WHERE id = ?"

        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {

            $_SESSION['error'] = "Data berita tidak ditemukan.";

            header("Location: ../admin/berita/index.php");
            exit;

        }

        $data = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        // Hapus gambar jika ada
        if (!empty($data['gambar'])) {

            $path = "../uploads/berita/" . $data['gambar'];

            if (file_exists($path)) {

                unlink($path);

            }

        }

        // Hapus data berita
        $stmt = mysqli_prepare(

            $conn,

            "DELETE FROM berita
            WHERE id = ?"

        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Berita berhasil dihapus.";

        } else {

            $_SESSION['error'] = "Berita gagal dihapus.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../admin/berita/index.php");

        exit;

    break;

    default:

        $_SESSION['error'] = "Aksi tidak ditemukan.";

        header("Location: ../admin/berita/index.php");

    break;

}

mysqli_close($conn);