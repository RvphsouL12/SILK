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
    // TAMBAH PENGGUNA
    // ==========================================

    case "tambah":

        $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
        $email    = mysqli_real_escape_string($conn, $_POST['email']);
        $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role     = mysqli_real_escape_string($conn, $_POST['role']);

        // Cek email sudah digunakan atau belum

        $cek = mysqli_prepare(

            $conn,

            "SELECT id FROM users WHERE email = ?"

        );

        mysqli_stmt_bind_param($cek, "s", $email);

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {

            $_SESSION['error'] = "Email sudah digunakan.";

            header("Location: ../superadmin/pengguna/tambah.php");
            exit;

        }

        mysqli_stmt_close($cek);

        // Simpan pengguna

        $stmt = mysqli_prepare(

            $conn,

            "INSERT INTO users
            (nama, email, no_hp, password, role)
            VALUES (?, ?, ?, ?, ?)"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "sssss",

            $nama,
            $email,
            $no_hp,
            $password,
            $role

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Pengguna berhasil ditambahkan.";

        } else {

            $_SESSION['error'] = "Pengguna gagal ditambahkan.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/pengguna/index.php");

        exit;

    break;

    // ==========================================
    // EDIT PENGGUNA
    // ==========================================
        case "edit":

        $id      = (int) $_POST['id'];
        $nama    = mysqli_real_escape_string($conn, $_POST['nama']);
        $email   = mysqli_real_escape_string($conn, $_POST['email']);
        $no_hp   = mysqli_real_escape_string($conn, $_POST['no_hp']);
        $role    = mysqli_real_escape_string($conn, $_POST['role']);
        $password = trim($_POST['password']);

        // Cek email dipakai user lain atau tidak
        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM users
            WHERE email = ?
            AND id != ?"

        );

        mysqli_stmt_bind_param(

            $cek,

            "si",

            $email,

            $id

        );

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {

            $_SESSION['error'] = "Email sudah digunakan.";

            header("Location: ../superadmin/pengguna/edit.php?id=".$id);

            exit;

        }

        mysqli_stmt_close($cek);

        // Jika password diisi
        if (!empty($password)) {

            $password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(

                $conn,

                "UPDATE users
                SET nama=?,
                    email=?,
                    no_hp=?,
                    password=?,
                    role=?
                WHERE id=?"

            );

            mysqli_stmt_bind_param(

                $stmt,

                "sssssi",

                $nama,
                $email,
                $no_hp,
                $password,
                $role,
                $id

            );

        } else {

            // Password tidak diubah

            $stmt = mysqli_prepare(

                $conn,

                "UPDATE users
                SET nama=?,
                    email=?,
                    no_hp=?,
                    role=?
                WHERE id=?"

            );

            mysqli_stmt_bind_param(

                $stmt,

                "ssssi",

                $nama,
                $email,
                $no_hp,
                $role,
                $id

            );

        }

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Data pengguna berhasil diperbarui.";

        } else {

            $_SESSION['error'] = "Data pengguna gagal diperbarui.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/pengguna/index.php");

        exit;

    break;

    // ==========================================
    // HAPUS PENGGUNA
    // ==========================================
        case "hapus":

        if (!isset($_GET['id'])) {

            header("Location: ../superadmin/pengguna/index.php");
            exit;

        }

        $id = (int) $_GET['id'];

        // Cegah Super Admin menghapus akun sendiri
        if (isset($_SESSION['id']) && $_SESSION['id'] == $id) {

            $_SESSION['error'] = "Anda tidak dapat menghapus akun yang sedang digunakan.";

            header("Location: ../superadmin/pengguna/index.php");
            exit;

        }

        // Pastikan data ada
        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM users
            WHERE id = ?"

        );

        mysqli_stmt_bind_param($cek, "i", $id);

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) == 0) {

            $_SESSION['error'] = "Data pengguna tidak ditemukan.";

            header("Location: ../superadmin/pengguna/index.php");
            exit;

        }

        mysqli_stmt_close($cek);

        // Hapus pengguna
        $stmt = mysqli_prepare(

            $conn,

            "DELETE FROM users
            WHERE id = ?"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "i",

            $id

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Pengguna berhasil dihapus.";

        } else {

            $_SESSION['error'] = "Pengguna gagal dihapus.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/pengguna/index.php");

        exit;

    break;

    default:

        $_SESSION['error'] = "Aksi tidak ditemukan.";

        header("Location: ../superadmin/pengguna/index.php");

    break;

}

mysqli_close($conn);