<?php
session_start();
include '../koneksi.php';
include '../function/log.php';

// ============================
// PROTEKSI ADMIN
// ============================
if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

// ============================
// VALIDASI ID
// ============================
if(!isset($_GET['id'])){
    header("Location: user.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data user
$data = mysqli_query($koneksi,"SELECT * FROM user WHERE id='$id'");
$row  = mysqli_fetch_assoc($data);

if(!$row){
    header("Location: user.php");
    exit;
}

// ============================
// PROSES UPDATE
// ============================
if(isset($_POST['update'])){

    $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);
    $status   = mysqli_real_escape_string($koneksi, $_POST['status']);

    if($nama != "" && $username != "" && $role != ""){

        // Cek username duplikat
        $cek = mysqli_query($koneksi,"
            SELECT id FROM user 
            WHERE username='$username' AND id != '$id'
        ");

        if(mysqli_num_rows($cek) > 0){
            $error = "Username sudah digunakan!";
        }else{

            // Jika password diisi → update password
            if(!empty($password)){

                $hash = password_hash($password, PASSWORD_DEFAULT);

                $update = mysqli_query($koneksi,"
                    UPDATE user SET
                        nama='$nama',
                        username='$username',
                        password='$hash',
                        role='$role',
                        status='$status'
                    WHERE id='$id'
                ");

            }else{

                // Jika password kosong → tidak diubah
                $update = mysqli_query($koneksi,"
                    UPDATE user SET
                        nama='$nama',
                        username='$username',
                        role='$role',
                        status='$status'
                    WHERE id='$id'
                ");
            }

            if($update){

                // ✅ LOG AKTIVITAS
                logAktivitas($koneksi, $_SESSION['id'], "Mengupdate user: $username");

                header("Location: user.php?msg=edit");
                exit;
            }
        }
    }else{
        $error = "Field wajib diisi!";
    }
}

include '../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">✏ Edit User</h4>
</div>

<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-sm border-0">
<div class="card-body">

<?php if(isset($error)): ?>
<div class="alert alert-danger">
    <?= $error ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label fw-semibold">Nama Lengkap</label>
<input type="text" 
       name="nama" 
       class="form-control"
       value="<?= htmlspecialchars($row['nama']) ?>" 
       required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Username</label>
<input type="text" 
       name="username" 
       class="form-control"
       value="<?= htmlspecialchars($row['username']) ?>" 
       required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Password Baru</label>
<input type="password" 
       name="password" 
       class="form-control">
<small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Role</label>
<select name="role" class="form-select" required>

<option value="admin" <?= ($row['role']=="admin")?'selected':'' ?>>Admin</option>
<option value="petugas" <?= ($row['role']=="petugas")?'selected':'' ?>>Petugas</option>
<option value="user" <?= ($row['role']=="user")?'selected':'' ?>>User</option>

</select>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Status</label>
<select name="status" class="form-select" required>

<option value="aktif" <?= ($row['status']=="aktif")?'selected':'' ?>>Aktif</option>
<option value="nonaktif" <?= ($row['status']=="nonaktif")?'selected':'' ?>>Nonaktif</option>

</select>
</div>

<div class="d-flex justify-content-between mt-4">
<a href="user.php" class="btn btn-secondary">
← Kembali
</a>

<button type="submit" name="update" class="btn btn-warning">
Update User
</button>
</div>

</form>

</div>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>
