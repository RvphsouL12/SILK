<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../../login/index.php");
    exit;
}

$id_user = $_SESSION['id'];

// Ambil data masyarakat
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
            <h4>Ambil Antrian SIM</h4>
        </div>

        <div class="card-body">

            <form action="../../controllers/SimController.php"
                  method="POST">

                <input type="hidden" name="aksi" value="tambah">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        class="form-control"
                        name="nama"
                        value="<?= htmlspecialchars($user['nama']); ?>"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIK</label>
                    <input
                        type="text"
                        class="form-control"
                        name="nik"
                        value="<?= htmlspecialchars($user['nik']); ?>"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input
                        type="text"
                        class="form-control"
                        name="nomor_hp"
                        value="<?= htmlspecialchars($user['nomor_hp']); ?>"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis SIM</label>

                    <select
                        name="jenis_sim"
                        class="form-select"
                        required>

                        <option value="">-- Pilih Jenis SIM --</option>
                        <option value="SIM A">SIM A</option>
                        <option value="SIM B">SIM B</option>
                        <option value="SIM C">SIM C</option>
                        <option value="SIM D">SIM D</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        class="form-control"
                        name="tanggal"
                        min="<?= date('Y-m-d'); ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Jam
                    </label>

                    <input
                        type="time"
                        class="form-control"
                        name="jam"
                        required>

                </div>

                <div class="d-flex justify-content-end">

                    <a href="index.php"
                       class="btn btn-secondary me-2">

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