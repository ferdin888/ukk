<?php include 'layout/header.php'; ?>
<?php include 'layout/sidebar.php'; ?>

<h3 class="mb-4">Dashboard</h3>

<?php
$pending = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as total FROM peminjaman WHERE status='pending'"))['total'];
$dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'"))['total'];
$kembali = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as total FROM peminjaman WHERE status='dikembalikan'"))['total'];
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-modern p-4 text-center">
            <i class="fa-solid fa-clock fa-2x text-warning"></i>
            <h5 class="mt-2">Pending</h5>
            <h2><?= $pending ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-modern p-4 text-center">
            <i class="fa-solid fa-box fa-2x text-primary"></i>
            <h5 class="mt-2">Dipinjam</h5>
            <h2><?= $dipinjam ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-modern p-4 text-center">
            <i class="fa-solid fa-check fa-2x text-success"></i>
            <h5 class="mt-2">Dikembalikan</h5>
            <h2><?= $kembali ?></h2>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>