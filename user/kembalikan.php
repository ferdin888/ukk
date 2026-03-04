<?php
session_start();
require_once '../koneksi.php';

// =====================
// PROTEKSI USER
// =====================
if (!isset($_SESSION['id']) || $_SESSION['role'] !== "user") {
    header("Location: ../auth/login.php");
    exit;
}

include '../layout/header.php';

$idUser = intval($_SESSION['id']);
?>

<div class="container-fluid">

<h3 class="mb-4">🔄 Kembalikan Barang</h3>

<div class="card shadow border-0">
<div class="card-body table-responsive">

<table class="table table-bordered table-hover align-middle text-center">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Barang</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$stmt = $koneksi->prepare("
SELECT p.id, p.tanggal_pinjam, p.tanggal_kembali, b.nama_barang
FROM peminjaman p
JOIN barang b ON p.barang_id = b.id
WHERE p.user_id=? AND p.status='dipinjam'
ORDER BY p.id DESC
");

$stmt->bind_param("i", $idUser);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0):
while ($d = $result->fetch_assoc()):
?>

<tr>
<td><?= $no++ ?></td>

<td><?= htmlspecialchars($d['nama_barang']) ?></td>

<td><?= htmlspecialchars($d['tanggal_pinjam']) ?></td>

<td><?= htmlspecialchars($d['tanggal_kembali']) ?></td>

<td>
<form method="POST" action="kembalikan_proses.php" 
      onsubmit="return confirm('Yakin ingin mengembalikan barang ini?')">
<input type="hidden" name="id" value="<?= $d['id'] ?>">
<button type="submit" class="btn btn-danger btn-sm">
Kembalikan
</button>
</form>
</td>

</tr>

<?php
endwhile;
else:
?>

<tr>
<td colspan="5" class="text-muted py-4">
Tidak ada barang yang sedang dipinjam.
</td>
</tr>

<?php endif; ?>

</tbody>
</table>

</div>
</div>

</div>

<?php include '../layout/footer.php'; ?>