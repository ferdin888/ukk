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

include '../layout/header.php';

// ============================
// NOTIFIKASI
// ============================
if(isset($_GET['msg'])){
    if($_GET['msg']=="approve"){
        echo "<div class='alert alert-success'>Peminjaman berhasil disetujui.</div>";
    }elseif($_GET['msg']=="tolak"){
        echo "<div class='alert alert-danger'>Peminjaman ditolak.</div>";
    }elseif($_GET['msg']=="stok_habis"){
        echo "<div class='alert alert-danger'>
                ❌ Approval gagal! Stok barang sudah habis.
              </div>";
    }
}


// ============================
// DATA PEMINJAMAN
// ============================
$q = mysqli_query($koneksi,"
SELECT p.*, u.nama, b.nama_barang 
FROM peminjaman p
JOIN user u ON p.user_id = u.id
JOIN barang b ON p.barang_id = b.id
ORDER BY p.id DESC
");

$total = mysqli_num_rows($q);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">📦 Data Peminjaman</h4>
</div>

<div class="card shadow-sm border-0">
<div class="card-body">

<span class="badge bg-primary mb-3">
Total Data: <?= $total ?>
</span>

<div class="table-responsive">
<table class="table table-hover align-middle text-center">
<thead class="table-light">
<tr>
<th>User</th>
<th>Barang</th>
<th>Tanggal Pinjam</th>
<th>Deadline</th>
<th>Status</th>
<th width="200">Aksi</th>
</tr>
</thead>
<tbody>

<?php while($d = mysqli_fetch_assoc($q)): ?>

<tr>
<td><?= htmlspecialchars($d['nama']) ?></td>
<td><?= htmlspecialchars($d['nama_barang']) ?></td>
<td><?= date('d-m-Y', strtotime($d['tanggal_pinjam'])) ?></td>
<td><?= date('d-m-Y', strtotime($d['tanggal_kembali'])) ?></td>

<td>
<?php
$status = $d['status'];
if($status == 'pending'){
    echo '<span class="badge bg-warning text-dark">Pending</span>';
}elseif($status == 'dipinjam'){
    echo '<span class="badge bg-primary">Dipinjam</span>';
}elseif($status == 'dikembalikan'){
    echo '<span class="badge bg-success">Dikembalikan</span>';
}elseif($status == 'ditolak'){
    echo '<span class="badge bg-danger" 
          title="'.htmlspecialchars($d['alasan_ditolak']).'">
          Ditolak
          </span>';
}

?>
</td>

<td>
<?php if($d['status'] == 'pending'): ?>
    <a href="approve_peminjaman.php?id=<?= $d['id'] ?>" 
       class="btn btn-success btn-sm me-1"
       onclick="return confirm('Setujui peminjaman ini?')">
       ✔ Approve
    </a>

   <a href="tolak_peminjaman.php?id=<?= $d['id'] ?>" 
   class="btn btn-danger btn-sm">
   ❌ Tolak
</a>

<?php else: ?>
    <span class="text-muted">-</span>
<?php endif; ?>
</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>
