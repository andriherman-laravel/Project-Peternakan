<?php
include '../config/koneksi.php';

if(isset($_POST['register'])){

$nama = $_POST['nama'];
$username = $_POST['username'];
$password = md5($_POST['password']);

$cek = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE username='$username'"));

if($cek > 0){

echo "
<script>
alert('Username sudah digunakan');
</script>
";

}else{

mysqli_query($conn,"
INSERT INTO users(nama,username,password)
VALUES('$nama','$username','$password')
");

echo "
<script>
alert('Register berhasil');
window.location='login.php';
</script>
";

}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background: linear-gradient(135deg,#198754,#20c997);
height:100vh;
}

.card{
border:none;
border-radius:20px;
}
</style>

</head>
<body>

<div class="container h-100">

<div class="row h-100 justify-content-center align-items-center">

<div class="col-md-4">

<div class="card shadow p-4">

<h3 class="text-center mb-4">
📝 Register
</h3>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama"
class="form-control" required>
</div>

<div class="mb-3">
<label>Username</label>
<input type="text" name="username"
class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password"
class="form-control" required>
</div>

<button name="register"
class="btn btn-success w-100">
Register
</button>

<a href="login.php"
class="btn btn-outline-success w-100 mt-2">
Login
</a>

</form>

</div>

</div>

</div>

</div>

</body>
</html>