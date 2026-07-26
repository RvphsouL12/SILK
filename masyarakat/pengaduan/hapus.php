<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "masyarakat") {
    header("Location: ../../login/index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];
$id_user = $_SESSION['id'];

// Ambil data pengaduan milik user
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM pengaduan
     WHERE id = ? AND id_user = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $id_user);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    header("Location: index.php");
    exit;

}

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Tidak boleh dihapus jika sudah diproses
if ($data['status'] != "Menunggu") {

    $_SESSION['error'] = "Pengaduan yang sudah diproses tidak dapat dihapus.";

    header("Location: index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
require_once "../../includes/sidebar.php";
?>

<div class="container-fluid">

    <div class="card border-danger">

        <div class="card-header bg-danger text-white">

            <h4>Hapus Pengaduan</h4>

        </div>

        <div class="card-body">

            <div class="alert alert-warning">

                <h5>Apakah Anda yakin ingin menghapus pengaduan ini?</h5>

                <hr>

                <p><strong>Judul :</strong> <?= htmlspecialchars($data['judul']); ?></p>

                <p><strong>Kategori :</strong> <?= htmlspecialchars($data['kategori']); ?></p>

                <p><strong>Status :</strong> <?= htmlspecialchars($data['status']); ?></p>

                <p class="mb-0 text-danger">
                    Data yang dihapus tidak dapat dikembalikan.
                </p>

            </div>

            <form action="../../controllers/PengaduanController.php" method="POST">

                <input type="hidden" name="aksi" value="hapus">

                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <a href="index.php" class="btn btn-secondary">

                    Batal

                </a>

                <button type="submit" class="btn btn-danger">

                    Ya, Hapus

                </button>

            </form>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>