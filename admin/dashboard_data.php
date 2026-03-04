<?php
session_start();
include '../koneksi.php';

header('Content-Type: application/json');

/* ================= TOTAL BARANG ================= */
$qBarang = mysqli_query($koneksi,"
    SELECT COUNT(*) as total 
    FROM barang 
    WHERE stok > 0
");
$total_barang = mysqli_fetch_assoc($qBarang)['total'] ?? 0;

/* ================= TOTAL KATEGORI ================= */
$qKategori = mysqli_query($koneksi,"
    SELECT COUNT(*) as total 
    FROM kategori
");
$total_kategori = mysqli_fetch_assoc($qKategori)['total'] ?? 0;

/* ================= TOTAL STOK AKTIF ================= */
$qStok = mysqli_query($koneksi,"
    SELECT SUM(stok) as total 
    FROM barang 
    WHERE stok > 0
");
$total_stok = mysqli_fetch_assoc($qStok)['total'] ?? 0;

/* ================= STATUS PEMINJAMAN ================= */
$qPending = mysqli_query($koneksi,"
    SELECT COUNT(*) as total 
    FROM peminjaman 
    WHERE status='pending'
");
$pending = mysqli_fetch_assoc($qPending)['total'] ?? 0;

$qDipinjam = mysqli_query($koneksi,"
    SELECT COUNT(*) as total 
    FROM peminjaman 
    WHERE status='dipinjam'
");
$dipinjam = mysqli_fetch_assoc($qDipinjam)['total'] ?? 0;

$qDitolak = mysqli_query($koneksi,"
    SELECT COUNT(*) as total 
    FROM peminjaman 
    WHERE status='ditolak'
");
$ditolak = mysqli_fetch_assoc($qDitolak)['total'] ?? 0;

/* ================= OUTPUT JSON ================= */
echo json_encode([
    "total_barang" => $total_barang,
    "total_kategori" => $total_kategori,
    "total_stok" => $total_stok,
    "pending" => $pending,
    "dipinjam" => $dipinjam,
    "ditolak" => $ditolak
]);