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

$id = (int)$_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result)==0){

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

            <h4>Edit Pengguna</h4>

        </div>

        <div class="card-body">

            <form
                action="../../controllers/UserController.php"
                method="POST">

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

                        Nama Lengkap

                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nama']); ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($data['email']); ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Nomor HP

                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="form-control"
                        value="<?= htmlspecialchars($data['no_hp']); ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Password Baru

                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Kosongkan jika tidak ingin mengganti password">

                    <small class="text-muted">

                        Password hanya akan diubah jika diisi.

                    </small>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Role

                    </label>

                    <select
                        name="role"
                        class="form-select"
                        required>

                        <option value="superadmin"
                            <?= $data['role']=="superadmin" ? "selected" : ""; ?>>

                            Super Admin

                        </option>

                        <option value="admin"
                            <?= $data['role']=="admin" ? "selected" : ""; ?>>

                            Admin

                        </option>

                        <option value="masyarakat"
                            <?= $data['role']=="masyarakat" ? "selected" : ""; ?>>

                            Masyarakat

                        </option>

                    </select>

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

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php
require_once "../../includes/footer.php";
?>