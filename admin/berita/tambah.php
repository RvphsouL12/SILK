<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "admin") {
    header("Location: ../../login/index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h4>Tambah Berita</h4>

        </div>

        <div class="card-body">

            <form
                action="../../controllers/BeritaController.php"
                method="POST"
                enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="aksi"
                    value="tambah">

                <div class="mb-3">

                    <label class="form-label">

                        Judul Berita

                    </label>

                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        placeholder="Masukkan judul berita"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Isi Berita

                    </label>

                    <textarea
                        name="isi"
                        class="form-control"
                        rows="8"
                        placeholder="Masukkan isi berita..."
                        required></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Tanggal

                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= date('Y-m-d'); ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Upload Gambar

                    </label>

                    <input
                        type="file"
                        name="gambar"
                        class="form-control"
                        accept=".jpg,.jpeg,.png">

                    <small class="text-muted">

                        Format: JPG, JPEG, PNG (Maksimal 2 MB)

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
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>

                        Simpan Berita

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>