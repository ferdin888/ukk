<?php
include '../koneksi.php';

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = md5($_POST['password']);

// cek username
$cek = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$username'");
if(mysqli_num_rows($cek) > 0){
    echo "Username sudah digunakan";
    exit;
}

mysqli_query($koneksi,"INSERT INTO user VALUES(
NULL,
'$nama',
'$username',
'$password',
'user'
)");

header("Location: login.php");
