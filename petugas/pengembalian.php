<?php
session_start();
include '../koneksi.php';

/* ================= PROTEKSI PETUGAS ================= */
if (!isset($_SESSION['id']) || $_SESSION['role'] !== "petugas") {
    header("Location: ../auth/login.php");
    exit;
}

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<div class="ptg-card">
<h3>Data Pengembalian</h3>

<?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
    <div class="alert-success">Data berhasil diproses.</div>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Barang</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
</tr>

<?php
$no = 1;

$data = mysqli_query($koneksi,"
    SELECT p.*, u.nama, b.nama_barang
    FROM peminjaman p
    JOIN user u ON p.user_id = u.id
    JOIN barang b ON p.barang_id = b.id
    WHERE p.status='dikembalikan'
    ORDER BY p.tanggal_kembali DESC
");

if(mysqli_num_rows($data) > 0){
    while($row = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($row['nama']); ?></td>
    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
    <td><?= $row['tanggal_pinjam']; ?></td>
    <td><?= $row['tanggal_kembali']; ?></td>
    <td><b style="color:green;">Dikembalikan</b></td>
</tr>
<?php 
    }
} else {
?>
<tr>
    <td colspan="6" align="center">Belum ada data pengembalian.</td>
</tr>
<?php } ?>

</table>
</div>

<?php include 'layout/footer.php'; ?>