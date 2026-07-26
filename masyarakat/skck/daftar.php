<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../../login/index.php");
    exit;
}

$id_user = $_SESSION['id'];

// Ambil data user
$stmt = mysqli_prepare(
    $conn,
    "SELECT nama, nik, nomor_hp
     FROM users
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h4>Ambil Antrian SKCK</h4>
        </div>

        <div class="card-body">

            <form action="../../controllers/SkckController.php" method="POST">

                <input type="hidden" name="aksi" value="tambah">

                <div class="mb-3">
                    <label>Nama Lengkap</label>

                    <input
                        type="text"
                        class="form-control"
                        name="nama"
                        value="<?= htmlspecialchars($user['nama']); ?>"
                        readonly>
                </div>

                <div class="mb-3">
                    <label>NIK</label>

                    <input
                        type="text"
                        class="form-control"
                        name="nik"
                        value="<?= htmlspecialchars($user['nik']); ?>"
                        readonly>
                </div>

                <div class="mb-3">
                    <label>Nomor HP</label>

                    <input
                        type="text"
                        class="form-control"
                        name="nomor_hp"
                        value="<?= htmlspecialchars($user['nomor_hp']); ?>"
                        readonly>
                </div>

                <div class="mb-3">

                    <label>Keperluan SKCK</label>

                    <select
                        name="keperluan"
                        class="form-select"
                        required>

                        <option value="">-- Pilih Keperluan --</option>

                        <option value="Melamar Pekerjaan">
                            Melamar Pekerjaan
                        </option>

                        <option value="Melanjutkan Pendidikan">
                            Melanjutkan Pendidikan
                        </option>

                        <option value="Pembuatan Paspor">
                            Pembuatan Paspor
                        </option>

                        <option value="Keperluan Administrasi">
                            Keperluan Administrasi
                        </option>

                        <option value="Lainnya">
                            Lainnya
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Tanggal</label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        min="<?= date('Y-m-d'); ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label>Jam</label>

                    <input
                        type="time"
                        name="jam"
                        class="form-control"
                        required>

                </div>

                <div class="d-flex justify-content-end">

                    <a href="index.php" class="btn btn-secondary me-2">

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Ambil Antrian

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>