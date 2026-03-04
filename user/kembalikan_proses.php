<?php
session_start();
require_once '../koneksi.php';

// ======================
// PROTEKSI USER
// ======================
if (!isset($_SESSION['id']) || $_SESSION['role'] !== "user") {
    header("Location: ../auth/login.php");
    exit;
}

// ======================
// VALIDASI METHOD
// ======================
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: kembalikan.php");
    exit;
}

$user_id   = intval($_SESSION['id']);
$id_pinjam = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id_pinjam <= 0) {
    header("Location: riwayat.php");
    exit;
}

// ======================
// MULAI TRANSACTION
// ======================
$koneksi->begin_transaction();

try {

    // ======================
    // CEK DATA & LOCK
    // ======================
    $stmt = $koneksi->prepare("
        SELECT id, barang_id 
        FROM peminjaman
        WHERE id=? AND user_id=? AND status='dipinjam'
        FOR UPDATE
    ");
    $stmt->bind_param("ii", $id_pinjam, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Data tidak valid");
    }

    $data = $result->fetch_assoc();
    $barang_id = $data['barang_id'];

    // ======================
    // UPDATE STATUS
    // ======================
    $updatePinjam = $koneksi->prepare("
        UPDATE peminjaman 
        SET status='dikembalikan'
        WHERE id=?
    ");
    $updatePinjam->bind_param("i", $id_pinjam);
    $updatePinjam->execute();

    if ($updatePinjam->affected_rows === 0) {
        throw new Exception("Gagal update status");
    }

    // ======================
    // TAMBAH STOK
    // ======================
    $updateStok = $koneksi->prepare("
        UPDATE barang 
        SET stok = stok + 1
        WHERE id=?
    ");
    $updateStok->bind_param("i", $barang_id);
    $updateStok->execute();

    if ($updateStok->affected_rows === 0) {
        throw new Exception("Gagal update stok");
    }

    // ======================
    // COMMIT
    // ======================
    $koneksi->commit();

    header("Location: riwayat.php?msg=dikembalikan");
    exit;

} catch (Exception $e) {

    // ======================
    // ROLLBACK JIKA GAGAL
    // ======================
    $koneksi->rollback();

    header("Location: riwayat.php?msg=gagal");
    exit;
}