<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "superadmin") {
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

            <h4>Tambah Nomor Darurat</h4>

        </div>

        <div class="card-body">

            <form
                action="../../controllers/NomorDaruratController.php"
                method="POST">

                <input
                    type="hidden"
                    name="aksi"
                    value="tambah">

                <div class="mb-3">

                    <label class="form-label">

                        Nama Instansi

                    </label>

                    <input
                        type="text"
                        name="nama_instansi"
                        class="form-control"
                        placeholder="Contoh: Polres Kota, Ambulans, Damkar"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Nomor Telepon

                    </label>

                    <input
                        type="text"
                        name="nomor_telepon"
                        class="form-control"
                        placeholder="Contoh: 110"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Deskripsi

                    </label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan deskripsi layanan..."
                        required></textarea>

                </div>

                <div class="d-flex justify-content-end">

                    <a
                        href="index.php"
                        class="btn btn-secondary me-2">

                        <i class="fas fa-arrow-left"></i>

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>