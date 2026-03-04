<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,"UPDATE peminjaman SET status='ditolak' WHERE id='$id'");

header("Location: peminjaman.php");
