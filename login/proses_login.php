<?php

session_start();
require_once "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepared Statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "masyarakat") {

                header("Location: ../masyarakat/dashboard.php");

            } elseif ($user['role'] == "admin") {

                header("Location: ../admin/dashboard.php");

            } else {

                header("Location: ../superadmin/dashboard.php");

            }

            exit;

        } else {

            $_SESSION['error'] = "Password salah.";

            header("Location: index.php");
            exit;

        }

    } else {

        $_SESSION['error'] = "Email tidak ditemukan.";

        header("Location: index.php");
        exit;

    }

    mysqli_stmt_close($stmt);

}
?>