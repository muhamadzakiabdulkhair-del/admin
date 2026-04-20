<?php
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("Location: produk.php");
    exit;
}

$query = mysqli_query($conn,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<title>Data Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
body{
background:#f5f6fa;
}
</style>

</head>

<body>

<div class="container mt-5">

<h3 class="mb-4">Data Produk</h3>

<!-- Tombol -->
<div class="mb-3">

<button onclick=history.back() class="btn btn-secondary">
<i class="bi bi-arrow-left"></i> Kembali
</button>

<a href="?menu=tambah_produk" class="btn btn-primary">
<i class="bi bi-plus-circle"></i> Tambah Produk
</a>

</div>

<!-- Tabel -->

<table id="tabelProduk" class="table table-bordered table-striped table-hover">

<thead class="table-dark">

<tr>
<th>No</th>
<th>Gambar</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no = 1;
while($data = mysqli_fetch_assoc($query)){
?>

<tr>

<td><?php echo $no++; ?></td>

<td>
<img src="gambar/<?php echo $data['gambar']; ?>" width="80" style="border-radius:6px;">
</td>

<td><?php echo $data['nama_produk']; ?></td>

<td>Rp <?php echo number_format($data['harga']); ?></td>

<td><?php echo $data['stok']; ?></td>

<td>

<a href="?menu=edit_produk&id=<?php echo $data['id_produk']; ?>" 
class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i> Edit
</a>

<a href="hapus_produk.php?id=<?php echo $data['id_produk']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus produk ini?')">
<i class="bi bi-trash"></i> Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function() {

$('#tabelProduk').DataTable({
pageLength: 5,
lengthMenu: [5,10,25,50]
});

});

</script>

</body>
</html>