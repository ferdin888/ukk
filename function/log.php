<?php
function logAktivitas($koneksi, $user_id, $aktivitas){

    $user_id = intval($user_id);
    $aktivitas = mysqli_real_escape_string($koneksi, $aktivitas);

    mysqli_query($koneksi,"
        INSERT INTO log_aktivitas (user_id, aktivitas, waktu)
        VALUES ('$user_id', '$aktivitas', NOW())
    ");
}
?>
