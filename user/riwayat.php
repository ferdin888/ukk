<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] != "user") {
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';

$idUser = intval($_SESSION['id']);
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

/* ================= STATISTIK ================= */
$stats = [
    'total' => 0,
    'pending' => 0,
    'dipinjam' => 0,
    'dikembalikan' => 0
];

$statQuery = $koneksi->prepare("SELECT status, COUNT(*) as total FROM peminjaman WHERE user_id=? GROUP BY status");
$statQuery->bind_param("i", $idUser);
$statQuery->execute();
$resStat = $statQuery->get_result();

while($s = $resStat->fetch_assoc()){
    $stats['total'] += $s['total'];
    if(isset($stats[$s['status']])){
        $stats[$s['status']] = $s['total'];
    }
}

/* ================= QUERY ================= */
$sql = "
SELECT p.*, b.nama_barang
FROM peminjaman p
JOIN barang b ON p.barang_id=b.id
WHERE p.user_id=?
";

if(!empty($filter_status)){
    $sql .= " AND p.status=?";
}

$sql .= " ORDER BY p.id DESC";

$stmt = $koneksi->prepare($sql);

if(!empty($filter_status)){
    $stmt->bind_param("is", $idUser, $filter_status);
} else {
    $stmt->bind_param("i", $idUser);
}

$stmt->execute();
$data = $stmt->get_result();
?>

<div class="container py-4">

<!-- HEADER -->
<div class="mb-4">
    <h4 class="fw-bold">Riwayat Peminjaman</h4>
    <p class="text-muted">Pantau seluruh aktivitas peminjaman Anda secara real-time.</p>
</div>

<!-- STAT CARD -->
<div class="row g-3 mb-4">

<div class="col-md-3">
<div class="stat-card">
<h6>Total</h6>
<h4><?= $stats['total'] ?></h4>
</div>
</div>

<div class="col-md-3">
<div class="stat-card warning">
<h6>Menunggu</h6>
<h4><?= $stats['pending'] ?></h4>
</div>
</div>

<div class="col-md-3">
<div class="stat-card primary">
<h6>Dipinjam</h6>
<h4><?= $stats['dipinjam'] ?></h4>
</div>
</div>

<div class="col-md-3">
<div class="stat-card success">
<h6>Selesai</h6>
<h4><?= $stats['dikembalikan'] ?></h4>
</div>
</div>

</div>

<!-- FILTER -->
<div class="filter-bar mb-4">
<form method="GET" class="d-flex gap-2 flex-wrap">
<select name="status" class="form-select premium-select" onchange="this.form.submit()">
<option value="">Semua Status</option>
<option value="pending" <?= $filter_status=='pending'?'selected':'' ?>>Menunggu</option>
<option value="dipinjam" <?= $filter_status=='dipinjam'?'selected':'' ?>>Dipinjam</option>
<option value="ditolak" <?= $filter_status=='ditolak'?'selected':'' ?>>Ditolak</option>
<option value="dikembalikan" <?= $filter_status=='dikembalikan'?'selected':'' ?>>Selesai</option>
</select>

<a href="riwayat.php" class="btn btn-light rounded-pill px-4">Reset</a>
</form>
</div>

<!-- LIST -->
<div class="row g-4">

<?php if($data->num_rows > 0): ?>
<?php while($d = $data->fetch_assoc()): ?>

<?php
$status = $d['status'];
$tgl_pinjam  = date('d M Y', strtotime($d['tanggal_pinjam']));
$tgl_kembali = date('d M Y', strtotime($d['tanggal_kembali']));

$badgeClass = match($status){
    'pending' => 'badge-warning',
    'dipinjam' => 'badge-primary',
    'dikembalikan' => 'badge-success',
    'ditolak' => 'badge-danger',
    default => 'badge-secondary'
};
?>

<div class="col-lg-6">
<div class="history-card">

<div class="d-flex justify-content-between align-items-center mb-2">
<h6 class="fw-semibold mb-0"><?= htmlspecialchars($d['nama_barang']) ?></h6>
<span class="status-badge <?= $badgeClass ?>">
<?= ucfirst($status) ?>
</span>
</div>

<div class="date-row">
<div>
<small>Pinjam</small>
<div><?= $tgl_pinjam ?></div>
</div>
<div>
<small>Kembali</small>
<div><?= $tgl_kembali ?></div>
</div>
</div>

<!-- TIMELINE -->
<div class="timeline mt-3">
<div class="step <?= in_array($status,['pending','dipinjam','dikembalikan'])?'active':'' ?>">Pengajuan</div>
<div class="step <?= in_array($status,['dipinjam','dikembalikan'])?'active':'' ?>">Dipinjam</div>
<div class="step <?= $status=='dikembalikan'?'active':'' ?>">Selesai</div>
</div>

<?php if($status=='dipinjam'): ?>
<div class="text-end mt-3">
<a href="kembalikan.php?id=<?= $d['id'] ?>"
class="btn btn-success btn-sm rounded-pill px-3"
onclick="return confirm('Yakin ingin mengembalikan barang ini?')">
Kembalikan
</a>
</div>
<?php endif; ?>

<?php if($status=='ditolak'): ?>
<div class="alert alert-danger mt-3 mb-0 py-2 small">
Alasan: <?= htmlspecialchars($d['alasan_ditolak'] ?? '-') ?>
</div>
<?php endif; ?>

</div>
</div>

<?php endwhile; ?>
<?php else: ?>

<div class="col-12">
<div class="empty-box">
Belum ada riwayat peminjaman.
</div>
</div>

<?php endif; ?>

</div>
</div>

<style>
.stat-card{
background:#fff;
padding:20px;
border-radius:16px;
box-shadow:0 6px 24px rgba(0,0,0,0.05);
}
.stat-card.warning{border-left:4px solid #facc15;}
.stat-card.primary{border-left:4px solid #3b82f6;}
.stat-card.success{border-left:4px solid #22c55e;}

.filter-bar{
background:#fff;
padding:15px;
border-radius:16px;
box-shadow:0 6px 20px rgba(0,0,0,0.04);
}

.premium-select{
border-radius:30px;
padding:8px 15px;
}

.history-card{
background:#fff;
padding:22px;
border-radius:18px;
box-shadow:0 10px 30px rgba(0,0,0,0.05);
transition:.25s ease;
}
.history-card:hover{
transform:translateY(-5px);
box-shadow:0 18px 40px rgba(0,0,0,0.08);
}

.date-row{
display:flex;
justify-content:space-between;
margin-top:10px;
}

.status-badge{
padding:6px 14px;
border-radius:20px;
font-size:12px;
font-weight:500;
}

.badge-warning{background:#fef3c7;color:#92400e;}
.badge-primary{background:#dbeafe;color:#1e40af;}
.badge-success{background:#dcfce7;color:#166534;}
.badge-danger{background:#fee2e2;color:#991b1b;}
.badge-secondary{background:#e5e7eb;color:#374151;}

.timeline{
display:flex;
justify-content:space-between;
font-size:12px;
margin-top:15px;
}
.timeline .step{
flex:1;
text-align:center;
padding:6px;
border-bottom:3px solid #e5e7eb;
}
.timeline .step.active{
border-color:#3b82f6;
font-weight:600;
}

.empty-box{
background:#fff;
padding:50px;
text-align:center;
border-radius:18px;
box-shadow:0 6px 20px rgba(0,0,0,0.04);
color:#6b7280;
}
</style>

<?php include '../layout/footer.php'; ?>