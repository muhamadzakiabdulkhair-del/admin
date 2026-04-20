<!DOCTYPE html>
<html>
<head>

<title>Tambah Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>Tambah Produk</h3>

<form action="simpan_produk.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Nama Produk</label>
<input type="text" name="nama_produk" class="form-control">
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" name="harga" class="form-control">
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" name="stok" class="form-control">
</div>

<div class="mb-3">
<label>Gambar</label>
<input type="file" name="gambar" class="form-control">
</div>

<button class="btn btn-success">Simpan</button>

</form>

</div>

</body>
</html>