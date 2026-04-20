<?php
include "koneksi.php";

$nama = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$gambar = time().'_'.$_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp,"gambar/".$gambar);

mysqli_query($conn,"INSERT INTO produk VALUES(
NULL,
'$nama',
'$harga',
'$stok',
'$gambar'
)");

header("Location: index.php?menu=produk");
?>