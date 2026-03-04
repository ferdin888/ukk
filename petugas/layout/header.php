<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== "petugas") {
    header("Location: ../auth/login.php");
    exit;
}
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Petugas</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body { background:#f1f5f9; }
        .sidebar {
            width:260px;
            height:100vh;
            position:fixed;
            background:#0f172a;
            color:white;
        }
        .sidebar a {
            color:white;
            text-decoration:none;
            display:block;
            padding:12px;
        }
        .sidebar a:hover { background:#1e293b; }
        .content {
            margin-left:270px;
            padding:30px;
        }
        .card-modern {
            border:none;
            border-radius:15px;
            box-shadow:0 8px 25px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>