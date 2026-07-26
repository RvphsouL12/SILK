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

// Ambil data antrian milik user
$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM antrian_sim
     WHERE id = ? AND id_user = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $id_user);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {

    $_SESSION['error'] = "Data tidak ditemukan.";

    header("Location: index.php");
    exit;

}

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Tidak boleh dibatalkan jika sudah selesai
if ($data['status'] != "Menunggu") {

    $_SESSION['error'] = "Antrian tidak dapat dibatalkan.";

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

            <h4>Batalkan Antrian SIM</h4>

        </div>

        <div class="card-body">

            <div class="alert alert-warning">

                <h5>Apakah Anda yakin ingin membatalkan antrian ini?</h5>

                <hr>

                <p><strong>Nomor Antrian :</strong> <?= htmlspecialchars($data['nomor_antrian']); ?></p>

                <p><strong>Jenis SIM :</strong> <?= htmlspecialchars($data['jenis_sim']); ?></p>

                <p><strong>Tanggal :</strong> <?= date('d-m-Y', strtotime($data['tanggal'])); ?></p>

                <p><strong>Jam :</strong> <?= substr($data['jam'],0,5); ?></p>

                <p class="text-danger mb-0">
                    Setelah dibatalkan, Anda harus mengambil nomor antrian baru.
                </p>

            </div>

            <form action="../../controllers/SimController.php" method="POST">

                <input type="hidden" name="aksi" value="batal">

                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <a href="index.php" class="btn btn-secondary">

                    Kembali

                </a>

                <button type="submit" class="btn btn-danger">

                    Ya, Batalkan

                </button>

            </form>

        </div>

    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>