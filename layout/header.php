<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once "../koneksi.php";

$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? '';
$nama = htmlspecialchars($_SESSION['nama'] ?? 'User');

/* ================= NOTIFIKASI ADMIN ================= */
$total_notif = 0;

if($role === "admin"){
    $stmtNotif = $koneksi->prepare("
        SELECT COUNT(*) as total 
        FROM peminjaman 
        WHERE status='pending'
    ");
    $stmtNotif->execute();
    $total_notif = $stmtNotif->get_result()->fetch_assoc()['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Lumbung Barang</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f1f5f9;
    font-family:'Segoe UI', sans-serif;
}
.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    background:linear-gradient(180deg,#1e293b,#0f172a);
    padding-top:25px;
}
.sidebar .brand{
    color:white;
    font-size:20px;
    text-align:center;
    font-weight:600;
    margin-bottom:35px;
}
.sidebar a{
    color:#cbd5e1;
    display:flex;
    align-items:center;
    padding:12px 20px;
    margin:6px 14px;
    border-radius:10px;
    text-decoration:none;
    transition:.25s ease;
    font-size:14px;
}
.sidebar a i{
    width:22px;
}
.sidebar a:hover{
    background:rgba(255,255,255,0.08);
    color:white;
}
.sidebar .active{
    background:#2563eb;
    color:white !important;
    font-weight:500;
}
.content{
    margin-left:260px;
    padding:30px;
}
.topbar{
    background:white;
    padding:15px 25px;
    border-radius:14px;
    margin-bottom:25px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}
.role-badge{
    font-size:12px;
    padding:4px 8px;
    border-radius:20px;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="sidebar">

<div class="brand">
📦 Lumbung Barang
</div>

<?php if($role === "admin"): ?>

<a href="../admin/index.php" class="<?= ($current_page=='index.php')?'active':'' ?>">
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<a href="../admin/barang.php" class="<?= ($current_page=='barang.php')?'active':'' ?>">
<i class="bi bi-box-seam"></i> Data Barang
</a>

<a href="../admin/kategori.php" class="<?= ($current_page=='kategori.php')?'active':'' ?>">
<i class="bi bi-folder"></i> Data Kategori
</a>

<a href="../admin/peminjaman.php" class="<?= ($current_page=='peminjaman.php')?'active':'' ?>">
<i class="bi bi-journal-text"></i> Peminjaman
<?php if($total_notif > 0): ?>
<span class="badge bg-danger ms-auto"><?= $total_notif ?></span>
<?php endif; ?>
</a>

<a href="../admin/user.php" class="<?= ($current_page=='user.php')?'active':'' ?>">
<i class="bi bi-people"></i> Data User
</a>

<a href="../admin/tambah_user.php" class="<?= ($current_page=='tambah_user.php')?'active':'' ?>">
<i class="bi bi-person-plus"></i> Tambah User
</a>

<?php endif; ?>
<li class="nav-item">
    <a href="log_aktivitas.php" class="nav-link">
        <i class="bi bi-clock-history"></i>
        <span>Log Aktivitas</span>
    </a>
</li>


<?php if($role === "petugas"): ?>

<a href="../petugas/index.php" class="<?= ($current_page=='index.php')?'active':'' ?>">
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<a href="../petugas/barang.php" class="<?= ($current_page=='barang.php')?'active':'' ?>">
<i class="bi bi-box-seam"></i> Data Barang
</a>

<a href="../petugas/peminjaman.php" class="<?= ($current_page=='peminjaman.php')?'active':'' ?>">
<i class="bi bi-journal-check"></i> Kelola Peminjaman
</a>

<?php endif; ?>


<?php if($role === "user"): ?>

<a href="../user/index.php" class="<?= ($current_page=='index.php')?'active':'' ?>">
<i class="bi bi-house"></i> Beranda
</a>

<a href="../user/pinjam.php" class="<?= ($current_page=='pinjam.php')?'active':'' ?>">
<i class="bi bi-box-arrow-in-down"></i> Pinjam Barang
</a>

<a href="../user/riwayat.php" class="<?= ($current_page=='riwayat.php')?'active':'' ?>">
<i class="bi bi-clock-history"></i> Riwayat
</a>

<a href="../user/kembalikan.php" class="<?= ($current_page=='kembalikan.php')?'active':'' ?>">
<i class="bi bi-arrow-repeat"></i> Kembalikan
</a>

<?php endif; ?>

<hr class="border-light mx-3">

<a href="../auth/logout.php" class="text-danger">
<i class="bi bi-box-arrow-right"></i> Logout
</a>

</div>

<div class="content">

<div class="topbar d-flex justify-content-between align-items-center">

<div>
<strong><?= $nama ?></strong>

<?php if($role === "admin"): ?>
<span class="badge bg-danger role-badge">Admin</span>
<?php elseif($role === "petugas"): ?>
<span class="badge bg-info role-badge">Petugas</span>
<?php else: ?>
<span class="badge bg-primary role-badge">User</span>
<?php endif; ?>

</div>

<div class="text-muted">
<i class="bi bi-calendar3"></i>
<?= date('d M Y') ?>
</div>

</div>