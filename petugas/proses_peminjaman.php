<?php
session_start();
include '../koneksi.php';

/* ================= PROTEKSI PETUGAS ================= */
if (!isset($_SESSION['id']) || $_SESSION['role'] !== "petugas") {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id']) || !isset($_GET['aksi'])) {
    header("Location: peminjaman.php");
    exit;
}

$id = (int) $_GET['id'];
$aksi = $_GET['aksi'];
$petugas_id = $_SESSION['id'];

/* ================= VALIDASI AKSI ================= */
if (!in_array($aksi, ['approve', 'tolak'])) {
    header("Location: peminjaman.php");
    exit;
}

mysqli_begin_transaction($koneksi);

/* ================= CEK DATA PEMINJAMAN ================= */
$cek = mysqli_query($koneksi,"
    SELECT * FROM peminjaman 
    WHERE id='$id' AND status='pending'
");

$data = mysqli_fetch_assoc($cek);

if (!$data) {
    mysqli_rollback($koneksi);
    header("Location: peminjaman.php");
    exit;
}

/* ================= APPROVE ================= */
if ($aksi === "approve") {

    $barang_id = $data['barang_id'];

    // Kurangi stok hanya jika stok > 0
    $updateStok = mysqli_query($koneksi,"
        UPDATE barang 
        SET stok = stok - 1 
        WHERE id='$barang_id' AND stok > 0
    ");

    // Jika stok tidak berkurang (habis)
    if (mysqli_affected_rows($koneksi) == 0) {
        mysqli_rollback($koneksi);
        header("Location: peminjaman.php?msg=stok_habis");
        exit;
    }

    // Update status peminjaman
    mysqli_query($koneksi,"
        UPDATE peminjaman
        SET status='dipinjam',
            approved_by='$petugas_id',
            approved_at=NOW()
        WHERE id='$id'
    ");

    // Log aktivitas
    mysqli_query($koneksi,"
        INSERT INTO log_aktivitas(user_id, role, aktivitas)
        VALUES('$petugas_id','petugas','Menyetujui peminjaman ID $id')
    ");
}

/* ================= TOLAK ================= */
if ($aksi === "tolak") {

    mysqli_query($koneksi,"
        UPDATE peminjaman 
        SET status='ditolak' 
        WHERE id='$id'
    ");

    mysqli_query($koneksi,"
        INSERT INTO log_aktivitas(user_id, role, aktivitas)
        VALUES('$petugas_id','petugas','Menolak peminjaman ID $id')
    ");
}

mysqli_commit($koneksi);

header("Location: peminjaman.php?msg=success");
exit;