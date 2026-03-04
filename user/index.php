<?php
session_start();
require_once '../koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== "user") {
    header("Location: ../auth/login.php");
    exit;
}

$id_user   = intval($_SESSION['id']);
$nama_user = htmlspecialchars($_SESSION['nama'] ?? "User");

/* ================= HITUNG DATA ================= */

$stmt1 = $koneksi->prepare("SELECT COUNT(*) as total FROM peminjaman WHERE user_id=?");
$stmt1->bind_param("i", $id_user);
$stmt1->execute();
$total_pinjam = $stmt1->get_result()->fetch_assoc()['total'];

$stmt2 = $koneksi->prepare("SELECT COUNT(*) as total FROM peminjaman WHERE user_id=? AND status='dipinjam'");
$stmt2->bind_param("i", $id_user);
$stmt2->execute();
$total_dipinjam = $stmt2->get_result()->fetch_assoc()['total'];

$stmt3 = $koneksi->prepare("SELECT COUNT(*) as total FROM peminjaman WHERE user_id=? AND status='dikembalikan'");
$stmt3->bind_param("i", $id_user);
$stmt3->execute();
$total_selesai = $stmt3->get_result()->fetch_assoc()['total'];

include '../layout/header.php';
?>

<div class="container py-4">

<!-- ================= HEADER ================= -->
<div class="mb-4">
    <h3 class="fw-bold">👤 Dashboard Peminjam</h3>
    <p class="text-muted mb-0">
        Selamat datang kembali, <strong><?= $nama_user ?></strong>.
        Kelola dan pantau aktivitas peminjaman Anda di sini.
    </p>
</div>

<!-- ================= STATISTIK ================= -->
<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm border-0 stat-card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-primary-subtle text-primary mb-3">
                    📦
                </div>
                <h6 class="text-muted">Total Peminjaman</h6>
                <h2 class="fw-bold text-primary"><?= $total_pinjam ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 stat-card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-warning-subtle text-warning mb-3">
                    ⏳
                </div>
                <h6 class="text-muted">Sedang Dipinjam</h6>
                <h2 class="fw-bold text-warning"><?= $total_dipinjam ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 stat-card h-100">
            <div class="card-body text-center">
                <div class="stat-icon bg-success-subtle text-success mb-3">
                    ✅
                </div>
                <h6 class="text-muted">Selesai</h6>
                <h2 class="fw-bold text-success"><?= $total_selesai ?></h2>
            </div>
        </div>
    </div>

</div>

<!-- ================= MENU CEPAT ================= -->
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="mb-4">Menu Cepat</h5>

        <div class="row g-3">

            <div class="col-md-3 col-sm-6">
                <a href="pinjam.php" class="btn btn-primary w-100 py-3">
                    📦<br>Pinjam Barang
                </a>
            </div>

            <div class="col-md-3 col-sm-6">
                <a href="riwayat.php" class="btn btn-info w-100 py-3 text-white">
                    📜<br>Riwayat
                </a>
            </div>

            <div class="col-md-3 col-sm-6">
                <a href="kembalikan.php" class="btn btn-success w-100 py-3">
                    🔄<br>Kembalikan
                </a>
            </div>

            <div class="col-md-3 col-sm-6">
                <a href="../auth/logout.php" class="btn btn-danger w-100 py-3">
                    🚪<br>Logout
                </a>
            </div>

        </div>

    </div>
</div>

</div>

<!-- ================= STYLE TAMBAHAN ================= -->
<style>
.stat-card {
    transition: 0.2s ease-in-out;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.08);
}

.stat-icon {
    width: 60px;
    height: 60px;
    margin: auto;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
</style>

<?php include '../layout/footer.php'; ?>