<?php
session_start();
require_once "../config/koneksi.php";

// Pastikan user login
if (!isset($_SESSION['login'])) {

    header("Location: ../login/index.php");
    exit;

}

// Pastikan role masyarakat
if ($_SESSION['role'] != "masyarakat") {

    header("Location: ../login/index.php");
    exit;

}

date_default_timezone_set("Asia/Jakarta");

$aksi = $_POST['aksi'] ?? '';

switch ($aksi) {

    // ===========================
    // TAMBAH ANTRIAN SKCK
    // ===========================
    case "tambah":

        $id_user    = $_SESSION['id'];
        $nama       = trim($_POST['nama']);
        $nik        = trim($_POST['nik']);
        $nomor_hp   = trim($_POST['nomor_hp']);
        $keperluan  = trim($_POST['keperluan']);
        $tanggal    = $_POST['tanggal'];
        $jam        = $_POST['jam'];

        // Validasi
        if (
            empty($nama) ||
            empty($nik) ||
            empty($nomor_hp) ||
            empty($keperluan) ||
            empty($tanggal) ||
            empty($jam)
        ) {

            $_SESSION['error'] = "Semua data wajib diisi.";

            header("Location: ../masyarakat/skck/daftar.php");
            exit;

        }

        // Validasi tanggal
        if ($tanggal < date("Y-m-d")) {

            $_SESSION['error'] = "Tanggal tidak valid.";

            header("Location: ../masyarakat/skck/daftar.php");
            exit;

        }

        // Validasi jam pelayanan
        if ($jam < "08:00" || $jam > "15:00") {

            $_SESSION['error'] = "Jam pelayanan hanya pukul 08.00 - 15.00.";

            header("Location: ../masyarakat/skck/daftar.php");
            exit;

        }

        // Cek apakah masih memiliki antrian aktif
        $cek = mysqli_prepare(
            $conn,
            "SELECT id
             FROM antrian_skck
             WHERE id_user = ?
             AND status IN ('Menunggu','Dipanggil')"
        );

        mysqli_stmt_bind_param($cek, "i", $id_user);

        mysqli_stmt_execute($cek);

        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {

            $_SESSION['error'] = "Anda masih memiliki antrian SKCK yang aktif.";

            header("Location: ../masyarakat/skck/index.php");
            exit;

        }

        mysqli_stmt_close($cek);

        // Generate Nomor Antrian
        $stmt = mysqli_prepare(
            $conn,
            "SELECT COUNT(*) AS total
             FROM antrian_skck
             WHERE tanggal = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $tanggal);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $row = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        $urutan = $row['total'] + 1;

        $nomor_antrian =
            "SKCK" .
            date("Ymd", strtotime($tanggal)) .
            "-" .
            str_pad($urutan, 3, "0", STR_PAD_LEFT);

        $status = "Menunggu";

        // Simpan Database
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO antrian_skck
            (
                id_user,
                nama,
                nik,
                nomor_hp,
                keperluan,
                tanggal,
                jam,
                nomor_antrian,
                status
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
            $nama,
            $nik,
            $nomor_hp,
            $keperluan,
            $tanggal,
            $jam,
            $nomor_antrian,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] =
                "Nomor Antrian Anda : " . $nomor_antrian;

        } else {

            $_SESSION['error'] =
                "Gagal mengambil antrian SKCK.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../masyarakat/skck/index.php");
        exit;

    break;

    // ===========================
    // BATAL ANTRIAN SKCK
    // ===========================
    case "batal":

        $id = (int)$_POST['id'];
        $id_user = $_SESSION['id'];

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE antrian_skck
             SET status='Batal'
             WHERE id=?
             AND id_user=?
             AND status='Menunggu'"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $id,
            $id_user
        );

        if (mysqli_stmt_execute($stmt)) {

            if (mysqli_stmt_affected_rows($stmt) > 0) {

                $_SESSION['success'] =
                    "Antrian berhasil dibatalkan.";

            } else {

                $_SESSION['error'] =
                    "Antrian tidak dapat dibatalkan.";

            }

        } else {

            $_SESSION['error'] =
                "Terjadi kesalahan.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../masyarakat/skck/index.php");
        exit;

    break;

        // ===========================
    // VERIFIKASI SKCK
    // ===========================
    case "verifikasi":

        $id      = (int)$_POST['id'];
        $status  = trim($_POST['status']);
        $catatan = trim($_POST['catatan']);

        // Cek data SKCK
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id
             FROM skck
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 0) {

            $_SESSION['error'] = "Data SKCK tidak ditemukan.";

            header("Location: ../admin/skck/index.php");
            exit;
        }

        mysqli_stmt_close($stmt);

        // Update status
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE skck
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

            $_SESSION['success'] = "Permohonan SKCK berhasil diverifikasi.";

        } else {

            $_SESSION['error'] = "Verifikasi SKCK gagal.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../admin/skck/index.php");
        exit;

    break;

    default:

        header("Location: ../masyarakat/skck/index.php");
        exit;

}



