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

// ============================
// VALIDASI ID
// ============================
if(!isset($_GET['id'])){
    header("Location: kategori.php");
    exit;
}

$id = intval($_GET['id']);

$data = mysqli_query($koneksi,"
    SELECT * FROM kategori 
    WHERE id='$id' AND status='aktif'
");
$row  = mysqli_fetch_assoc($data);

if(!$row){
    header("Location: kategori.php");
    exit;
}

$error = "";

// ============================
// PROSES UPDATE
// ============================
if(isset($_POST['update'])){

    $nama = trim(mysqli_real_escape_string($koneksi,$_POST['nama']));

    if($nama == ""){
        $error = "Nama kategori tidak boleh kosong.";
    } else {

        // Cek duplikat (kecuali dirinya sendiri)
        $cek = mysqli_query($koneksi,"
            SELECT * FROM kategori 
            WHERE nama_kategori='$nama' 
            AND id != '$id'
            AND status='aktif'
        ");

        if(mysqli_num_rows($cek) > 0){
            $error = "Nama kategori sudah digunakan.";
        } else {

            $update = mysqli_query($koneksi,"
                UPDATE kategori 
                SET nama_kategori='$nama'
                WHERE id='$id'
            ");

            if($update){

                // 🔹 LOG AKTIVITAS
                logAktivitas($koneksi, $_SESSION['id'], "Mengupdate kategori: $nama");

                header("Location: kategori.php?msg=edit");
                exit;
            } else {
                $error = "Gagal mengupdate data.";
            }
        }
    }
}

include '../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">✏ Edit Kategori</h4>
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
<input type="text" 
       name="nama" 
       class="form-control"
       value="<?= htmlspecialchars($row['nama_kategori']) ?>"
       required>
</div>

<div class="d-flex justify-content-between mt-3">
<a href="kategori.php" class="btn btn-secondary">
← Kembali
</a>

<button type="submit" name="update" class="btn btn-warning">
Update
</button>
</div>

</form>

</div>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>
