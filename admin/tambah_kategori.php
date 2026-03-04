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

$error = "";

// ============================
// PROSES SIMPAN
// ============================
if(isset($_POST['simpan'])){

    $nama = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));

    if($nama == ""){
        $error = "Nama kategori tidak boleh kosong.";
    } else {

        // Cek duplikat
        $cek = mysqli_query($koneksi,"
            SELECT * FROM kategori 
            WHERE nama_kategori='$nama' 
            AND status='aktif'
        ");

        if(mysqli_num_rows($cek) > 0){
            $error = "Kategori sudah ada.";
        } else {

            $insert = mysqli_query($koneksi,"
                INSERT INTO kategori 
                (nama_kategori, created_at, status)
                VALUES
                ('$nama', NOW(), 'aktif')
            ");

            if($insert){

                // 🔹 LOG AKTIVITAS
                logAktivitas($koneksi, $_SESSION['id'], "Menambahkan kategori: $nama");

                header("Location: kategori.php?msg=tambah");
                exit;
            } else {
                $error = "Gagal menyimpan data.";
            }
        }
    }
}

include '../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">➕ Tambah Kategori</h4>
</div>

<?php if($error != ""): ?>
<div class="alert alert-danger">
    <?= $error ?>
</div>
<?php endif; ?>

<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-sm border-0">
<div class="card-body">

<form method="POST">

<div class="mb-3">
<label class="form-label fw-semibold">Nama Kategori</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="d-flex justify-content-between mt-3">
<a href="kategori.php" class="btn btn-secondary">
← Kembali
</a>

<button type="submit" name="simpan" class="btn btn-success">
💾 Simpan
</button>
</div>

</form>

</div>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>
