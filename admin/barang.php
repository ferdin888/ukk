<?php
session_start();
include '../koneksi.php';

// PROTEKSI ADMIN
if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';
?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">📦 Data Barang</h3>
    <a href="tambah_barang.php" class="btn btn-primary">
        ➕ Tambah Barang
    </a>
</div>

<?php if(isset($_GET['msg'])): ?>

    <?php if($_GET['msg']=="tambah"): ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ Barang berhasil ditambahkan.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif($_GET['msg']=="edit"): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            ✏ Barang berhasil diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif($_GET['msg']=="hapus"): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            🗑 Barang berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php
// AMBIL DATA BARANG + KATEGORI AKTIF
$data = mysqli_query($koneksi,"
    SELECT barang.*, kategori.nama_kategori 
    FROM barang
    LEFT JOIN kategori 
        ON barang.kategori_id = kategori.id
        AND kategori.status = 'aktif'
    WHERE barang.status='aktif'
    ORDER BY barang.id DESC
");

$total = mysqli_num_rows($data);
?>

<div class="card shadow-sm border-0">
<div class="card-body">

<div class="mb-3">
    <span class="badge bg-primary fs-6">
        Total Barang: <?= $total ?>
    </span>
</div>

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle">
<thead class="table-dark text-center">
<tr>
<th width="60">No</th>
<th>Barang</th>
<th>Kategori</th>
<th width="120">Stok</th>
<th width="220">Aksi</th>
</tr>
</thead>

<tbody>

<?php if($total > 0): ?>
<?php $no=1; while($d=mysqli_fetch_assoc($data)): ?>

<tr>

<td class="text-center"><?= $no++ ?></td>

<!-- Gambar + Nama -->
<td>
<div class="d-flex align-items-center gap-3">

<?php
$gambarPath = "../assets/img/barang/";
$gambarFile = $d['gambar'] && file_exists($gambarPath.$d['gambar'])
    ? $gambarPath.$d['gambar']
    : "../assets/img/no-image.png"; // default image
?>

<img src="<?= $gambarFile ?>" 
     width="60" 
     height="60" 
     style="object-fit:cover; border-radius:8px;">

<div>
<div class="fw-semibold">
<?= htmlspecialchars($d['nama_barang']) ?>
</div>
<small class="text-muted">
Kondisi: <?= htmlspecialchars($d['kondisi']) ?>
</small>
</div>

</div>
</td>

<!-- Kategori -->
<td class="text-center">
<?php if($d['nama_kategori']): ?>
<span class="badge bg-secondary">
<?= htmlspecialchars($d['nama_kategori']) ?>
</span>
<?php else: ?>
<span class="badge bg-light text-dark">
Tidak ada kategori
</span>
<?php endif; ?>
</td>

<!-- Stok -->
<td class="text-center">
<?php if($d['stok'] > 0): ?>
<span class="badge bg-info fs-6">
<?= $d['stok'] ?>
</span>
<?php else: ?>
<span class="badge bg-danger fs-6">
0 (Habis)
</span>
<?php endif; ?>
</td>

<!-- Aksi -->
<td class="text-center">
<a href="edit_barang.php?id=<?= $d['id'] ?>" 
   class="btn btn-warning btn-sm me-1">
   ✏ Edit
</a>

<a href="hapus_barang.php?id=<?= $d['id'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Hapus barang ini?')">
   🗑 Hapus
</a>
</td>

</tr>

<?php endwhile; ?>
<?php else: ?>

<tr>
<td colspan="5" class="text-muted text-center py-4">
Belum ada data barang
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
