<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Sistem Informasi Layanan Kepolisian</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="../vendor/plugins/fontawesome-free/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="../vendor/dist/css/adminlte.min.css">

    <!-- CSS Custom -->
    <link rel="stylesheet" href="../assets/css/login.css">

</head>

<body>

<div class="login-container">

    <div class="login-card">

        <div class="logo">

            <img src="../assets/img/polresta_pku.png" alt="Logo POLRI">

        </div>

        <h2>

            SISTEM INFORMASI<br>

            LAYANAN KEPOLISIAN

        </h2>

        <p>

            Pelayanan Digital Kepolisian Republik Indonesia<br>

            Cepat • Transparan • Terpercaya

        </p>

        <form action="proses_login.php" method="POST">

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

            <button
                type="submit"
                class="btn btn-login btn-block">

                <i class="fas fa-sign-in-alt"></i>

                Login

            </button>

        </form>

        <div class="register">

            Belum punya akun?

            <a href="register.php">

                Daftar Sekarang

            </a>

        </div>

        <div class="copyright">

            © 2026 Sistem Informasi Layanan Kepolisian

        </div>

    </div>

</div>

<script src="../vendor/plugins/jquery/jquery.min.js"></script>

<script src="../vendor/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="../vendor/dist/js/adminlte.min.js"></script>

</body>

</html>