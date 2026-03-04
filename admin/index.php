<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';

/* ================== STATISTIK ================== */
$stats = [
    'total_barang' => 0,
    'total_kategori' => 0,
    'total_stok' => 0,
    'pending' => 0,
    'dipinjam' => 0,
    'ditolak' => 0,
    'dikembalikan' => 0
];

$q1 = mysqli_query($koneksi,"SELECT COUNT(*) as total FROM barang");
$stats['total_barang'] = mysqli_fetch_assoc($q1)['total'];

$q2 = mysqli_query($koneksi,"SELECT COUNT(*) as total FROM kategori");
$stats['total_kategori'] = mysqli_fetch_assoc($q2)['total'];

$q3 = mysqli_query($koneksi,"SELECT SUM(stok) as total FROM barang");
$stats['total_stok'] = mysqli_fetch_assoc($q3)['total'] ?? 0;

$q4 = mysqli_query($koneksi,"SELECT status, COUNT(*) as total FROM peminjaman GROUP BY status");
while($row = mysqli_fetch_assoc($q4)){
    $stats[$row['status']] = $row['total'];
}

/* ================== CHART DATA ================== */
$labels = [];
$values = [];

$chartQuery = "
SELECT DATE(tanggal_pinjam) as tgl, COUNT(*) as total
FROM peminjaman
WHERE tanggal_pinjam >= CURDATE() - INTERVAL 7 DAY
GROUP BY DATE(tanggal_pinjam)
ORDER BY tgl ASC
";
$resChart = mysqli_query($koneksi,$chartQuery);
while($row = mysqli_fetch_assoc($resChart)){
    $labels[] = date('d M', strtotime($row['tgl']));
    $values[] = $row['total'];
}

$statusData = [
    $stats['pending'],
    $stats['dipinjam'],
    $stats['ditolak'],
    $stats['dikembalikan']
];

/* ================== LOG AKTIVITAS ================== */
$logQuery = "
SELECT p.status, b.nama_barang, u.nama, p.tanggal_pinjam
FROM peminjaman p
JOIN barang b ON p.barang_id=b.id
JOIN user u ON p.user_id=u.id
ORDER BY p.id DESC
LIMIT 5
";
$logResult = mysqli_query($koneksi,$logQuery);
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid py-4 px-4">

<h4 class="fw-bold mb-4">Dashboard Admin</h4>

<!-- STATISTIC -->
<div class="row g-4">

<?php
function card($title,$value,$icon,$class){
echo "
<div class='col-xl-3 col-md-6'>
<div class='premium-card $class'>
<div class='card-icon'>$icon</div>
<h6>$title</h6>
<h3 class='counter' data-target='$value'>0</h3>
</div>
</div>";
}
card("Total Barang",$stats['total_barang'],"📦","gradient-blue");
card("Total Kategori",$stats['total_kategori'],"🗂","gradient-green");
card("Total Stok",$stats['total_stok'],"📊","gradient-dark");
card("Pending",$stats['pending'],"⏳","gradient-orange");
card("Dipinjam",$stats['dipinjam'],"📤","gradient-primary");
card("Ditolak",$stats['ditolak'],"❌","gradient-red");
?>

</div>

<!-- CHART -->
<div class="row mt-5">

<div class="col-lg-8">
<div class="chart-card">
<h6 class="mb-3">Peminjaman 7 Hari Terakhir</h6>
<canvas id="lineChart"></canvas>
</div>
</div>

<div class="col-lg-4">
<div class="chart-card">
<h6 class="mb-3">Distribusi Status</h6>
<canvas id="pieChart"></canvas>
</div>
</div>

</div>

<!-- LOG AKTIVITAS -->
<div class="row mt-5">
<div class="col-12">
<div class="activity-card">
<h6 class="mb-4">Log Aktivitas Terbaru</h6>

<?php while($log = mysqli_fetch_assoc($logResult)): 
$status = $log['status'];
$badgeClass = match($status){
    'pending' => 'badge-warning',
    'dipinjam' => 'badge-primary',
    'ditolak' => 'badge-danger',
    'dikembalikan' => 'badge-success',
    default => 'badge-secondary'
};
?>

<div class="activity-item">
<div>
<strong><?= htmlspecialchars($log['nama']) ?></strong>
melakukan peminjaman
<strong><?= htmlspecialchars($log['nama_barang']) ?></strong>
</div>
<span class="status-badge <?= $badgeClass ?>">
<?= ucfirst($status) ?>
</span>
</div>

<?php endwhile; ?>

</div>
</div>
</div>

</div>

<style>
.premium-card{
position:relative;
padding:25px;
border-radius:20px;
color:#fff;
box-shadow:0 15px 35px rgba(0,0,0,0.08);
transition:.3s;
}
.premium-card:hover{
transform:translateY(-6px);
box-shadow:0 20px 45px rgba(0,0,0,0.15);
}
.card-icon{
position:absolute;
top:15px;
right:20px;
font-size:28px;
opacity:.4;
}
.gradient-blue{background:linear-gradient(135deg,#3b82f6,#2563eb);}
.gradient-green{background:linear-gradient(135deg,#22c55e,#16a34a);}
.gradient-dark{background:linear-gradient(135deg,#374151,#111827);}
.gradient-orange{background:linear-gradient(135deg,#f59e0b,#d97706);}
.gradient-primary{background:linear-gradient(135deg,#6366f1,#4f46e5);}
.gradient-red{background:linear-gradient(135deg,#ef4444,#dc2626);}

.chart-card, .activity-card{
background:#fff;
padding:25px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.activity-item{
display:flex;
justify-content:space-between;
align-items:center;
padding:12px 0;
border-bottom:1px solid #f1f1f1;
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
</style>

<script>
// Counter Animation
document.querySelectorAll('.counter').forEach(counter=>{
counter.innerText='0';
const update=()=>{
const target=+counter.getAttribute('data-target');
const c=+counter.innerText;
const inc=target/40;
if(c<target){
counter.innerText=Math.ceil(c+inc);
setTimeout(update,30);
}else{
counter.innerText=target;
}
};
update();
});

// Charts
new Chart(document.getElementById('lineChart'), {
type: 'line',
data: {
labels: <?= json_encode($labels) ?>,
datasets: [{
label: 'Total Peminjaman',
data: <?= json_encode($values) ?>,
borderColor: '#3b82f6',
backgroundColor: 'rgba(59,130,246,0.1)',
tension: 0.4,
fill: true
}]
}
});

new Chart(document.getElementById('pieChart'), {
type: 'doughnut',
data: {
labels: ['Pending','Dipinjam','Ditolak','Selesai'],
datasets: [{
data: <?= json_encode($statusData) ?>,
backgroundColor: ['#f59e0b','#3b82f6','#ef4444','#22c55e']
}]
}
});
</script>

<?php include '../layout/footer.php'; ?>