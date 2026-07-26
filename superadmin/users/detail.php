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
    "SELECT * FROM users WHERE id = ?"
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

            <h4>Detail Pengguna</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="25%">Nama Lengkap</th>

                    <td><?= htmlspecialchars($data['nama']); ?></td>

                </tr>

                <tr>

                    <th>Email</th>

                    <td><?= htmlspecialchars($data['email']); ?></td>

                </tr>

                <tr>

                    <th>Nomor HP</th>

                    <td><?= htmlspecialchars($data['no_hp']); ?></td>

                </tr>

                <tr>

                    <th>Role</th>

                    <td>

                        <?php

                        if($data['role']=="superadmin"){

                            echo "<span class='badge bg-danger'>Super Admin</span>";

                        }elseif($data['role']=="admin"){

                            echo "<span class='badge bg-primary'>Admin Kepolisian</span>";

                        }else{

                            echo "<span class='badge bg-success'>Masyarakat</span>";

                        }

                        ?>

                    </td>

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