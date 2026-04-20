<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn,"SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>Edit Produk</h3>

<form action="update_produk.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $data['id_produk']; ?>">


<div class="mb-3">
<label>Nama Produk</label>
<input type="text" name="nama_produk" class="form-control" value="<?php echo $data['nama_produk']; ?>">
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control" value="<?php echo $data['harga']; ?>">
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control" value="<?php echo $data['stok']; ?>">
</div>

<!-- 🔥 TAMPILKAN GAMBAR LAMA -->
<div class="mb-3">
<label>Gambar Saat Ini</label><br>
<img src="gambar/<?php echo $data['gambar']; ?>" width="120" style="border-radius:8px;">
</div>

<div class="mb-3">
<label>Gambar Baru</label>
<input type="file" name="gambar" class="form-control">
</div>

<button class="btn btn-success">Update</button>

</form>

</div>

</body>
</html>