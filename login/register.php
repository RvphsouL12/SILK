<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | Sistem Informasi Layanan Kepolisian</title>

<link rel="stylesheet" href="../vendor/plugins/fontawesome-free/css/all.min.css">

<link rel="stylesheet" href="../vendor/plugins/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="../vendor/dist/css/adminlte.min.css">

<link rel="stylesheet" href="../assets/css/login.css">

</head>

<body class="login-page">

<div class="login-wrapper">

<div class="login-card">

<div class="text-center mb-3">

<img src="../assets/img/polresta_pku.png" class="logo-polri">

</div>

<h2 class="judul-login">

SISTEM INFORMASI

<br>

LAYANAN KEPOLISIAN

</h2>

<p class="subjudul-login">

Pelayanan Digital Kepolisian Republik Indonesia

<br>

Cepat • Transparan • Terpercaya

</p>

<form action="proses_register.php" method="POST">

<div class="form-group">

<label>Nama Lengkap</label>

<div class="input-group">

<input
type="text"
name="nama"
class="form-control"
placeholder="Masukkan Nama Lengkap"
required>

<div class="input-group-append">

<span class="input-group-text">

<i class="fas fa-user"></i>

</span>

</div>

</div>

</div>

<div class="form-group">

<label>Email</label>

<div class="input-group">

<input
type="email"
name="email"
class="form-control"
placeholder="Masukkan Email"
required>

<div class="input-group-append">

<span class="input-group-text">

<i class="fas fa-envelope"></i>

</span>

</div>

</div>

</div>

<div class="form-group">

<label>Nomor HP</label>

<div class="input-group">

<input
type="text"
name="telepon"
class="form-control"
placeholder="08xxxxxxxxxx"
required>

<div class="input-group-append">

<span class="input-group-text">

<i class="fas fa-phone"></i>

</span>

</div>

</div>

</div>

<div class="form-group">

<label>Password</label>

<div class="input-group">

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan Password"
required>

<div class="input-group-append">

<span class="input-group-text">

<i class="fas fa-lock"></i>

</span>

</div>

</div>

</div>

<div class="form-group">

<label>Konfirmasi Password</label>

<div class="input-group">

<input
type="password"
name="konfirmasi_password"
class="form-control"
placeholder="Ulangi Password"
required>

<div class="input-group-append">

<span class="input-group-text">

<i class="fas fa-lock"></i>

</span>

</div>

</div>

</div>

<button
type="submit"
class="btn btn-login btn-block">

<i class="fas fa-user-plus"></i>

Daftar Sekarang

</button>

<div class="text-center mt-4">

Sudah punya akun?

<a href="login.php" class="link-login">

Login

</a>

</div>

<div class="copyright">

© 2026 Sistem Informasi Layanan Kepolisian

</div>

</form>

</div>

</div>

<script src="../vendor/plugins/jquery/jquery.min.js"></script>

<script src="../vendor/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../vendor/dist/js/adminlte.min.js"></script>

</body>

</html>