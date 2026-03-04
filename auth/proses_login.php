<?php
session_start();
include '../koneksi.php';

if(!isset($_POST['username']) || !isset($_POST['password'])){
    header("Location: login.php");
    exit;
}

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = $_POST['password'];

$query = mysqli_query($koneksi,"
    SELECT * FROM user 
    WHERE username='$username'
    AND status='aktif'
");

$data = mysqli_fetch_assoc($query);

if($data && password_verify($password, $data['password'])){

    $_SESSION['id']   = $data['id'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    if($data['role'] == "admin"){
        header("Location: ../admin/index.php");
    }elseif($data['role'] == "petugas"){
        header("Location: ../petugas/dashboard.php");
    }elseif($data['role'] == "user"){
        header("Location: ../user/index.php");
    }
    exit;

}else{
    header("Location: login.php?error=1");
    exit;
}