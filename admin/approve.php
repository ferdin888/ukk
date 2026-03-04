<?php
include '../koneksi.php';

$id=$_GET['id'];

mysqli_query($koneksi,"
UPDATE peminjaman 
SET status='dipinjam'
WHERE id_pinjam='$id'
");

header("Location:peminjaman.php");
