<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM staf WHERE id_staf='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Staf</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3>Edit Staf</h3>

<form action="update_staf.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id_staf'] ?>">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" value="<?= $data['username'] ?>">
</div>

<div class="mb-3">
<label>Password</label>
<input type="text" name="password" class="form-control" value="<?= $data['password'] ?>">
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>">
</div>

<div class="mb-3">
<label>Role</label>
<select name="role" class="form-control" required>
    <option value="">-- Pilih Role --</option>
    <option value="admin">Admin</option>
    <option value="staf">Staf</option>
    <option value="pemilik">Pemilik/CEO</option>
</select>
</div>

<button class="btn btn-success">Update</button>
<a href="index.php?menu=staf" class="btn btn-secondary">Kembali</a>
</form>

</div>

</body>
</html>