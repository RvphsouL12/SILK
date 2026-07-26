<?php
session_start();
require_once "../config/koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['login'])) {

    header("Location: ../login/index.php");
    exit;

}

$aksi = $_POST['aksi'] ?? '';

switch ($aksi) {

    // ===========================
    // TAMBAH PENGADUAN
    // ===========================
    case "tambah":

        $id_user      = $_SESSION['id'];
        $judul        = trim($_POST['judul']);
        $kategori     = trim($_POST['kategori']);
        $isi_laporan  = trim($_POST['isi_laporan']);
        $tanggal      = date("Y-m-d");
        $status       = "Menunggu";

        // Maps
        $latitude     = trim($_POST['latitude']);
        $longitude    = trim($_POST['longitude']);

        // Upload Foto
        $foto = "";

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

            $folder = "../uploads/pengaduan/";

            if (!is_dir($folder)) {

                mkdir($folder, 0777, true);

            }

            $namaFile = $_FILES['foto']['name'];
            $tmpFile  = $_FILES['foto']['tmp_name'];
            $ukuran   = $_FILES['foto']['size'];

            $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

            $allowed = ['jpg','jpeg','png'];

            if (!in_array($ext, $allowed)) {

                $_SESSION['error'] = "Format gambar harus JPG, JPEG, atau PNG.";

                header("Location: ../masyarakat/pengaduan/tambah.php");
                exit;

            }

            if ($ukuran > 2 * 1024 * 1024) {

                $_SESSION['error'] = "Ukuran gambar maksimal 2 MB.";

                header("Location: ../masyarakat/pengaduan/tambah.php");
                exit;

            }

            $foto = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", $namaFile);

            if (!move_uploaded_file($tmpFile, $folder . $foto)) {

                $_SESSION['error'] = "Upload foto gagal.";

                header("Location: ../masyarakat/pengaduan/tambah.php");
                exit;

            }

        }

        // Simpan ke database
        $stmt = mysqli_prepare(

            $conn,

            "INSERT INTO pengaduan
            (
                id_user,
                judul,
                kategori,
                isi_laporan,
                foto,
                tanggal,
                status,
                latitude,
                longitude
            )
            VALUES
            (
                ?,?,?,?,?,?,?,?,?
            )"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "issssssss",

            $id_user,
            $judul,
            $kategori,
            $isi_laporan,
            $foto,
            $tanggal,
            $status,
            $latitude,
            $longitude

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Pengaduan berhasil dikirim.";

        } else {

            $_SESSION['error'] = "Pengaduan gagal dikirim.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../masyarakat/pengaduan/index.php");
        exit;

    break;

        // ===========================
    // EDIT PENGADUAN
    // ===========================
    case "edit":

        $id           = (int) $_POST['id'];
        $judul        = trim($_POST['judul']);
        $kategori     = trim($_POST['kategori']);
        $isi_laporan  = trim($_POST['isi_laporan']);
        $latitude     = trim($_POST['latitude']);
        $longitude    = trim($_POST['longitude']);
        $id_user      = $_SESSION['id'];

        // Ambil foto lama
        $stmt = mysqli_prepare(

            $conn,

            "SELECT foto
             FROM pengaduan
             WHERE id = ?
             AND id_user = ?"

        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $id,
            $id_user
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result)==0){

            $_SESSION['error']="Data tidak ditemukan.";

            header("Location: ../masyarakat/pengaduan/index.php");
            exit;

        }

        $data = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        $foto = $data['foto'];

        // Upload foto baru
        if(isset($_FILES['foto']) && $_FILES['foto']['error']==0){

            $folder="../uploads/pengaduan/";

            $namaFile=$_FILES['foto']['name'];
            $tmpFile=$_FILES['foto']['tmp_name'];
            $ukuran=$_FILES['foto']['size'];

            $ext=strtolower(pathinfo($namaFile,PATHINFO_EXTENSION));

            $allowed=['jpg','jpeg','png'];

            if(!in_array($ext,$allowed)){

                $_SESSION['error']="Format gambar harus JPG, JPEG atau PNG.";

                header("Location: ../masyarakat/pengaduan/edit.php?id=".$id);
                exit;

            }

            if($ukuran > 2 * 1024 * 1024){

                $_SESSION['error']="Ukuran gambar maksimal 2 MB.";

                header("Location: ../masyarakat/pengaduan/edit.php?id=".$id);
                exit;

            }

            $namaBaru=time()."_".preg_replace("/[^a-zA-Z0-9._-]/","",$namaFile);

            if(move_uploaded_file($tmpFile,$folder.$namaBaru)){

                if(!empty($foto) && file_exists($folder.$foto)){

                    unlink($folder.$foto);

                }

                $foto=$namaBaru;

            }

        }

        // Update database
        $stmt=mysqli_prepare(

            $conn,

            "UPDATE pengaduan
             SET
                judul=?,
                kategori=?,
                isi_laporan=?,
                foto=?,
                latitude=?,
                longitude=?
             WHERE
                id=?
             AND
                id_user=?"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "ssssssii",

            $judul,
            $kategori,
            $isi_laporan,
            $foto,
            $latitude,
            $longitude,
            $id,
            $id_user

        );

        if(mysqli_stmt_execute($stmt)){

            $_SESSION['success']="Pengaduan berhasil diperbarui.";

        }else{

            $_SESSION['error']="Pengaduan gagal diperbarui.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../masyarakat/pengaduan/index.php");
        exit;

    break;

        // ===========================
    // HAPUS PENGADUAN
    // ===========================
    case "hapus":

        $id = (int)$_POST['id'];
        $id_user = $_SESSION['id'];

        // Ambil foto milik user
        $stmt = mysqli_prepare(

            $conn,

            "SELECT foto
             FROM pengaduan
             WHERE id = ?
             AND id_user = ?"

        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $id,
            $id_user
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result)==0){

            $_SESSION['error'] = "Data tidak ditemukan.";

            header("Location: ../masyarakat/pengaduan/index.php");
            exit;

        }

        $data = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        // Hapus file foto
        if(!empty($data['foto'])){

            $path = "../uploads/pengaduan/" . $data['foto'];

            if(file_exists($path)){

                unlink($path);

            }

        }

        // Hapus data
        $stmt = mysqli_prepare(

            $conn,

            "DELETE
             FROM pengaduan
             WHERE id = ?
             AND id_user = ?"

        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $id,
            $id_user
        );

        if(mysqli_stmt_execute($stmt)){

            $_SESSION['success'] = "Pengaduan berhasil dihapus.";

        }else{

            $_SESSION['error'] = "Pengaduan gagal dihapus.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../masyarakat/pengaduan/index.php");
        exit;

    break;

    // ======================================
// VERIFIKASI PENGADUAN (ADMIN)
// ======================================

case "verifikasi":

    if ($_SESSION['role'] != "admin") {

        $_SESSION['error'] = "Akses ditolak.";

        header("Location: ../login/index.php");
        exit;

    }

    $id = (int) $_POST['id'];

    $status = trim($_POST['status']);

    $catatan = trim($_POST['catatan']);

    // Cek data pengaduan

    $stmt = mysqli_prepare(

        $conn,

        "SELECT id
        FROM pengaduan
        WHERE id = ?"

    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {

        $_SESSION['error'] = "Data pengaduan tidak ditemukan.";

        header("Location: ../admin/pengaduan/index.php");
        exit;

    }

    mysqli_stmt_close($stmt);

    // Update status dan catatan

    $stmt = mysqli_prepare(

        $conn,

        "UPDATE pengaduan
        SET status = ?, catatan = ?
        WHERE id = ?"

    );

    mysqli_stmt_bind_param(

        $stmt,

        "ssi",

        $status,

        $catatan,

        $id

    );

    if (mysqli_stmt_execute($stmt)) {

        $_SESSION['success'] = "Pengaduan berhasil diverifikasi.";

    } else {

        $_SESSION['error'] = "Verifikasi pengaduan gagal.";

    }

    mysqli_stmt_close($stmt);

    header("Location: ../admin/pengaduan/index.php");

    exit;

break;

    // ===========================
    // DEFAULT
    // ===========================
    default:

        header("Location: ../masyarakat/pengaduan/index.php");
        exit;

}

mysqli_close($conn);

?>