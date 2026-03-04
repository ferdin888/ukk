<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lumbung Barang</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Lumbung Barang</a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">

        <?php if($_SESSION['role']=="user"){ ?>
            <li class="nav-item"><a class="nav-link" href="../user/index.php">Dashboard</a></li>
        <?php } ?>

        <?php if($_SESSION['role']=="admin"){ ?>
            <li class="nav-item"><a class="nav-link" href="../admin/index.php">Dashboard</a></li>
        <?php } ?>

        <?php if($_SESSION['role']=="superadmin"){ ?>
            <li class="nav-item"><a class="nav-link" href="../superadmin/index.php">Dashboard</a></li>
        <?php } ?>

        <li class="nav-item">
            <a class="nav-link text-danger" href="../auth/logout.php">Logout</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
