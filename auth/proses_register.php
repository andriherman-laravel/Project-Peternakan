<?php
include '../config/koneksi.php';
$nama=$_POST['nama'];
$user=$_POST['username'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users (nama,username,password)
VALUES ('$nama','$user','$pass')");

header("Location: login.php");