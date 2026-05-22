<?php
session_start();
include '../config/koneksi.php';

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = md5($_POST['password']);

$data = mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'
AND password='$password'
");

$cek = mysqli_num_rows($data);

if($cek > 0){

$user = mysqli_fetch_assoc($data);

$_SESSION['login'] = true;
$_SESSION['nama'] = $user['nama'];
$_SESSION['role'] = $user['role'];

header('Location: ../dashboard/index.php');

}else{

echo "
<script>
alert('Login gagal');
</script>
";

}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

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
🐔 Farm Management
</h3>

<form method="POST">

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

<button name="login"
class="btn btn-success w-100">
Login
</button>

<a href="register.php"
class="btn btn-outline-success w-100 mt-2">
Register
</a>

</form>

</div>

</div>

</div>

</div>

</body>
</html>