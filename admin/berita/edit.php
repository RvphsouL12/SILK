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
    "SELECT * FROM berita WHERE id = ?"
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

            <h4>Edit Berita</h4>

        </div>

        <div class="card-body">

            <form
                action="../../controllers/BeritaController.php"
                method="POST"
                enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="aksi"
                    value="edit">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $data['id']; ?>">

                <div class="mb-3">

                    <label class="form-label">

                        Judul Berita

                    </label>

                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        value="<?= htmlspecialchars($data['judul']); ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Isi Berita

                    </label>

                    <textarea
                        name="isi"
                        rows="8"
                        class="form-control"
                        required><?= htmlspecialchars($data['isi']); ?></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Tanggal

                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= $data['tanggal']; ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Gambar Saat Ini

                    </label>

                    <br>

                    <?php if (!empty($data['gambar'])) : ?>

                        <img
                            src="../../uploads/berita/<?= htmlspecialchars($data['gambar']); ?>"
                            width="250"
                            class="img-thumbnail">

                    <?php else : ?>

                        <p class="text-muted">

                            Belum ada gambar.

                        </p>

                    <?php endif; ?>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Ganti Gambar (Opsional)

                    </label>

                    <input
                        type="file"
                        name="gambar"
                        class="form-control"
                        accept=".jpg,.jpeg,.png">

                    <small class="text-muted">

                        Kosongkan jika tidak ingin mengganti gambar.

                    </small>

                </div>

                <div class="d-flex justify-content-end">

                    <a
                        href="index.php"
                        class="btn btn-secondary me-2">

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-warning">

                        <i class="fas fa-save"></i>

                        Update Berita

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>