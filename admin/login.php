<?php
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#4e73df,#1cc88a);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
font-family: Arial, Helvetica, sans-serif;
}

.card{
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card p-4">

<h3 class="text-center mb-4">Login Admin</h3>

<form method="POST" action="proses_login.php">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">

<label class="form-label">Captcha</label>

<div class="mb-2">

<img src="captcha.php" id="captchaImage">

<button type="button"
class="btn btn-sm btn-secondary"
onclick="document.getElementById('captchaImage').src='captcha.php?'+Math.random();">

Refresh

</button>

</div>

<input type="text"
name="captcha"
class="form-control"
placeholder="Masukkan captcha"
required>

</div>

<div class="d-grid">
<button type="submit" name="login" class="btn btn-primary">
Login
</button>
</div>

</form>

</div>

</div>

</div>

</div>

</body>
</html>