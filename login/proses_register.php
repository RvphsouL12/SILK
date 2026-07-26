<?php

session_start();
require_once "../config/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = "masyarakat";

    // Cek email sudah ada atau belum
    $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");

    mysqli_stmt_bind_param($cek, "s", $email);

    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil) > 0) {

        $_SESSION['error'] = "Email sudah terdaftar.";

        header("Location: register.php");
        exit;
    }

    mysqli_stmt_close($cek);

    // Simpan data
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (nama, email, password, role)
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $nama,
        $email,
        $password,
        $role
    );

    if (mysqli_stmt_execute($stmt)) {

        $_SESSION['success'] = "Registrasi berhasil. Silakan login.";

        header("Location: index.php");

    } else {

        $_SESSION['error'] = "Registrasi gagal.";

        header("Location: register.php");

    }

    mysqli_stmt_close($stmt);

}
?>