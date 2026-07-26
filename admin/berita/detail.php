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

            <h4>Detail Berita</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="25%">Judul Berita</th>

                    <td><?= htmlspecialchars($data['judul']); ?></td>

                </tr>

                <tr>

                    <th>Tanggal</th>

                    <td><?= date('d-m-Y', strtotime($data['tanggal'])); ?></td>

                </tr>

                <tr>

                    <th>Isi Berita</th>

                    <td><?= nl2br(htmlspecialchars($data['isi'])); ?></td>

                </tr>

                <tr>

                    <th>Gambar</th>

                    <td>

                        <?php if(!empty($data['gambar'])) : ?>

                            <img
                                src="../../uploads/berita/<?= htmlspecialchars($data['gambar']); ?>"
                                class="img-fluid rounded"
                                width="500">

                        <?php else : ?>

                            <span class="text-muted">

                                Tidak ada gambar.

                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

            </table>

            <div class="mt-3">

                <a
                    href="index.php"
                    class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

                <a
                    href="edit.php?id=<?= $data['id']; ?>"
                    class="btn btn-warning">

                    <i class="fas fa-edit"></i>

                    Edit

                </a>

            </div>

        </div>

    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>