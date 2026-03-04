<?php
function tambahLog($koneksi, $aksi, $detail){

    if(!isset($_SESSION['id'])) return;

    $user_id = $_SESSION['id'];
    $nama_user = $_SESSION['nama'] ?? 'Unknown';
    $role = $_SESSION['role'] ?? 'user';
    $ip = $_SERVER['REMOTE_ADDR'];

    $aksi = mysqli_real_escape_string($koneksi, $aksi);
    $detail = mysqli_real_escape_string($koneksi, $detail);

    mysqli_query($koneksi,"
        INSERT INTO log_aktivitas
        (user_id, nama_user, role, aksi, aktivitas, ip_address)
        VALUES
        ('$user_id','$nama_user','$role','$aksi','$detail','$ip')
    ");
}
?>