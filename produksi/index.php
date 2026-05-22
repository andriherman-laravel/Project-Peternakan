<?php
require_once __DIR__ . '/../config/koneksi.php';

$search = $_GET['search'] ?? '';
$limit  = $_GET['limit'] ?? 10;
$page   = $_GET['page'] ?? 1;

$start = ($page - 1) * $limit;

$where = "";

if($search != ""){

    $where = "WHERE tanggal LIKE '%$search%'
              OR id_kandang LIKE '%$search%'";
}

/*
========================================
TOTAL DATA
========================================
*/

$total = mysqli_fetch_assoc(

    mysqli_query(
        $conn,
        "SELECT COUNT(*) as total FROM produksi $where"
    )
);

$total_pages = ceil($total['total'] / $limit);

/*
========================================
DELETE
========================================
*/

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM produksi WHERE id='$id'");

    header("Location:index.php");
    exit;
}

/*
========================================
FUNCTION STATUS ERP
========================================
*/

function statusHDP($hdp){

    if($hdp >= 95){
        return ['Sangat Baik','text-success'];
    }elseif($hdp >= 90){
        return ['Baik','text-primary'];
    }elseif($hdp >= 85){
        return ['Normal','text-dark'];
    }elseif($hdp >= 80){
        return ['Kurang','text-warning'];
    }else{
        return ['Buruk','text-danger'];
    }
}

function statusMortalitas($mortal){

    if($mortal <= 0.05){
        return ['Sangat Baik','text-success'];
    }elseif($mortal <= 0.10){
        return ['Baik','text-primary'];
    }elseif($mortal <= 0.20){
        return ['Normal','text-dark'];
    }elseif($mortal <= 0.35){
        return ['Kurang','text-warning'];
    }else{
        return ['Buruk','text-danger'];
    }
}

function statusDCR($dcr){

    if($dcr <= 110){
        return ['Sangat Baik','text-success'];
    }elseif($dcr <= 115){
        return ['Baik','text-primary'];
    }elseif($dcr <= 120){
        return ['Normal','text-dark'];
    }elseif($dcr <= 125){
        return ['Kurang','text-warning'];
    }else{
        return ['Buruk','text-danger'];
    }
}

function statusFCR($fcr){

    if($fcr <= 2.00){
        return ['Sangat Baik','text-success'];
    }elseif($fcr <= 2.20){
        return ['Baik','text-primary'];
    }elseif($fcr <= 2.50){
        return ['Normal','text-dark'];
    }elseif($fcr <= 2.80){
        return ['Kurang','text-warning'];
    }else{
        return ['Buruk','text-danger'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>ERP Peternakan - Produksi</title>

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f6f9;
    padding:20px;
    color:#333;
}

.box{
    background:#fff;
    padding:20px;
    border-radius:14px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
}

.header h2{
    font-size:24px;
    color:#2c3e50;
}

.action-top{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.btn-add{
    background:#198754;
    color:#fff;
    padding:10px 16px;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:bold;
}

.btn-dashboard{
    background:#dc3545;
    color:#fff;
    padding:10px 16px;
    text-decoration:none;
    border-radius:8px;
    font-size:14px;
    font-weight:bold;
}

.btn-add:hover,
.btn-dashboard:hover{
    opacity:0.9;
}

.search-form{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.search{
    padding:10px;
    width:260px;
    border:1px solid #ccc;
    border-radius:8px;
}

.search-btn{
    background:#0d6efd;
    color:white;
    border:none;
    padding:10px 16px;
    border-radius:8px;
    cursor:pointer;
}

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1800px;
}

table thead th{
    background:#2c3e50;
    color:#fff;
    padding:14px 10px;
    font-size:13px;
    text-align:center;
    white-space:nowrap;
}

table tbody td{
    padding:12px 10px;
    border-bottom:1px solid #eee;
    text-align:center;
    font-size:13px;
    white-space:nowrap;
}

table tbody tr:nth-child(even){
    background:#fafafa;
}

table tbody tr:hover{
    background:#f1f7ff;
}

.btn-edit{
    background:#0d6efd;
    color:white;
    padding:7px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    margin-right:5px;
}

.btn-del{
    background:#dc3545;
    color:white;
    padding:7px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
}

.text-success{
    color:#198754;
    font-weight:bold;
}

.text-danger{
    color:#dc3545;
    font-weight:bold;
}

.text-warning{
    color:#fd7e14;
    font-weight:bold;
}

.text-primary{
    color:#0d6efd;
    font-weight:bold;
}

.text-dark{
    color:#212529;
    font-weight:bold;
}

.pagination{
    text-align:center;
    margin-top:20px;
}

.pagination a{
    display:inline-block;
    padding:8px 14px;
    text-decoration:none;
    color:#fff;
    border-radius:8px;
    margin:3px;
    font-size:14px;
}

.footer-info{
    margin-top:15px;
    font-size:14px;
    color:#666;
}

.keterangan-box{
    margin-top:20px;
    overflow-x:auto;
}

.keterangan-box table{
    min-width:700px;
}

.keterangan-box th{
    background:#198754 !important;
}

@media(max-width:768px){

    body{
        padding:10px;
    }

    .box{
        padding:15px;
    }

    .header{
        flex-direction:column;
        align-items:flex-start;
    }

    .header h2{
        font-size:20px;
    }

    .search{
        width:100%;
    }

    .search-form{
        flex-direction:column;
    }

    .search-btn{
        width:100%;
    }

    .btn-add,
    .btn-dashboard{
        width:100%;
        text-align:center;
    }

}

</style>

</head>
<body>

<div class="box">

    <div class="header">

        <h2>🥚 ERP PETERNAKAN - DATA PRODUKSI</h2>

        <div class="action-top">

            <a href="tambah.php" class="btn-add">
                + Tambah Produksi
            </a>

            <a href="../dashboard/index.php" class="btn-dashboard">
                ⬅ Dashboard
            </a>

        </div>

    </div>

</div>

<div class="box">

<form method="GET" class="search-form">

    <input type="text"
           name="search"
           class="search"
           placeholder="Cari tanggal / kandang..."
           value="<?= $search; ?>">

    <select name="limit"
            class="search"
            style="width:120px;">

        <option value="10"
        <?= $limit == 10 ? 'selected' : ''; ?>>
        View 10
        </option>

        <option value="20"
        <?= $limit == 20 ? 'selected' : ''; ?>>
        View 20
        </option>

        <option value="50"
        <?= $limit == 50 ? 'selected' : ''; ?>>
        View 50
        </option>

        <option value="100"
        <?= $limit == 100 ? 'selected' : ''; ?>>
        View 100
        </option>

    </select>

    <button type="submit" class="search-btn">
        Search
    </button>

</form>

</div>

<div class="box">

<div class="table-responsive">

<table>

<thead>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Kandang</th>
    <th>Ayam Aktif</th>
    <th>Ayam Mati</th>
    <th>Jumlah Telur</th>
    <th>Berat Telur</th>
    <th>Reject</th>
    <th>Pakan</th>
    <th>HDP</th>
    <th>Status HDP</th>
    <th>Mortalitas</th>
    <th>Status Mort</th>
    <th>FCR</th>
    <th>Status FCR</th>
    <th>DCR</th>
    <th>Status DCR</th>
    <th width="180">Aksi</th>
</tr>

</thead>

<tbody>

<?php

$no = $start + 1;

$data = mysqli_query($conn, "

SELECT * FROM produksi

$where

ORDER BY id DESC

LIMIT $start,$limit

");

while($d = mysqli_fetch_array($data)){

    $ayam_aktif   = $d['jumlah_ayam_aktif'];
    $ayam_mati    = $d['ayam_mati'];
    $jumlah_telur = $d['jumlah_telur'];
    $reject_telur = $d['reject_telur'];
    $pakan        = $d['pemakaian_pakan'];
    $avg_berat    = $d['berat_telur'];

    /*
    ========================================
    BERAT TOTAL TELUR
    ========================================
    */

    $berat_total =
        ($jumlah_telur * $avg_berat) / 1000;

    /*
    ========================================
    HDP
    ========================================
    */

    $hdp = 0;

    if($ayam_aktif > 0){

        $hdp =
        ($jumlah_telur / $ayam_aktif) * 100;
    }

    /*
    ========================================
    MORTALITAS
    ========================================
    */

    $mortalitas = 0;

    if($ayam_aktif > 0){

        $mortalitas =
        ($ayam_mati / $ayam_aktif) * 100;
    }

    /*
    ========================================
    FCR
    ========================================
    */

    $fcr = 0;

    if($berat_total > 0){

        $fcr = $pakan / $berat_total;
    }

    /*
    ========================================
    DCR
    ========================================
    */

    $dcr = 0;

    if($ayam_aktif > 0){

        $dcr =
        ($pakan / $ayam_aktif) * 1000;
    }

    /*
    ========================================
    STATUS
    ========================================
    */

    $status_hdp  = statusHDP($hdp);
    $status_mort = statusMortalitas($mortalitas);
    $status_fcr  = statusFCR($fcr);
    $status_dcr  = statusDCR($dcr);

?>

<tr>

    <td><?= $no++; ?></td>

    <td><?= $d['tanggal']; ?></td>

    <td>
        <b>KDG-<?= $d['id_kandang']; ?></b>
    </td>

    <td>
        <?= number_format($ayam_aktif); ?>
    </td>

    <td class="text-danger">
        <?= number_format($ayam_mati); ?>
    </td>

    <td>
        <b><?= number_format($jumlah_telur); ?></b>
    </td>

    <td>
        <?= number_format($avg_berat,2); ?> gr
    </td>

    <td>
        <?= number_format($reject_telur); ?>
    </td>

    <td>
        <?= number_format($pakan,2); ?> Kg
    </td>

    <td class="<?= $status_hdp[1]; ?>">
        <?= number_format($hdp,2); ?>%
    </td>

    <td class="<?= $status_hdp[1]; ?>">
        <?= $status_hdp[0]; ?>
    </td>

    <td class="<?= $status_mort[1]; ?>">
        <?= number_format($mortalitas,2); ?>%
    </td>

    <td class="<?= $status_mort[1]; ?>">
        <?= $status_mort[0]; ?>
    </td>

    <td class="<?= $status_fcr[1]; ?>">
        <?= number_format($fcr,2); ?>
    </td>

    <td class="<?= $status_fcr[1]; ?>">
        <?= $status_fcr[0]; ?>
    </td>

    <td class="<?= $status_dcr[1]; ?>">
        <?= number_format($dcr,2); ?> gr
    </td>

    <td class="<?= $status_dcr[1]; ?>">
        <?= $status_dcr[0]; ?>
    </td>

    <td>

        <a href="edit.php?id=<?= $d['id']; ?>"
           class="btn-edit">

           Edit

        </a>

        <a href="?hapus=<?= $d['id']; ?>"
           class="btn-del"
           onclick="return confirm('Hapus data?')">

           Hapus

        </a>

    </td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<div class="footer-info">

    Total Data:
    <b><?= number_format($total['total']); ?></b>

</div>

</div>

<!-- TABEL KETERANGAN -->

<div class="box">

<h3 style="margin-bottom:15px;">
📊 Standar Penilaian ERP
</h3>

<div class="keterangan-box">

<table border="1" cellpadding="10">

<tr>
    <th>Indikator</th>
    <th>Sangat Baik</th>
    <th>Baik</th>
    <th>Normal</th>
    <th>Kurang</th>
    <th>Buruk</th>
</tr>

<tr>
    <td><b>HDP</b></td>
    <td>95%</td>
    <td>90%</td>
    <td>85%</td>
    <td>80%</td>
    <td>75%</td>
</tr>

<tr>
    <td><b>Mortalitas</b></td>
    <td>0,05%</td>
    <td>0,10%</td>
    <td>0,20%</td>
    <td>0,35%</td>
    <td>0,50%</td>
</tr>

<tr>
    <td><b>DCR</b></td>
    <td>110 gr</td>
    <td>115 gr</td>
    <td>120 gr</td>
    <td>125 gr</td>
    <td>130 gr</td>
</tr>

<tr>
    <td><b>FCR</b></td>
    <td>2,00</td>
    <td>2,20</td>
    <td>2,50</td>
    <td>2,80</td>
    <td>3,00</td>
</tr>

</table>

</div>

</div>

<!-- PAGINATION -->

<div class="pagination">

<?php for($i=1;$i<=$total_pages;$i++): ?>

    <a href="?page=<?= $i; ?>
    &limit=<?= $limit; ?>
    &search=<?= $search; ?>"

    style="background:
    <?= ($i==$page)?'#0d6efd':'#6c757d'; ?>;">

    <?= $i; ?>

    </a>

<?php endfor; ?>

</div>

</body>
</html>