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

    <div class="card shadow">

        <div class="card-header bg-danger text-white">

            <h4 class="mb-0">

                <i class="fas fa-phone-alt"></i>

                <?= htmlspecialchars($data['nama_instansi']); ?>

            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="30%">

                        Nama Instansi

                    </th>

                    <td>

                        <?= htmlspecialchars($data['nama_instansi']); ?>

                    </td>

                </tr>

                <tr>

                    <th>

                        Nomor Telepon

                    </th>

                    <td>

                        <strong class="text-primary">

                            <?= htmlspecialchars($data['nomor_telepon']); ?>

                        </strong>

                    </td>

                </tr>

                <tr>

                    <th>

                        Deskripsi

                    </th>

                    <td>

                        <?= nl2br(htmlspecialchars($data['deskripsi'])); ?>

                    </td>

                </tr>

                <?php if(isset($data['created_at'])) : ?>

                <tr>

                    <th>

                        Ditambahkan

                    </th>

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
                    href="tel:<?= htmlspecialchars($data['nomor_telepon']); ?>"
                    class="btn btn-success">

                    <i class="fas fa-phone"></i>

                    Hubungi Sekarang

                </a>

            </div>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>