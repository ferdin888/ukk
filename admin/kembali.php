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
    header("Location: pengembalian.php");
    exit;
}

$id = intval($_GET['id']);

// ============================
// AMBIL DATA PEMINJAMAN
// ============================
$data = mysqli_query($koneksi,"
    SELECT * FROM peminjaman 
    WHERE id='$id' AND status='dipinjam'
");

$row = mysqli_fetch_assoc($data);

if(!$row){
    header("Location: pengembalian.php");
    exit;
}

// ============================
// HITUNG DENDA
// ============================
$deadline = strtotime($row['tanggal_kembali']);
$today    = strtotime(date('Y-m-d'));

$telat = 0;
$denda = 0;
$denda_per_hari = 5000;

if($today > $deadline){
    $telat = floor(($today - $deadline) / 86400);
    $denda = $telat * $denda_per_hari;
}

// ============================
// CEK SUDAH DIKEMBALIKAN?
// ============================
$cek = mysqli_query($koneksi,"
    SELECT * FROM pengembalian 
    WHERE peminjaman_id='$id'
");

if(mysqli_num_rows($cek) == 0){

    // ============================
    // INSERT PENGEMBALIAN
    // ============================
    mysqli_query($koneksi,"
        INSERT INTO pengembalian 
        (peminjaman_id, tanggal_kembali_real, denda)
        VALUES('$id', CURDATE(), '$denda')
    ");

    // ============================
    // UPDATE STATUS PEMINJAMAN
    // ============================
    mysqli_query($koneksi,"
        UPDATE peminjaman 
        SET status='dikembalikan'
        WHERE id='$id'
    ");

    // ============================
    // TAMBAH STOK BARANG
    // ============================
    mysqli_query($koneksi,"
        UPDATE barang 
        SET stok = stok + 1
        WHERE id='".$row['barang_id']."'
    ");

    // ============================
    // LOG AKTIVITAS
    // ============================
    logAktivitas(
        $koneksi, 
        $_SESSION['id'], 
        "Memproses pengembalian barang ID ".$row['barang_id']." | Denda: Rp ".number_format($denda,0,',','.')
    );
}

// ============================
// REDIRECT
// ============================
header("Location: pengembalian.php?msg=success");
exit;
