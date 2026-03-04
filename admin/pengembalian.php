<?php
session_start();
include '../koneksi.php';

// Proteksi admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

$hari_ini = date('Y-m-d');

include '../layout/header.php';


// Ambil data yang sedang dipinjam
$q = mysqli_query($koneksi,"
SELECT p.*, u.nama, b.nama_barang 
FROM peminjaman p
JOIN user u ON p.user_id = u.id
JOIN barang b ON p.barang_id = b.id
WHERE p.status='dipinjam'
ORDER BY p.id DESC
");

$total = mysqli_num_rows($q);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">🔁 Pengembalian Barang</h4>
</div>

<div class="card shadow-sm border-0">
<div class="card-body">

<span class="badge bg-primary mb-3">
Total Dipinjam: <?= $total ?>
</span>

<div class="table-responsive">
<table class="table table-hover align-middle text-center">
<thead class="table-light">
<tr>
<th>User</th>
<th>Barang</th>
<th>Deadline</th>
<th>Status</th>
<th>Keterlambatan</th>
<th width="150">Aksi</th>
</tr>
</thead>

<tbody>

<?php if($total > 0): ?>
<?php while($d = mysqli_fetch_assoc($q)): ?>

<?php
$tgl_kembali = $d['tanggal_kembali'];

$telat_hari = 0;
$row_class = "";

if($hari_ini > $tgl_kembali){
    $datetime1 = new DateTime($tgl_kembali);
    $datetime2 = new DateTime($hari_ini);
    $interval = $datetime1->diff($datetime2);
    $telat_hari = $interval->days;
    $row_class = "table-danger";
}
?>

<tr class="<?= $row_class ?>">

<td><?= htmlspecialchars($d['nama']) ?></td>

<td><?= htmlspecialchars($d['nama_barang']) ?></td>

<td>
<?= date('d-m-Y', strtotime($tgl_kembali)) ?>
</td>

<td>
<?php if($telat_hari > 0): ?>
<span class="badge bg-danger">Terlambat</span>
<?php else: ?>
<span class="badge bg-success">Dipinjam</span>
<?php endif; ?>
</td>

<td>
<?php if($telat_hari > 0): ?>
<span class="badge bg-danger"><?= $telat_hari ?> hari</span>
<?php else: ?>
<span class="text-muted">-</span>
<?php endif; ?>
</td>

<td>
<a href="proses_kembali.php?id=<?= $d['id'] ?>"
   class="btn btn-primary btn-sm"
   onclick="return confirm('Proses pengembalian barang ini?')">
   ✔ Proses
</a>
</td>

</tr>

<?php endwhile; ?>
<?php else: ?>

<tr>
<td colspan="6" class="text-muted py-4">
Tidak ada barang yang sedang dipinjam
</td>
</tr>

<?php endif; ?>

</tbody>
</table>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>
