<?php
include "koneksi.php";

$query = mysqli_query($conn,"SELECT * FROM staf");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Staf</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

</head>

<body>

<div class="container mt-5">

<h3>Data Staf</h3>

<div class="mb-3">

    <a href="index.php" class="btn btn-secondary me-2">
        ← Dashboard
    </a>

    <a href="?menu=tambah_staf" class="btn btn-primary">
        + Tambah Staf
    </a>

</div>

<table id="tabelStaf" class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>No</th>
<th>Username</th>
<th>Nama</th>
<th>Role</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($data=mysqli_fetch_assoc($query)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $data['username'] ?></td>
<td><?= $data['nama'] ?></td>
<td><?= $data['role'] ?></td>
<td>
<a href="?menu=edit_staf&id=<?= $data['id_staf'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus_staf.php?id=<?= $data['id_staf'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
</td>
</tr>
<?php } ?>
</tbody>

</table>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function(){
    $('#tabelStaf').DataTable();
});
</script>

</body>
</html>