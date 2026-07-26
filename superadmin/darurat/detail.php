<?php
require_once "../../config/auth.php";
require_once "../../config/koneksi.php";

if ($_SESSION['role'] != "superadmin") {
    header("Location: ../../login/index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare(

    $conn,

    "SELECT *
    FROM nomor_darurat
    WHERE id = ?"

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

            <h4>Detail Nomor Darurat</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="30%">Nama Instansi</th>

                    <td><?= htmlspecialchars($data['nama_instansi']); ?></td>

                </tr>

                <tr>

                    <th>Nomor Telepon</th>

                    <td><?= htmlspecialchars($data['nomor_telepon']); ?></td>

                </tr>

                <tr>

                    <th>Deskripsi</th>

                    <td><?= nl2br(htmlspecialchars($data['deskripsi'])); ?></td>

                </tr>

                <?php if(isset($data['created_at'])) : ?>

                <tr>

                    <th>Dibuat Pada</th>

                    <td>

                        <?= date('d-m-Y H:i', strtotime($data['created_at'])); ?>

                    </td>

                </tr>

                <?php endif; ?>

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

<?php
require_once "../../includes/footer.php";
?>