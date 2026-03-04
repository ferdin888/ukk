<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== "user") {
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';

$id = intval($_GET['id']);

$barang = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT * FROM barang WHERE id='$id' AND status='aktif'
"));

if(!$barang){
    echo "<div class='container py-5'><div class='alert alert-danger'>Barang tidak ditemukan.</div></div>";
    include '../layout/footer.php';
    exit;
}
?>

<div class="container py-5">

<div class="checkout-wrapper">

<div class="row g-4">

<div class="col-md-5">
<div class="product-preview">
<img src="../assets/img/barang/<?= $barang['gambar'] ?>">
</div>
</div>

<div class="col-md-7">

<h5 class="fw-bold mb-2"><?= htmlspecialchars($barang['nama_barang']) ?></h5>

<div class="stock-info mb-4">
<?= $barang['stok'] ?> tersedia
</div>

<form action="proses_pinjam.php" method="POST">

<input type="hidden" name="barang_id" value="<?= $barang['id'] ?>">

<div class="mb-3">
<label class="form-label">Tanggal Pinjam</label>
<input type="date" name="tanggal_pinjam" class="form-control premium-input" required>
</div>

<div class="mb-4">
<label class="form-label">Tanggal Kembali</label>
<input type="date" name="tanggal_kembali" class="form-control premium-input" required>
</div>

<button class="btn premium-submit w-100">
Ajukan Peminjaman
</button>

</form>

</div>
</div>

</div>
</div>

<style>
.checkout-wrapper{
background:#fff;
padding:40px;
border-radius:20px;
box-shadow:0 20px 60px rgba(0,0,0,0.06);
max-width:950px;
margin:auto;
}

.product-preview{
height:300px;
display:flex;
align-items:center;
justify-content:center;
background:#f4f6f9;
border-radius:16px;
}

.product-preview img{
max-height:100%;
max-width:100%;
object-fit:contain;
}

.stock-info{
color:#16a34a;
font-weight:600;
}

.premium-input{
border-radius:12px;
padding:12px;
border:1px solid #ddd;
}

.premium-submit{
background:#16a34a;
color:#fff;
border-radius:14px;
padding:14px;
font-weight:600;
border:none;
transition:0.2s;
}

.premium-submit:hover{
background:#15803d;
transform:translateY(-2px);
}
</style>

<?php include '../layout/footer.php'; ?>