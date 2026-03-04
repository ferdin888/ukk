<?php 
session_start();

// Jika sudah login, redirect sesuai role
if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: ../admin/index.php");
    } elseif($_SESSION['role'] == 'petugas'){
        header("Location: ../petugas/dashboard.php");
    } elseif($_SESSION['role'] == 'user'){
        header("Location: ../user/index.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Lumbung Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-primary">

<div class="container">
<div class="row justify-content-center align-items-center" style="height:100vh;">

<div class="col-md-4">
<div class="card shadow">
<div class="card-body">

<h4 class="text-center mb-4">🔐 Login</h4>

<?php if(isset($_GET['error'])): ?>
<div class="alert alert-danger text-center">
Username atau password salah!
</div>
<?php endif; ?>

<form action="proses_login.php" method="POST">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary w-100">Login</button>

</form>

</div>
</div>
</div>

</div>
</div>

</body>
</html>
