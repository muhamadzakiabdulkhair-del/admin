<!DOCTYPE html>
<html>
<head>
<title>Tambah Staf</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3>Tambah Staf</h3>

<form action="simpan_staf.php" method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control">
</div>

<!-- 🔥 ROLE JADI DROPDOWN -->
<div class="mb-3">
<label>Role</label>
<select name="role" class="form-control" required>
    <option value="">-- Pilih Role --</option>
    <option value="admin">Admin</option>
    <option value="staf">Staf</option>
    <option value="pemilik">Pemilik/CEO</option>
</select>
</div>

<!-- 🔥 BUTTON RAPAT -->
<div class="mt-3">

    <button class="btn btn-success me-2">Simpan</button>

    <a href="index.php?menu=staf" class="btn btn-secondary">
        Kembali
    </a>

</div>

</form>

</div>

</body>
</html>