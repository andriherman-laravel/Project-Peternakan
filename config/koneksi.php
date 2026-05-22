<?php
$conn = mysqli_connect("localhost","root","","peternakan");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>