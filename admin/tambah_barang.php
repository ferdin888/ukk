<?php
session_start();
include '../koneksi.php';
include '../function/log.php';

// PROTEKSI ADMIN
if(!isset($_SESSION['id']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

// AMBIL DATA KATEGORI AKTIF
$kategori = mysqli_query($koneksi,"
    SELECT * FROM kategori 
    WHERE status='aktif'
    ORDER BY nama_kategori ASC
");

$error = "";

if(isset($_POST['simpan'])){

    $nama        = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $stok        = (int) $_POST['stok'];
    $kondisi     = mysqli_real_escape_string($koneksi, trim($_POST['kondisi']));
    $kategori_id = (int) $_POST['kategori'];

    // ======================
    // PROSES UPLOAD GAMBAR
    // ======================
    $gambar = "";
    if(!empty($_FILES['gambar']['name'])){

        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(!in_array($ext, $allowed)){
            $error = "Format gambar harus JPG, JPEG, PNG atau WEBP.";
        } else {

            $nama_file = time() . "_" . rand(100,999) . "." . $ext;
            $target = "../assets/img/barang/" . $nama_file;

            if(move_uploaded_file($_FILES['gambar']['tmp_name'], $target)){
                $gambar = $nama_file;
            } else {
                $error = "Gagal upload gambar.";
            }
        }
    }

    // ======================
    // VALIDASI INPUT
    // ======================
    if($error == ""){

        if($nama == "" || $kondisi == ""){
            $error = "Nama dan kondisi wajib diisi.";
        } elseif($stok < 0){
            $error = "Stok tidak boleh minus.";
        } elseif($kategori_id <= 0){
            $error = "Kategori wajib dipilih.";
        } else {

            $insert = mysqli_query($koneksi,"
                INSERT INTO barang 
                (kategori_id, nama_barang, gambar, stok, kondisi, created_at, status)
                VALUES
                ('$kategori_id','$nama','$gambar','$stok','$kondisi',NOW(),'aktif')
            ");

            if($insert){

                logAktivitas($koneksi, $_SESSION['id'], "Menambahkan barang: $nama");

                header("Location: barang.php?msg=tambah");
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
    <h4 class="fw-bold">➕ Tambah Barang</h4>
</div>

<?php if($error != ""): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <?= $error ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row justify-content-center">
<div class="col-lg-6 col-md-8">

<div class="card shadow-sm border-0">
<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label fw-semibold">Kategori</label>
<select name="kategori" class="form-select" required>
    <option value="">-- Pilih Kategori --</option>
    <?php while($k = mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id'] ?>">
            <?= htmlspecialchars($k['nama_kategori']) ?>
        </option>
    <?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Nama Barang</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Upload Gambar</label>
<input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
<small class="text-muted">Format: JPG, PNG, WEBP</small>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Stok</label>
<input type="number" name="stok" class="form-control" min="0" required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Kondisi</label>
<input type="text" name="kondisi" class="form-control" required>
</div>

<div class="d-flex justify-content-between mt-3">
<a href="barang.php" class="btn btn-secondary">
← Kembali
</a>

<button type="submit" name="simpan" class="btn btn-success">
💾 Simpan Barang
</button>
</div>

</form>

</div>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>
