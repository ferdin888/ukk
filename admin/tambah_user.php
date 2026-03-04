<?php
session_start();
include '../koneksi.php';

// PROTEKSI ADMIN
if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

// PROSES SIMPAN
if(isset($_POST['simpan'])){

    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Cek username sudah ada
    $cek = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){
        $error = "Username sudah digunakan!";
    } else {

        mysqli_query($koneksi,"
        INSERT INTO user (nama,username,password,role,status)
        VALUES('$nama','$username','$password','$role','aktif')
        ");

        header("Location: user.php?msg=tambah");
        exit;
    }
}

include '../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">➕ Tambah User</h4>
    <a href="user.php" class="btn btn-secondary">
        ← Kembali
    </a>
</div>

<?php if(isset($error)): ?>
<div class="alert alert-danger">
    <?= $error ?>
</div>
<?php endif; ?>

<div class="card shadow-sm border-0">
<div class="card-body">

<form method="POST">

<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Role</label>
    <select name="role" class="form-select" required>
        <option value="user">User</option>
        <option value="petugas">Petugas</option>
        <option value="admin">Admin</option>
    </select>
</div>

<button type="submit" name="simpan" class="btn btn-primary">
    💾 Simpan
</button>

</form>

</div>
</div>

<?php include '../layout/footer.php'; ?>
