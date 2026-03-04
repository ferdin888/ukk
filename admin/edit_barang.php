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
    header("Location: barang.php");
    exit;
}

$id = intval($_GET['id']);

// ============================
// AMBIL DATA BARANG
// ============================
$data = mysqli_query($koneksi,"
    SELECT * FROM barang 
    WHERE id='$id' AND status='aktif'
");

$row  = mysqli_fetch_assoc($data);

if(!$row){
    header("Location: barang.php");
    exit;
}

// ============================
// AMBIL DATA KATEGORI AKTIF
// ============================
$kategori = mysqli_query($koneksi,"
    SELECT * FROM kategori 
    WHERE status='aktif'
    ORDER BY nama_kategori ASC
");

$error = "";

// ============================
// PROSES UPDATE
// ============================
if(isset($_POST['update'])){

    $nama        = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $stok        = (int) $_POST['stok'];
    $kondisi     = mysqli_real_escape_string($koneksi, trim($_POST['kondisi']));
    $kategori_id = (int) $_POST['kategori'];

    if($nama == "" || $kondisi == ""){
        $error = "Nama dan kondisi wajib diisi.";
    } elseif($stok < 0){
        $error = "Stok tidak boleh minus.";
    } elseif($kategori_id <= 0){
        $error = "Kategori wajib dipilih.";
    } else {

        $gambar_baru = $row['gambar']; // default gambar lama

        // ============================
        // CEK UPLOAD GAMBAR
        // ============================
        if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){

            $allowed = ['jpg','jpeg','png','webp'];
            $filename = $_FILES['gambar']['name'];
            $tmp      = $_FILES['gambar']['tmp_name'];
            $size     = $_FILES['gambar']['size'];

            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if(!in_array($ext, $allowed)){
                $error = "Format gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.";
            } elseif($size > 2000000){
                $error = "Ukuran gambar maksimal 2MB.";
            } else {

                $new_name = 'barang_' . time() . '.' . $ext;
                $path = '../assets/img/barang/' . $new_name;

                if(move_uploaded_file($tmp, $path)){

                    // hapus gambar lama jika ada
                    if($row['gambar'] != "" && file_exists('../assets/img/barang/'.$row['gambar'])){
                        unlink('../assets/img/barang/'.$row['gambar']);
                    }

                    $gambar_baru = $new_name;
                } else {
                    $error = "Gagal upload gambar.";
                }
            }
        }

        // ============================
        // UPDATE DATABASE
        // ============================
        if($error == ""){

            $update = mysqli_query($koneksi,"
                UPDATE barang SET 
                kategori_id='$kategori_id',
                nama_barang='$nama',
                stok='$stok',
                kondisi='$kondisi',
                gambar='$gambar_baru'
                WHERE id='$id'
            ");

            if($update){

                logAktivitas($koneksi, $_SESSION['id'], "Mengupdate barang: $nama");

                header("Location: barang.php?msg=edit");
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
    <h4 class="fw-bold">✏ Edit Barang</h4>
</div>

<?php if($error != ""): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <?= $error ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-sm border-0">
<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label fw-semibold">Kategori</label>
<select name="kategori" class="form-select" required>
    <option value="">-- Pilih Kategori --</option>
    <?php while($k = mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id'] ?>"
            <?= ($k['id'] == $row['kategori_id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($k['nama_kategori']) ?>
        </option>
    <?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Nama Barang</label>
<input type="text" 
       name="nama" 
       class="form-control"
       value="<?= htmlspecialchars($row['nama_barang']) ?>" 
       required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Stok</label>
<input type="number" 
       name="stok" 
       class="form-control"
       value="<?= $row['stok'] ?>" 
       min="0"
       required>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Kondisi</label>
<input type="text" 
       name="kondisi" 
       class="form-control"
       value="<?= htmlspecialchars($row['kondisi']) ?>" 
       required>
</div>

<!-- ============================
     GAMBAR BARANG
============================ -->
<div class="mb-3">
<label class="form-label fw-semibold">Gambar Barang</label>

<?php if($row['gambar'] != ""): ?>
    <div class="mb-2">
        <img src="../assets/img/barang/<?= $row['gambar'] ?>" 
             width="120" 
             class="img-thumbnail">
    </div>
<?php endif; ?>

<input type="file" 
       name="gambar" 
       class="form-control"
       accept=".jpg,.jpeg,.png,.webp">

<small class="text-muted">
Kosongkan jika tidak ingin mengganti gambar (max 2MB).
</small>
</div>

<div class="d-flex justify-content-between mt-4">
<a href="barang.php" class="btn btn-secondary">
← Kembali
</a>

<button type="submit" name="update" class="btn btn-warning">
Update Barang
</button>
</div>

</form>

</div>
</div>

</div>
</div>

<?php include '../layout/footer.php'; ?>