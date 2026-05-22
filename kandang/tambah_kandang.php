<?php
include '../config/koneksi.php';

/*
========================================
AUTO KODE KANDANG (KD-001)
========================================
*/
function generateKode($conn){
    $q = mysqli_query($conn, "SELECT MAX(id) as max_id FROM kandang");
    $d = mysqli_fetch_assoc($q);
    $max = $d['max_id'] ?? 0;
    $next = $max + 1;
    return "KD-" . str_pad($next, 3, "0", STR_PAD_LEFT);
}

/*
========================================
PROSES SIMPAN
========================================
*/
if(isset($_POST['simpan'])){

    $kode_kandang = generateKode($conn);
    $nama_kandang = $_POST['nama_kandang'];
    $kapasitas = $_POST['kapasitas'];
    $lokasi = $_POST['lokasi'];
    $status = $_POST['status'];

    // VALIDASI
    if(empty($nama_kandang) || empty($kapasitas) || empty($lokasi)){
        die("Semua field wajib diisi!");
    }

    mysqli_query($conn, "INSERT INTO kandang 
    (kode_kandang, nama_kandang, kapasitas, lokasi, status)
    VALUES 
    ('$kode_kandang','$nama_kandang','$kapasitas','$lokasi','$status')");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kandang</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f4f4;
            padding:20px;
        }

        .box{
            background:#fff;
            padding:20px;
            border-radius:10px;
            max-width:500px;
            margin:auto;
        }

        h2{
            text-align:center;
        }

        label{
            font-weight:bold;
        }

        input,select{
            width:100%;
            padding:10px;
            margin:8px 0 15px 0;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:10px;
            background:green;
            color:#fff;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:darkgreen;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:10px;
            text-decoration:none;
            color:#333;
        }
    </style>
</head>
<body>

<div class="box">

<h2>FORM TAMBAH KANDANG</h2>

<form method="POST">

    <label>Kode Kandang</label>
    <input type="text" value="<?= generateKode($conn); ?>" disabled>

    <label>Nama Kandang</label>
    <input type="text" name="nama_kandang" placeholder="Contoh: Kandang A1" required>

    <label>Kapasitas</label>
    <input type="number" name="kapasitas" placeholder="Contoh: 50" required>

    <label>Lokasi</label>
    <input type="text" name="lokasi" placeholder="Contoh: Blok Timur" required>

    <label>Status</label>
    <select name="status" required>
        <option value="aktif">Aktif</option>
        <option value="nonaktif">Nonaktif</option>
    </select>

    <button type="submit" name="simpan">SIMPAN DATA</button>

</form>

<a href="index.php" class="back">← Kembali</a>

</div>

</body>
</html>