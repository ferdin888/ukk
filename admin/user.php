<?php
session_start();
include '../koneksi.php';

// ============================
// PROTEKSI ADMIN
// ============================
if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

// ============================
// AMBIL DATA USER AKTIF
// ============================
$data = mysqli_query($koneksi,"
    SELECT * FROM user
    WHERE status='aktif'
    ORDER BY id DESC
");

$total = mysqli_num_rows($data);

include '../layout/header.php';
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">👤 Data User</h4>
    <a href="tambah_user.php" class="btn btn-primary">
        ➕ Tambah User
    </a>
</div>

<?php if(isset($_GET['msg'])): ?>

    <?php if($_GET['msg']=="tambah"): ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ User berhasil ditambahkan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    <?php elseif($_GET['msg']=="edit"): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            ✏ User berhasil diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    <?php elseif($_GET['msg']=="hapus"): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            🗑 User berhasil dinonaktifkan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    <?php elseif($_GET['msg']=="gagal"): ?>
        <div class="alert alert-secondary alert-dismissible fade show">
            ⚠ Tidak bisa menonaktifkan akun sendiri.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

<?php endif; ?>


<div class="card shadow-sm border-0">
<div class="card-body">

<span class="badge bg-primary mb-3">
Total User Aktif: <?= $total ?>
</span>

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle text-center">
<thead class="table-dark">
<tr>
<th width="60">No</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Status</th>
<th width="220">Aksi</th>
</tr>
</thead>

<tbody>

<?php if($total > 0): ?>
<?php $no=1; while($u=mysqli_fetch_assoc($data)): ?>

<tr>
<td><?= $no++ ?></td>

<td class="text-start fw-semibold">
    <?= htmlspecialchars($u['nama']) ?>
</td>

<td>
    <?= htmlspecialchars($u['username']) ?>
</td>

<td>
<?php
if($u['role']=="admin"){
    echo '<span class="badge bg-danger">Admin</span>';
}elseif($u['role']=="petugas"){
    echo '<span class="badge bg-info">Petugas</span>';
}else{
    echo '<span class="badge bg-secondary">User</span>';
}
?>
</td>

<td>
<?php if($u['status']=="aktif"): ?>
    <span class="badge bg-success">Aktif</span>
<?php else: ?>
    <span class="badge bg-secondary">Nonaktif</span>
<?php endif; ?>
</td>

<td>
    <a href="edit_user.php?id=<?= $u['id'] ?>" 
       class="btn btn-warning btn-sm me-1">
       ✏ Edit
    </a>

    <a href="hapus_user.php?id=<?= $u['id'] ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Nonaktifkan user ini?')">
       🗑 Nonaktifkan
    </a>
</td>

</tr>

<?php endwhile; ?>
<?php else: ?>

<tr>
<td colspan="6" class="text-muted py-3">
Belum ada data user
</td>
</tr>

<?php endif; ?>

</tbody>
</table>
</div>

</div>
</div>

</div>

<?php include '../layout/footer.php'; ?>
