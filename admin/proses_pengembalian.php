<?php
include '../koneksi.php';

$id=$_GET['id'];

$data=mysqli_fetch_array(mysqli_query($koneksi,"SELECT * FROM peminjaman WHERE id_pinjam='$id'"));

$harus = strtotime($data['tgl_kembali']);
$hari_ini = strtotime(date('Y-m-d'));

$telat = max(0, floor(($hari_ini-$harus)/86400));
$denda = $telat * 5000;

mysqli_query($koneksi,"
UPDATE peminjaman SET
tgl_kembali_real=NOW(),
denda='$denda',
status='dikembalikan'
WHERE id_pinjam='$id'
");

header("Location:pengembalian.php");
