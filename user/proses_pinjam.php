<?php
session_start();
require_once '../koneksi.php';

$user_id = $_SESSION['id'];

$user = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM user WHERE id='$user_id'"));
$nama_user = $user['nama'];
$role = $user['role'];

$barang_id = intval($_POST['barang_id']);
$tanggal_pinjam = $_POST['tanggal_pinjam'];
$tanggal_kembali = $_POST['tanggal_kembali'];

mysqli_query($koneksi,"
INSERT INTO peminjaman
(user_id, barang_id, tanggal_pinjam, tanggal_kembali, status)
VALUES
('$user_id','$barang_id','$tanggal_pinjam','$tanggal_kembali','pending')
");

$barang = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT nama_barang FROM barang WHERE id='$barang_id'"));

mysqli_query($koneksi,"
INSERT INTO log_aktivitas
(user_id,nama_user,role,aksi,aktivitas)
VALUES
('$user_id','$nama_user','$role',
'AJUKAN PINJAM',
'Mengajukan peminjaman barang: ".$barang['nama_barang']."')
");

header("Location: riwayat.php?success=1");
exit;