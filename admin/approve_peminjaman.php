<?php
session_start();
include '../koneksi.php';
include '../function/log.php';

// ============================
// PROTEKSI ADMIN
// ============================
if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: peminjaman.php");
    exit;
}

$id = intval($_GET['id']);

// ============================
// CEK PEMINJAMAN (HARUS PENDING)
// ============================
$qPeminjaman = mysqli_query($koneksi, "
    SELECT * FROM peminjaman 
    WHERE id = $id AND status = 'pending'
");

if (!$qPeminjaman || mysqli_num_rows($qPeminjaman) == 0) {
    header("Location: peminjaman.php");
    exit;
}

$peminjaman = mysqli_fetch_assoc($qPeminjaman);

// ============================
// CEK DATA BARANG
// ============================
$barang_id = intval($peminjaman['barang_id']);

$qBarang = mysqli_query($koneksi, "
    SELECT * FROM barang 
    WHERE id = $barang_id
");

if (!$qBarang || mysqli_num_rows($qBarang) == 0) {
    header("Location: peminjaman.php");
    exit;
}

$barang = mysqli_fetch_assoc($qBarang);

// ============================
// CEK STOK
// ============================
if ($barang['stok'] <= 0) {
    header("Location: peminjaman.php?msg=stok_habis");
    exit;
}

// ============================
// PROSES APPROVE
// ============================

// Kurangi stok
mysqli_query($koneksi, "
    UPDATE barang 
    SET stok = stok - 1
    WHERE id = $barang_id
");

// Update status jadi dipinjam
mysqli_query($koneksi, "
    UPDATE peminjaman 
    SET status = 'dipinjam'
    WHERE id = $id
");

// ============================
// LOG AKTIVITAS
// ============================
logAktivitas($koneksi, $_SESSION['id'], 
    "Menyetujui peminjaman ID: $id"
);

// ============================
// REDIRECT
// ============================
header("Location: peminjaman.php?msg=approve");
exit;