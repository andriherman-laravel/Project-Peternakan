<?php
include '../config/koneksi.php';

/*
========================================
FILTER DASHBOARD
========================================
*/

$filter = $_GET['filter'] ?? 'harian';

$whereProduksi = "";
$whereKeuangan = "";

if($filter == 'harian'){

    $whereProduksi = "WHERE tanggal = CURDATE()";
    $whereKeuangan = "WHERE tanggal = CURDATE()";

}elseif($filter == 'bulanan'){

    $whereProduksi = "WHERE MONTH(tanggal)=MONTH(CURDATE())
                      AND YEAR(tanggal)=YEAR(CURDATE())";

    $whereKeuangan = "WHERE MONTH(tanggal)=MONTH(CURDATE())
                      AND YEAR(tanggal)=YEAR(CURDATE())";

}elseif($filter == 'tahunan'){

    $whereProduksi = "WHERE YEAR(tanggal)=YEAR(CURDATE())";
    $whereKeuangan = "WHERE YEAR(tanggal)=YEAR(CURDATE())";

}

/*
========================================
FILTER GRAFIK
========================================
*/

$filterGrafik = $_GET['grafik'] ?? 'harian';

$labels = [];
$dataHDP = [];
$dataMortalitas = [];
$dataPakan = [];

/*
========================================
GRAFIK HARIAN
========================================
*/

if($filterGrafik == 'harian'){

    $queryGrafik = mysqli_query($conn,"
    SELECT

        DAY(tanggal) as label,

        SUM(jumlah_telur) as total_telur,
        SUM(jumlah_ayam_aktif) as total_ayam,

        SUM(mortalitas_harian) as mortalitas,
        SUM(pemakaian_pakan) as pakan

    FROM produksi

    WHERE MONTH(tanggal)=MONTH(CURDATE())
    AND YEAR(tanggal)=YEAR(CURDATE())

    GROUP BY DAY(tanggal)

    ORDER BY DAY(tanggal) ASC
    ");

    $grafik = [];

    while($g = mysqli_fetch_assoc($queryGrafik)){

        $hari = $g['label'];

        $hdp = 0;

        if($g['total_ayam'] > 0){

            $hdp = ($g['total_telur'] / $g['total_ayam']) * 100;

        }

        $grafik[$hari] = [

            'hdp' => round($hdp,2),
            'mortalitas' => $g['mortalitas'],
            'pakan' => $g['pakan']

        ];

    }

    $jumlahHari = date('t');

    for($i=1; $i <= $jumlahHari; $i++){

        $labels[] = $i;

        $dataHDP[] = $grafik[$i]['hdp'] ?? 0;
        $dataMortalitas[] = $grafik[$i]['mortalitas'] ?? 0;
        $dataPakan[] = $grafik[$i]['pakan'] ?? 0;

    }

}

/*
========================================
GRAFIK BULANAN
========================================
*/

elseif($filterGrafik == 'bulanan'){

    $queryGrafik = mysqli_query($conn,"
    SELECT

        MONTH(tanggal) as label,

        SUM(jumlah_telur) as total_telur,
        SUM(jumlah_ayam_aktif) as total_ayam,

        SUM(mortalitas_harian) as mortalitas,
        SUM(pemakaian_pakan) as pakan

    FROM produksi

    WHERE YEAR(tanggal)=YEAR(CURDATE())

    GROUP BY MONTH(tanggal)

    ORDER BY MONTH(tanggal) ASC
    ");

    $grafik = [];

    while($g = mysqli_fetch_assoc($queryGrafik)){

        $bulan = $g['label'];

        $hdp = 0;

        if($g['total_ayam'] > 0){

            $hdp = ($g['total_telur'] / $g['total_ayam']) * 100;

        }

        $grafik[$bulan] = [

            'hdp' => round($hdp,2),
            'mortalitas' => $g['mortalitas'],
            'pakan' => $g['pakan']

        ];

    }

    $namaBulan = [

        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des'

    ];

    for($i=1; $i <= 12; $i++){

        $labels[] = $namaBulan[$i];

        $dataHDP[] = $grafik[$i]['hdp'] ?? 0;
        $dataMortalitas[] = $grafik[$i]['mortalitas'] ?? 0;
        $dataPakan[] = $grafik[$i]['pakan'] ?? 0;

    }

}

/*
========================================
GRAFIK TAHUNAN
========================================
*/

elseif($filterGrafik == 'tahunan'){

    $tahunSekarang = date('Y');
    $tahunAwal = $tahunSekarang - 4;

    $queryGrafik = mysqli_query($conn,"
    SELECT

        YEAR(tanggal) as label,

        SUM(jumlah_telur) as total_telur,
        SUM(jumlah_ayam_aktif) as total_ayam,

        SUM(mortalitas_harian) as mortalitas,
        SUM(pemakaian_pakan) as pakan

    FROM produksi

    GROUP BY YEAR(tanggal)

    ORDER BY YEAR(tanggal) ASC
    ");

    $grafik = [];

    while($g = mysqli_fetch_assoc($queryGrafik)){

        $tahun = $g['label'];

        $hdp = 0;

        if($g['total_ayam'] > 0){

            $hdp = ($g['total_telur'] / $g['total_ayam']) * 100;

        }

        $grafik[$tahun] = [

            'hdp' => round($hdp,2),
            'mortalitas' => $g['mortalitas'],
            'pakan' => $g['pakan']

        ];

    }

    for($i=$tahunAwal; $i <= $tahunSekarang; $i++){

        $labels[] = $i;

        $dataHDP[] = $grafik[$i]['hdp'] ?? 0;
        $dataMortalitas[] = $grafik[$i]['mortalitas'] ?? 0;
        $dataPakan[] = $grafik[$i]['pakan'] ?? 0;

    }

}

/*
========================================
TOTAL DATA
========================================
*/

// TOTAL KANDANG
$qKandang = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(id) as total
FROM kandang
"));

$totalKandang = $qKandang['total'] ?? 0;


// TOTAL AYAM
$qAyam = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(jumlah_ayam_aktif) as total
FROM produksi
$whereProduksi
"));

$totalAyam = $qAyam['total'] ?? 0;


// TOTAL TELUR
$qTelur = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(jumlah_telur) as total
FROM produksi
$whereProduksi
"));

$totalTelur = $qTelur['total'] ?? 0;


// TOTAL PAKAN
$qPakan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(pemakaian_pakan) as total
FROM produksi
$whereProduksi
"));

$totalPakan = $qPakan['total'] ?? 0;


// TOTAL MATI
$qMati = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(mortalitas_harian) as total
FROM produksi
$whereProduksi
"));

$totalMati = $qMati['total'] ?? 0;


/*
========================================
HDP & MORTALITAS
========================================
*/

$hdp = 0;
$mortalitas = 0;

if($totalAyam > 0){

    $hdp = ($totalTelur / $totalAyam) * 100;
    $mortalitas = ($totalMati / $totalAyam) * 100;

}

/*
========================================
KEUANGAN
========================================
*/

$qMasuk = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(total_nominal) as total
FROM keuangan
$whereKeuangan
AND arus_kas='Masuk'
"));

$totalMasuk = $qMasuk['total'] ?? 0;


$qKeluar = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(total_nominal) as total
FROM keuangan
$whereKeuangan
AND arus_kas='Keluar'
"));

$totalKeluar = $qKeluar['total'] ?? 0;

$saldo = $totalMasuk - $totalKeluar;


/*
========================================
STOK PAKAN
========================================
*/

$qStock = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(stok) as total
FROM pakan
"));

$totalStock = $qStock['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Farm</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:'Poppins',sans-serif;
}

.sidebar{
    width:260px;
    min-height:100vh;
    background:linear-gradient(180deg,#198754,#146c43);
    position:fixed;
    left:0;
    top:0;
    padding:20px;
    overflow-y:auto;
}

.logo{
    text-align:center;
    padding-bottom:20px;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

.logo h3{
    color:white;
    font-weight:700;
}

.logo small{
    color:#dfeee7;
}

.sidebar .nav-link{
    color:white;
    border-radius:12px;
    padding:10px 15px;
    margin-bottom:6px;
}

.sidebar .nav-link:hover{
    background:rgba(255,255,255,0.15);
}

.content{
    margin-left:260px;
    padding:30px;
}

.chart-box{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
}

.dashboard-card{
    background:white;
    border-radius:20px;
    padding:22px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
    height:100%;
}

.card-title-small{
    font-size:13px;
    color:#6c757d;
}

.card-value{
    font-size:30px;
    font-weight:700;
}

.icon-box{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:24px;
}

.green{background:#20c997;}
.orange{background:#fd7e14;}
.blue{background:#0d6efd;}
.purple{background:#6f42c1;}

.footer-card{
    background:white;
    border-radius:20px;
    padding:22px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
}

.footer-value{
    font-size:28px;
    font-weight:700;
}

@media(max-width:991px){

    .sidebar{
        position:relative;
        width:100%;
        min-height:auto;
    }

    .content{
        margin-left:0;
    }

}

</style>

</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo mb-4">

            <h3>🐔 Farm System</h3>
            <small>Management Peternakan</small>

        </div>

        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="../dashboard/index.php" class="nav-link">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>

         

        </ul>

    </div>

    <!-- CONTENT -->
    <div class="content w-100">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="fw-bold">
                Dashboard Farm
            </h3>

          <?php

/*
========================================
FILTER TANGGAL
========================================
*/

$tanggal_awal  = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

/*
========================================
WHERE FILTER
========================================
*/

$whereProduksi = "
WHERE tanggal 
BETWEEN '$tanggal_awal' 
AND '$tanggal_akhir'
";

$whereKeuangan = "
WHERE tanggal 
BETWEEN '$tanggal_awal' 
AND '$tanggal_akhir'
";
?>

        </div>

        <!-- GRAFIK -->
        <div class="chart-box mb-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h4 class="fw-bold">
                        Grafik Performa Bisnis
                    </h4>

                    <small class="text-muted">
                        HDP, Mortalitas dan Pakan
                    </small>

                </div>

              <form method="GET" class="d-flex gap-2">

    <input 
        type="date"
        name="tanggal_awal"
        class="form-control"
        value="<?= $tanggal_awal; ?>"
    >

    <input 
        type="date"
        name="tanggal_akhir"
        class="form-control"
        value="<?= $tanggal_akhir; ?>"
    >

    <button type="submit" class="btn btn-success">
        Filter
    </button>

</form>

            </div>

            <canvas id="grafikPerforma" height="100"></canvas>

        </div>



</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikPerforma');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: <?= json_encode($labels) ?>,

        datasets: [

            {
                label: 'HDP (%)',

                data: <?= json_encode($dataHDP) ?>,

                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,0.1)',

                borderWidth: 3,
                tension: 0.4,
                fill: false
            },

            {
                label: 'Mortalitas',

                data: <?= json_encode($dataMortalitas) ?>,

                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.1)',

                borderWidth: 3,
                tension: 0.4,
                fill: false
            },

            {
                label: 'Pakan (Kg)',

                data: <?= json_encode($dataPakan) ?>,

                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.1)',

                borderWidth: 3,
                tension: 0.4,
                fill: false
            }

        ]

    },

    options: {

        responsive: true,

        interaction: {
            mode: 'index',
            intersect: false
        },

        plugins: {

            legend: {
                position: 'top'
            }

        },

        scales: {

            y: {
                beginAtZero: true
            }

        }

    }

});

</script>

</body>
</html>