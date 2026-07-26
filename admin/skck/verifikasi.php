<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../../login/index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        skck.*,
        users.nama
    FROM skck
    JOIN users
        ON skck.id_user = users.id
    WHERE skck.id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    header("Location: index.php");
    exit;

}

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h4>Verifikasi Permohonan SKCK</h4>

        </div>

        <div class="card-body">

            <form
                action="../../controllers/SkckController.php"
                method="POST">

                <input
                    type="hidden"
                    name="aksi"
                    value="verifikasi">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $data['id']; ?>">

                <div class="mb-3">

                    <label class="form-label">

                        Nama Pemohon

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nama']); ?>"
                        readonly>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        NIK

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nik']); ?>"
                        readonly>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Keperluan

                    </label>

                    <textarea
                        class="form-control"
                        rows="3"
                        readonly><?= htmlspecialchars($data['keperluan']); ?></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-select"
                        required>

                        <option value="Diproses">

                            Diproses

                        </option>

                        <option value="Selesai">

                            Selesai

                        </option>

                        <option value="Ditolak">

                            Ditolak

                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Catatan Admin

                    </label>

                    <textarea
                        name="catatan"
                        rows="5"
                        class="form-control"
                        placeholder="Masukkan catatan jika diperlukan..."></textarea>

                </div>

                <div class="text-end">

                    <a
                        href="index.php"
                        class="btn btn-secondary">

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Simpan Verifikasi

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>