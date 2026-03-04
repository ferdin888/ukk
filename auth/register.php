<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Register - Lumbung Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-success">

<div class="container">
<div class="row justify-content-center mt-5">

<div class="col-md-5">
<div class="card shadow">
<div class="card-body">

<h4 class="text-center mb-4">Register User</h4>

<form action="proses_register.php" method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Nama Lengkap</label>
<input type="text" name="nama" class="form-control" required>
</div>

<button class="btn btn-success w-100">Register</button>

<p class="text-center mt-3">
Sudah punya akun? <a href="login.php">Login</a>
</p>

</form>

</div>
</div>
</div>

</div>
</div>

</body>
</html>
