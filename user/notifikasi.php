<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != "user"){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['id'];

$data = mysqli_query($koneksi,"
    SELECT * FROM notifikasi
    WHERE user_id='$user_id'
    ORDER BY id DESC
");

include '../layout/header.php';
?>

<h4 class="fw-bold mb-4">🔔 Notifikasi</h4>

<div class="card shadow-sm">
<div class="card-body">

<?php if(mysqli_num_rows($data) > 0): ?>
<?php while($n = mysqli_fetch_assoc($data)): ?>

<div class="mb-3 p-3 border rounded 
<?= ($n['status']=='belum') ? 'bg-light' : '' ?>">

<p class="mb-1">
<?= htmlspecialchars($n['pesan']) ?>
</p>

<small class="text-muted">
<?= date('d M Y H:i', strtotime($n['created_at'])) ?>
</small>

</div>

<?php endwhile; ?>
<?php else: ?>

<p class="text-muted">Belum ada notifikasi</p>

<?php endif; ?>

</div>
</div>

<?php include '../layout/footer.php'; ?>
