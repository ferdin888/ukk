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
// AMBIL SEMUA DATA (sementara tanpa filter status)
// ============================
$data = mysqli_query($koneksi,"
    SELECT * FROM kategori 
    ORDER BY id DESC
");

$total = mysqli_num_rows($data);

include '../layout/header.php';
?>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Data Kategori</h4>
    <a href="tambah_kategori.php" class="btn btn-primary">
        + Tambah Kategori
    </a>
</div>

<div class="card shadow-sm">
<div class="card-body">

<p><strong>Total Kategori:</strong> <?= $total ?></p>

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead class="table-dark text-center">
<tr>
<th width="60">No</th>
<th>Nama Kategori</th>
<th>Status</th>
<th width="200">Aksi</th>
</tr>
</thead>
<tbody>

<?php if($total > 0): ?>
<?php $no=1; while($d=mysqli_fetch_assoc($data)): ?>
<tr>
<td class="text-center"><?= $no++ ?></td>

<td><?= htmlspecialchars($d['nama_kategori']) ?></td>

<td class="text-center">
    <?= $d['status'] ?>
</td>

<td class="text-center">
    <a href="edit_kategori.php?id=<?= $d['id'] ?>" 
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="hapus_kategori.php?id=<?= $d['id'] ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin hapus kategori ini?')">
       Hapus
    </a>
</td>
</tr>
<?php endwhile; ?>

<?php else: ?>
<tr>
<td colspan="4" class="text-center text-muted">
Belum ada data kategori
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