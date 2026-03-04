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

// ============================
// VALIDASI ID
// ============================
if(!isset($_GET['id'])){
    header("Location: barang.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data barang aktif
$cek = mysqli_query($koneksi,"
    SELECT * FROM barang 
    WHERE id='$id' AND status='aktif'
");
$row = mysqli_fetch_assoc($cek);

if(!$row){
    header("Location: barang.php");
    exit;
}

// ============================
// SOFT DELETE
// ============================
$hapus = mysqli_query($koneksi,"
    UPDATE barang 
    SET status='hapus'
    WHERE id='$id'
");

if($hapus){

    // ✅ LOG AKTIVITAS
    logAktivitas(
        $koneksi, 
        $_SESSION['id'], 
        "Menghapus barang: ".$row['nama_barang']
    );

    header("Location: barang.php?msg=hapus");
    exit;
}

header("Location: barang.php");
exit;
