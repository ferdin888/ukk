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
    header("Location: kategori.php");
    exit;
}

$id = intval($_GET['id']);

// ============================
// CEK KATEGORI AKTIF
// ============================
$cek = mysqli_query($koneksi,"
    SELECT * FROM kategori 
    WHERE id='$id' AND status='aktif'
");

$row = mysqli_fetch_assoc($cek);

if(!$row){
    header("Location: kategori.php");
    exit;
}

// ============================
// CEK APAKAH MASIH DIPAKAI BARANG
// ============================
$cekBarang = mysqli_query($koneksi,"
    SELECT id FROM barang 
    WHERE kategori_id='$id' 
    AND status='aktif'
");

if(mysqli_num_rows($cekBarang) > 0){
    header("Location: kategori.php?msg=terpakai");
    exit;
}

// ============================
// SOFT DELETE
// ============================
$hapus = mysqli_query($koneksi,"
    UPDATE kategori 
    SET status='hapus'
    WHERE id='$id'
");

if($hapus){

    logAktivitas(
        $koneksi,
        $_SESSION['id'],
        "Menghapus kategori: ".$row['nama_kategori']
    );

    header("Location: kategori.php?msg=hapus");
    exit;
}

header("Location: kategori.php");
exit;
