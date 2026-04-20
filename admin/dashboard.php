<?php
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

$query = mysqli_query($conn,"SELECT * FROM staf WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

$nama_admin = $data['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f6fa;
}

.navbar{
box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.card{
border-radius:12px;
}

</style>

</head>

<body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link active" href="index.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?menu=produk">Produk</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.php?menu=staf">Staf</a>
        </li>

        <!-- 🔥 DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" 
             data-bs-toggle="dropdown" aria-expanded="false">
            Laporan
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="laporan_penjualan.php">Laporan Penjualan</a></li>
            <li><a class="dropdown-item" href="laporan_stok.php">Laporan Stok</a></li>
            <li><a class="dropdown-item" href="laporan_staf.php">Laporan Staf</a></li>
          </ul>
        </li>

      </ul>

      <span class="navbar-text text-white me-3">
        Halo, <?php echo $nama_admin; ?>
      </span>

      <a href="logout.php" class="btn btn-light btn-sm">
        Logout
      </a>

    </div>
  </div>
</nav>

<!-- CONTENT -->
<?php
include"menu.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<?php
include"footer.php";
?>

</body>
</html>