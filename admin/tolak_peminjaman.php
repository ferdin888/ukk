<?php
session_start();
include '../koneksi.php';
include '../function/log.php';

// ============================
// PROTEKSI ADMIN
// ============================
if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: peminjaman.php");
    exit;
}

$id = (int) $_GET['id'];

// ============================
// AMBIL DATA PEMINJAMAN (HANYA PENDING)
// ============================
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT p.*, u.nama, b.nama_barang
    FROM peminjaman p
    JOIN user u ON p.user_id = u.id
    JOIN barang b ON p.barang_id = b.id
    WHERE p.id='$id' AND p.status='pending'
"));

if(!$data){
    header("Location: peminjaman.php");
    exit;
}

// =============================
// PROSES TOLAK
// =============================
if($_SERVER['REQUEST_METHOD'] == "POST"){

    $alasan = trim($_POST['alasan']);

    if($alasan == ""){
        $error = "Alasan penolakan wajib diisi!";
    } else {

        $alasan = mysqli_real_escape_string($koneksi, $alasan);

        // Update status & alasan
        mysqli_query($koneksi,"
            UPDATE peminjaman 
            SET status='ditolak',
                alasan_ditolak='$alasan'
            WHERE id='$id'
        ");

        // Kirim notifikasi ke user
        $user_id = $data['user_id'];
        $nama_barang = $data['nama_barang'];

        $pesan = "Peminjaman barang '$nama_barang' DITOLAK. Alasan: $alasan";

        mysqli_query($koneksi,"
            INSERT INTO notifikasi (user_id, pesan)
            VALUES ('$user_id','$pesan')
        ");

        // Log aktivitas admin
        logAktivitas($koneksi, $_SESSION['id'], 
            "Menolak peminjaman ID $id ($nama_barang)"
        );

        header("Location: peminjaman.php?msg=tolak");
        exit;
    }
}

include '../layout/header.php';
?>

<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-sm border-0">
<div class="card-body">

<h5 class="fw-bold mb-3">❌ Tolak Peminjaman</h5>

<p>
<b>User:</b> <?= htmlspecialchars($data['nama']) ?><br>
<b>Barang:</b> <?= htmlspecialchars($data['nama_barang']) ?>
</p>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Alasan Penolakan</label>
<textarea name="alasan" class="form-control" rows="4" required></textarea>
</div>

<div class="d-flex justify-content-between">
<a href="peminjaman.php" class="btn btn-secondary">← Kembali</a>
<button type="submit" class="btn btn-danger">
Tolak Peminjaman
</button>
</div>

</form>

</div>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>
