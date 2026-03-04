<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';

/* ================= FILTER ================= */
$search = $_GET['search'] ?? '';
$role = $_GET['role'] ?? '';

$where = "WHERE 1=1";

if($search != ''){
    $search = mysqli_real_escape_string($koneksi,$search);
    $where .= " AND (
        user.nama LIKE '%$search%' OR
        user.username LIKE '%$search%' OR
        log_aktivitas.aktivitas LIKE '%$search%' OR
        log_aktivitas.aksi LIKE '%$search%'
    )";
}

if($role != ''){
    $where .= " AND user.role='$role'";
}

/* ================= PAGINATION ================= */
$limit = 7;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;

$start = ($page - 1) * $limit;

/* ================= TOTAL ================= */
$totalQuery = mysqli_query($koneksi,"
    SELECT COUNT(*) as total
    FROM log_aktivitas
    LEFT JOIN user ON user.id = log_aktivitas.user_id
    $where
");

$totalData = mysqli_fetch_assoc($totalQuery)['total'] ?? 0;
$totalPage = $totalData > 0 ? ceil($totalData / $limit) : 1;

/* ================= DATA ================= */
$query = mysqli_query($koneksi,"
    SELECT 
        log_aktivitas.*,
        user.nama,
        user.username,
        user.role
    FROM log_aktivitas
    LEFT JOIN user ON user.id = log_aktivitas.user_id
    $where
    ORDER BY log_aktivitas.waktu DESC
    LIMIT $start, $limit
");
?>

<div class="container-fluid py-4 px-4">
<div class="card border-0 shadow-lg rounded-4 p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Log Aktivitas Sistem</h4>
    <span class="badge bg-dark px-3 py-2">
        <?= $totalData ?> Aktivitas
    </span>
</div>

<form method="GET" class="row g-3 mb-4">

<div class="col-md-4">
<input type="text" name="search" class="form-control rounded-3"
placeholder="Cari nama / username / aktivitas..."
value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-3">
<select name="role" class="form-select rounded-3">
<option value="">Semua Role</option>
<option value="admin" <?= $role=='admin'?'selected':'' ?>>Admin</option>
<option value="petugas" <?= $role=='petugas'?'selected':'' ?>>Petugas</option>
<option value="user" <?= $role=='user'?'selected':'' ?>>User</option>
</select>
</div>

<div class="col-md-2">
<button class="btn btn-dark w-100 rounded-3">Filter</button>
</div>

</form>

<div class="activity-wrapper">

<?php if(mysqli_num_rows($query) > 0): ?>
<?php while($row = mysqli_fetch_assoc($query)):

$nama = $row['nama'] ?? '-';
$username = $row['username'] ?? '-';
$roleData = $row['role'] ?? '-';
$aksi = $row['aksi'] ?? '-';
$detail = $row['aktivitas'] ?? '-';

$roleLabel = ucfirst($roleData);

$roleColor = match($roleData){
    'admin' => 'role-admin',
    'petugas' => 'role-petugas',
    'user' => 'role-user',
    default => 'role-default'
};
?>

<div class="activity-item">

<div class="activity-left">
    <div class="avatar">
        <?= strtoupper(substr($nama,0,1)) ?>
    </div>
</div>

<div class="activity-body">

    <div class="d-flex justify-content-between">
        <div>
            <span class="fw-bold"><?= htmlspecialchars($nama) ?></span>
            <span class="text-muted small">@<?= htmlspecialchars($username) ?></span>
        </div>
        <span class="activity-time">
            <?= date('d M Y • H:i', strtotime($row['waktu'])) ?>
        </span>
    </div>

    <div class="mt-2">
        <span class="badge <?= $roleColor ?>">
            <?= $roleLabel ?>
        </span>

        <span class="badge bg-dark">
            <?= htmlspecialchars($aksi) ?>
        </span>
    </div>

    <div class="activity-detail mt-2">
        <?= htmlspecialchars($detail) ?>
    </div>

</div>
</div>

<?php endwhile; ?>
<?php else: ?>
<div class="text-center py-5 text-muted">
Belum ada aktivitas tercatat
</div>
<?php endif; ?>

</div>

<?php if($totalPage > 1): ?>
<nav class="mt-4">
<ul class="pagination justify-content-center">

<li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
<a class="page-link rounded-pill"
href="?page=<?= $page-1 ?>&search=<?= $search ?>&role=<?= $role ?>">
Prev
</a>
</li>

<?php for($i=1;$i<=$totalPage;$i++): ?>
<li class="page-item <?= ($i==$page)?'active':'' ?>">
<a class="page-link rounded-pill"
href="?page=<?= $i ?>&search=<?= $search ?>&role=<?= $role ?>">
<?= $i ?>
</a>
</li>
<?php endfor; ?>

<li class="page-item <?= ($page >= $totalPage) ? 'disabled' : '' ?>">
<a class="page-link rounded-pill"
href="?page=<?= $page+1 ?>&search=<?= $search ?>&role=<?= $role ?>">
Next
</a>
</li>

</ul>
</nav>
<?php endif; ?>

</div>
</div>

<style>
.activity-wrapper{
display:flex;
flex-direction:column;
gap:18px;
}

.activity-item{
display:flex;
gap:20px;
padding:22px;
border-radius:20px;
background:#ffffff;
box-shadow:0 10px 30px rgba(0,0,0,0.05);
transition:0.2s ease;
}

.activity-item:hover{
transform:translateY(-4px);
box-shadow:0 20px 40px rgba(0,0,0,0.08);
}

.avatar{
width:52px;
height:52px;
border-radius:50%;
background:#111;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-weight:600;
font-size:18px;
}

.activity-time{
font-size:13px;
color:#888;
}

.activity-detail{
font-size:14px;
color:#444;
}

.role-admin{
background:#ffe5e5;
color:#c1121f;
}

.role-petugas{
background:#e0f2ff;
color:#0077b6;
}

.role-user{
background:#f1f1f1;
color:#333;
}

.role-default{
background:#ddd;
color:#333;
}
</style>

<?php include '../layout/footer.php'; ?>