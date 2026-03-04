<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== "user") {
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';

$kategori_id = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT barang.*, kategori.nama_kategori 
        FROM barang
        LEFT JOIN kategori ON barang.kategori_id = kategori.id
        WHERE barang.status='aktif'";

$params = [];
$types = "";

if ($kategori_id > 0) {
    $sql .= " AND barang.kategori_id=?";
    $params[] = $kategori_id;
    $types .= "i";
}

if (!empty($search)) {
    $sql .= " AND barang.nama_barang LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

$sql .= " ORDER BY barang.id DESC";

$stmt = $koneksi->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$data = $stmt->get_result();
$total_data = $data->num_rows;

$list_kategori = mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<div class="container py-4">

<!-- HEADER -->
<div class="mb-4">
<h4 class="fw-bold">Marketplace Barang</h4>
<p class="text-muted mb-0">Pilih barang yang ingin Anda pinjam</p>
</div>

<!-- FILTER -->
<div class="premium-filter mb-4">
<form method="GET">
<div class="row g-3 align-items-center">

<div class="col-md-5">
<input type="text" name="search"
class="form-control premium-input"
placeholder="Cari barang..."
value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-4">
<select name="kategori" class="form-select premium-input">
<option value="0">Semua Kategori</option>
<?php while($k = mysqli_fetch_assoc($list_kategori)): ?>
<option value="<?= $k['id'] ?>" <?= $kategori_id==$k['id']?'selected':'' ?>>
<?= htmlspecialchars($k['nama_kategori']) ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="col-md-3 text-md-end">
<button class="btn premium-btn px-4">Filter</button>
<a href="pinjam.php" class="btn btn-light rounded-pill px-4">Reset</a>
</div>

</div>
</form>
</div>

<!-- RESULT -->
<div class="mb-3">
<small class="text-muted">
Menampilkan <strong><?= $total_data ?></strong> barang
</small>
</div>

<!-- GRID -->
<div class="row g-4">

<?php if($total_data > 0): ?>
<?php while($b = $data->fetch_assoc()): ?>

<div class="col-xl-3 col-lg-4 col-md-6">
<div class="premium-card">

<?php
$gambarPath = "../assets/img/barang/";
$gambarFile = (!empty($b['gambar']) && file_exists($gambarPath.$b['gambar']))
    ? $gambarPath.$b['gambar']
    : "../assets/img/no-image.png";
?>

<div class="premium-image">
<img src="<?= $gambarFile ?>">
</div>

<div class="p-3">

<h6 class="fw-semibold mb-1 text-truncate">
<?= htmlspecialchars($b['nama_barang']) ?>
</h6>

<small class="text-muted d-block mb-2">
<?= htmlspecialchars($b['nama_kategori'] ?? '-') ?>
</small>

<!-- STOCK STYLE -->
<?php if($b['stok'] > 0): ?>
<div class="stock-available mb-3">
<span class="dot"></span>
<?= $b['stok'] ?> tersedia
</div>
<?php else: ?>
<div class="stock-empty mb-3">
<span class="dot red"></span>
Stok Habis
</div>
<?php endif; ?>

<?php if($b['stok'] > 0): ?>
<a href="form_pinjam.php?id=<?= $b['id'] ?>" 
class="btn premium-btn w-100">
Pinjam
</a>
<?php else: ?>
<button class="btn btn-secondary w-100 rounded-pill" disabled>
Tidak Tersedia
</button>
<?php endif; ?>

</div>
</div>
</div>

<?php endwhile; ?>
<?php else: ?>
<div class="col-12">
<div class="alert alert-info text-center">
Barang tidak ditemukan.
</div>
</div>
<?php endif; ?>

</div>
</div>

<style>
.premium-filter {
background: #fff;
padding: 20px;
border-radius: 18px;
box-shadow: 0 6px 24px rgba(0,0,0,0.05);
}

.premium-input {
border-radius: 30px;
padding: 10px 16px;
}

.premium-card {
background: #fff;
border-radius: 18px;
overflow: hidden;
box-shadow: 0 8px 28px rgba(0,0,0,0.05);
transition: 0.25s ease;
}

.premium-card:hover {
transform: translateY(-6px);
box-shadow: 0 16px 36px rgba(0,0,0,0.1);
}

.premium-image {
height: 180px;
display: flex;
align-items: center;
justify-content: center;
background: #f4f6f9;
}

.premium-image img {
max-width: 100%;
max-height: 100%;
object-fit: contain;
transition: 0.3s ease;
}

.premium-card:hover img {
transform: scale(1.06);
}

.premium-btn {
background: #2563eb;
color: #fff;
border-radius: 30px;
border: none;
padding: 8px 0;
transition: 0.2s ease;
}

.premium-btn:hover {
background: #1e4fd8;
}

.stock-available {
font-size: 14px;
font-weight: 500;
color: #16a34a;
display: flex;
align-items: center;
gap: 6px;
}

.stock-empty {
font-size: 14px;
font-weight: 500;
color: #dc2626;
display: flex;
align-items: center;
gap: 6px;
}

.dot {
width: 8px;
height: 8px;
background: #16a34a;
border-radius: 50%;
display: inline-block;
}

.dot.red {
background: #dc2626;
}
</style>

<?php include '../layout/footer.php'; ?>