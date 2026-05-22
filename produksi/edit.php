<?php
require_once __DIR__ . '/../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM produksi
WHERE id='$id'
"));

if(isset($_POST['update'])){

    $tanggal             = $_POST['tanggal'];
    $id_kandang          = $_POST['id_kandang'];
    $jumlah_ayam_aktif   = $_POST['jumlah_ayam_aktif'];
    $ayam_mati           = $_POST['ayam_mati'];
    $jumlah_telur        = $_POST['jumlah_telur'];
    $reject_telur        = $_POST['reject_telur'];
    $pemakaian_pakan     = $_POST['pemakaian_pakan'];

    mysqli_query($conn,"
    
    UPDATE produksi SET

        tanggal='$tanggal',
        id_kandang='$id_kandang',
        jumlah_ayam_aktif='$jumlah_ayam_aktif',
        ayam_mati='$ayam_mati',
        jumlah_telur='$jumlah_telur',
        reject_telur='$reject_telur',
        pemakaian_pakan='$pemakaian_pakan'

    WHERE id='$id'

    ");

    echo "
    <script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Produksi</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    padding:20px;
}

.box{
    background:white;
    padding:25px;
    border-radius:10px;
    max-width:700px;
    margin:auto;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
}

button{
    background:#0d6efd;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:5px;
}

a{
    text-decoration:none;
}

</style>

</head>

<body>

<div class="box">

    <h2>Edit Data Produksi</h2>

    <form method="POST">

        <label>Tanggal</label>
        <input type="date"
               name="tanggal"
               value="<?= $data['tanggal']; ?>"
               required>

        <label>ID Kandang</label>
        <input type="number"
               name="id_kandang"
               value="<?= $data['id_kandang']; ?>"
               required>

        <label>Jumlah Ayam Aktif</label>
        <input type="number"
               name="jumlah_ayam_aktif"
               value="<?= $data['jumlah_ayam_aktif']; ?>"
               required>

        <label>Ayam Mati</label>
        <input type="number"
               name="ayam_mati"
               value="<?= $data['ayam_mati']; ?>"
               required>

        <label>Jumlah Telur</label>
        <input type="number"
               name="jumlah_telur"
               value="<?= $data['jumlah_telur']; ?>"
               required>

        <label>Reject Telur</label>
        <input type="number"
               name="reject_telur"
               value="<?= $data['reject_telur']; ?>"
               required>

        <label>Pemakaian Pakan (Kg)</label>
        <input type="number"
               step="0.01"
               name="pemakaian_pakan"
               value="<?= $data['pemakaian_pakan']; ?>"
               required>

        <button type="submit" name="update">

            Update Data

        </button>

        <a href="index.php"
           style="
           background:#6c757d;
           color:white;
           padding:10px 15px;
           border-radius:5px;
           margin-left:10px;
           ">

           Kembali

        </a>

    </form>

</div>

</body>
</html>