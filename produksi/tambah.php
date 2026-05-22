<?php
require_once __DIR__ . '/../config/koneksi.php';

/*
========================================
SIMPAN DATA
========================================
*/

if(isset($_POST['simpan'])){

    $tanggal             = $_POST['tanggal'];
    $id_kandang          = $_POST['id_kandang'];
    $jumlah_ayam_aktif   = $_POST['jumlah_ayam_aktif'];
    $ayam_mati           = $_POST['ayam_mati'];
    $jumlah_telur        = $_POST['jumlah_telur'];
    $berat_telur         = $_POST['berat_telur'];
    $reject_telur        = $_POST['reject_telur'];
    $pemakaian_pakan     = $_POST['pemakaian_pakan'];

    /*
    ========================================
    HITUNG HDP
    ========================================
    */

    $hdp = 0;

    if($jumlah_ayam_aktif > 0){

        $hdp = ($jumlah_telur / $jumlah_ayam_aktif) * 100;
    }

    /*
    ========================================
    HITUNG BERAT TOTAL TELUR (KG)
    ========================================
    */

    $total_berat_telur = 0;

    if($jumlah_telur > 0){

        $total_berat_telur =
            ($jumlah_telur * $berat_telur) / 1000;
    }

    /*
    ========================================
    HITUNG FCR
    ========================================
    */

    $fcr = 0;

    if($total_berat_telur > 0){

        $fcr =
            $pemakaian_pakan / $total_berat_telur;
    }

    /*
    ========================================
    SIMPAN DATABASE
    ========================================
    */

    $query = mysqli_query($conn, "

        INSERT INTO produksi
        (
            tanggal,
            id_kandang,
            jumlah_ayam_aktif,
            jumlah_telur,
            berat_telur,
            hdp,
            reject_telur,
            mortalitas_harian,
            pemakaian_pakan,
            ayam_mati,
            fcr
        )

        VALUES
        (
            '$tanggal',
            '$id_kandang',
            '$jumlah_ayam_aktif',
            '$jumlah_telur',
            '$berat_telur',
            '$hdp',
            '$reject_telur',
            '$ayam_mati',
            '$pemakaian_pakan',
            '$ayam_mati',
            '$fcr'
        )

    ");

    /*
    ========================================
    CEK ERROR MYSQL
    ========================================
    */

    if(!$query){

        die(mysqli_error($conn));
    }

    header("Location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Produksi ERP</title>

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<style>

*{
    box-sizing:border-box;
}

body{
    font-family:Arial;
    background:#f4f6f9;
    padding:20px;
    margin:0;
}

.box{
    background:#fff;
    padding:25px;
    border-radius:10px;
    max-width:750px;
    margin:auto;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

h2{
    margin-bottom:20px;
}

.input{
    width:100%;
    padding:12px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:14px;
}

.form-group{
    margin-bottom:18px;
}

small{
    display:block;
    margin-top:-8px;
    margin-bottom:10px;
    font-size:12px;
}
.btn{
    background:green;
    color:#fff;
    border:none;
    padding:12px 20px;
    border-radius:5px;
    cursor:pointer;
}

.btn:hover{
    background:darkgreen;
}

.btn-back{
    background:red;
    color:#fff;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.info{
    background:#ecf0f1;
    padding:12px;
    border-radius:5px;
    margin-bottom:15px;
    font-size:14px;
}

.preview{
    background:#f8f9fa;
    padding:15px;
    border-radius:8px;
    margin-top:20px;
    border:1px solid #ddd;
}

.preview p{
    margin:8px 0;
    font-size:15px;
}

.label{
    font-weight:bold;
}

@media(max-width:768px){

    body{
        padding:10px;
    }

    .box{
        padding:15px;
    }

    h2{
        font-size:22px;
    }

    .btn{
        width:100%;
    }

}

input[type=number]{
    appearance:textfield;
    -moz-appearance:textfield;
}

input{
    min-height:48px;
}
.preview{
    margin-top:10px;
}

</style>

</head>

<body>

<div class="box">

    <h2>Tambah Data Produksi ERP</h2>

    <a href="index.php" class="btn-back">
        ⬅ Kembali
    </a>

    <br><br>

    <div class="info">

        Sistem ERP otomatis menghitung:
        <b>HDP</b>,
        <b>Mortalitas</b>,
        <b>Berat Total Telur</b>,
        dan <b>FCR</b>

    </div>

    <form method="POST">

        <label class="label">Tanggal</label>

        <input type="date"
               name="tanggal"
               class="input"
               required>

        <label class="label">ID Kandang</label>

        <input type="number"
               name="id_kandang"
               class="input"
               required>

        <label class="label">Jumlah Ayam Aktif</label>

        <input type="number"
               name="jumlah_ayam_aktif"
               id="jumlah_ayam_aktif"
               class="input"
               required>

        <label class="label">Ayam Mati</label>

        <input type="number"
               name="ayam_mati"
               id="ayam_mati"
               class="input"
               value="0"
               required>

        <label class="label">Jumlah Telur</label>

        <input type="number"
               name="jumlah_telur"
               id="jumlah_telur"
               class="input"
               required>

        <label class="label">Reject Telur</label>

        <input type="number"
               name="reject_telur"
               class="input"
               value="0"
               required>

     <div class="form-group">

    <label class="label">
        Pemakaian Pakan (Kg)
    </label>

    <input type="number"
           step="0.01"
           name="pemakaian_pakan"
           id="pemakaian_pakan"
           class="input"
           placeholder="Contoh : 120"
           value="0"
           required>

</div>

<div class="form-group">

    <label class="label">
        Average Berat Telur (Gram / Butir)
    </label>

    <input type="number"
           step="0.01"
           name="berat_telur"
           id="berat_telur"
           class="input"
           placeholder="Contoh : 60"
           value="60"
           required>

    <small style="color:#666;">
        Isi rata-rata berat telur per butir.
        Normal layer biasanya 58 - 65 gram.
    </small>

</div>

        <!-- PREVIEW -->

        <div class="preview">

            <h3>Preview ERP Produksi</h3>

            <p>
                HDP :
                <b id="preview_hdp">0%</b>
            </p>

            <p>
                Mortalitas :
                <b id="preview_mortalitas">0%</b>
            </p>

            <p>
                Berat Total Telur :
                <b id="preview_berat">0 Kg</b>
            </p>

            <p>
                FCR :
                <b id="preview_fcr">0</b>
            </p>

            <p>
                Status :
                <b id="preview_status">NORMAL</b>
            </p>

        </div>

        <br>

        <button type="submit"
                name="simpan"
                class="btn">

            Simpan Produksi

        </button>

    </form>

</div>

<script>

function hitungERP(){

    let aktif = parseFloat(
        document.getElementById('jumlah_ayam_aktif').value
    ) || 0;

    let mati = parseFloat(
        document.getElementById('ayam_mati').value
    ) || 0;

    let telur = parseFloat(
        document.getElementById('jumlah_telur').value
    ) || 0;

    let beratTelur = parseFloat(
        document.getElementById('berat_telur').value
    ) || 0;

    let pakan = parseFloat(
        document.getElementById('pemakaian_pakan').value
    ) || 0;

    /*
    ========================================
    HDP
    ========================================
    */

    let hdp = 0;

    if(aktif > 0){

        hdp = (telur / aktif) * 100;
    }

    /*
    ========================================
    MORTALITAS
    ========================================
    */

    let mortalitas = 0;

    if(aktif > 0){

        mortalitas = (mati / aktif) * 100;
    }

    /*
    ========================================
    BERAT TOTAL TELUR
    ========================================
    */

    let totalBerat =
        (telur * beratTelur) / 1000;

    /*
    ========================================
    FCR
    ========================================
    */

    let fcr = 0;

    if(totalBerat > 0){

        fcr = pakan / totalBerat;
    }

    /*
    ========================================
    STATUS
    ========================================
    */

    let status = "NORMAL";

    if(fcr > 2.5){

        status = "BOROS PAKAN";

    }else if(hdp >= 85){

        status = "SANGAT PRODUKTIF";

    }else if(hdp < 75){

        status = "PRODUKSI TURUN";
    }

    /*
    ========================================
    TAMPILKAN
    ========================================
    */

    document.getElementById('preview_hdp')
    .innerHTML = hdp.toFixed(2) + '%';

    document.getElementById('preview_mortalitas')
    .innerHTML = mortalitas.toFixed(2) + '%';

    document.getElementById('preview_berat')
    .innerHTML = totalBerat.toFixed(2) + ' Kg';

    document.getElementById('preview_fcr')
    .innerHTML = fcr.toFixed(2);

    document.getElementById('preview_status')
    .innerHTML = status;
}

/*
========================================
EVENT
========================================
*/

document
.getElementById('jumlah_ayam_aktif')
.addEventListener('keyup', hitungERP);

document
.getElementById('ayam_mati')
.addEventListener('keyup', hitungERP);

document
.getElementById('jumlah_telur')
.addEventListener('keyup', hitungERP);

document
.getElementById('berat_telur')
.addEventListener('keyup', hitungERP);

document
.getElementById('pemakaian_pakan')
.addEventListener('keyup', hitungERP);

</script>

</body>
</html>