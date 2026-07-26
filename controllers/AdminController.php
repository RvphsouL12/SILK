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
    // TAMBAH ADMIN
    // ==========================================

    case "tambah":

        $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
        $email    = mysqli_real_escape_string($conn, $_POST['email']);
        $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $role = "admin";

        // Cek email

        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM users
            WHERE email = ?"

        );

        mysqli_stmt_bind_param($cek, "s", $email);

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {

            $_SESSION['error'] = "Email sudah digunakan.";

            header("Location: ../superadmin/admin/tambah.php");
            exit;

        }

        mysqli_stmt_close($cek);

        // Simpan admin

        $stmt = mysqli_prepare(

            $conn,

            "INSERT INTO users
            (nama,email,no_hp,password,role)
            VALUES (?,?,?,?,?)"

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

            $_SESSION['success'] = "Admin berhasil ditambahkan.";

        } else {

            $_SESSION['error'] = "Admin gagal ditambahkan.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/admin/index.php");

        exit;

    break;

    // ==========================================
    // EDIT ADMIN
    // ==========================================
        case "edit":

        $id       = (int) $_POST['id'];
        $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
        $email    = mysqli_real_escape_string($conn, $_POST['email']);
        $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
        $password = trim($_POST['password']);

        $role = "admin";

        // Cek email dipakai admin lain atau tidak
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

            header("Location: ../superadmin/admin/edit.php?id=".$id);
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

            $_SESSION['success'] = "Data admin berhasil diperbarui.";

        } else {

            $_SESSION['error'] = "Data admin gagal diperbarui.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/admin/index.php");

        exit;

    break;

    // ==========================================
    // HAPUS ADMIN
    // ==========================================
        case "hapus":

        if (!isset($_GET['id'])) {

            header("Location: ../superadmin/admin/index.php");
            exit;

        }

        $id = (int) $_GET['id'];

        // Pastikan data admin ada
        $cek = mysqli_prepare(

            $conn,

            "SELECT id
            FROM users
            WHERE id = ?
            AND role = 'admin'"

        );

        mysqli_stmt_bind_param($cek, "i", $id);

        mysqli_stmt_execute($cek);

        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) == 0) {

            $_SESSION['error'] = "Data admin tidak ditemukan.";

            header("Location: ../superadmin/admin/index.php");
            exit;

        }

        mysqli_stmt_close($cek);

        // Hapus admin
        $stmt = mysqli_prepare(

            $conn,

            "DELETE FROM users
            WHERE id = ?
            AND role = 'admin'"

        );

        mysqli_stmt_bind_param(

            $stmt,

            "i",

            $id

        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['success'] = "Admin berhasil dihapus.";

        } else {

            $_SESSION['error'] = "Admin gagal dihapus.";

        }

        mysqli_stmt_close($stmt);

        header("Location: ../superadmin/admin/index.php");

        exit;

    break;

    default:

        $_SESSION['error'] = "Aksi tidak ditemukan.";

        header("Location: ../superadmin/admin/index.php");

    break;

}

mysqli_close($conn);