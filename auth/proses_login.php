<?php
session_start();
include '../config/koneksi.php';

$user=$_POST['username'];
$pass=$_POST['password'];

$data=mysqli_query($conn,"SELECT * FROM users WHERE username='$user'");
$d=mysqli_fetch_assoc($data);

if($d && password_verify($pass,$d['password'])){
$_SESSION['login']=true;
$_SESSION['nama']=$d['nama'];
header("Location: ../dashboard/");
}else{
echo "Login gagal";
}