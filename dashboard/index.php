<?php
include '../config/koneksi.php';

/*
========================================
FILTER
========================================
*/

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

/*
========================================
FILTER
========================================
*/

$tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

/*
========================================
FILTER TANGGAL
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


// TOTAL AYAM AKTIF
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

/*
========================================
FCR (Feed Conversion Ratio)
========================================
*/

$qFCR = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT 
    SUM(pemakaian_pakan) as total_pakan,
    SUM(jumlah_telur) as total_telur
FROM produksi
$whereProduksi
"));

$totalPakan = $qFCR['total_pakan'] ?? 0;

$totalTelurFCR = $qFCR['total_telur'] ?? 0;

/*
========================================
HITUNG FCR
========================================
*/

$fcr = 0;

if($totalTelurFCR > 0){

    $fcr = $totalPakan / $totalTelurFCR;

}

/*
========================================
DCR (Daily Consumption Rate)
gram / ekor / hari
========================================
*/

$qDCR = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT
    SUM(pemakaian_pakan) as total_pakan,
    AVG(jumlah_ayam_aktif) as rata_ayam
FROM produksi
$whereProduksi
"));

$totalPakanDCR = $qDCR['total_pakan'] ?? 0;
$rataAyam = $qDCR['rata_ayam'] ?? 0;

/*
========================================
HITUNG JUMLAH HARI
========================================
*/

$start = new DateTime($tanggal_awal);
$end   = new DateTime($tanggal_akhir);

$jumlahHari = $start->diff($end)->days + 1;

/*
========================================
HITUNG DCR
========================================
*/

$dcr = 0;

if($rataAyam > 0 && $jumlahHari > 0){

    $dcr =
    ($totalPakanDCR / ($rataAyam * $jumlahHari)) * 1000;

}


// TOTAL MORTALITAS
$qMati = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(mortalitas_harian) as total
FROM produksi
$whereProduksi
"));

$totalMati = $qMati['total'] ?? 0;


/*
========================================
PERFORMA BISNIS
========================================
*/

// HDP
$hdp = 0;

if($totalAyam > 0){

    $hdp = ($totalTelur / $totalAyam) * 100;

}


// MORTALITAS
$mortalitas = 0;

if($totalAyam > 0){

    $mortalitas = ($totalMati / $totalAyam) * 100;

}


/*
========================================
KEUANGAN
========================================
*/

// PEMASUKAN
$qMasuk = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(total_nominal) as total
FROM keuangan
$whereKeuangan
AND arus_kas='Masuk'
"));

$totalMasuk = $qMasuk['total'] ?? 0;


// PENGELUARAN
$qKeluar = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(total_nominal) as total
FROM keuangan
$whereKeuangan
AND arus_kas='Keluar'
"));

$totalKeluar = $qKeluar['total'] ?? 0;


// SALDO
$saldo = $totalMasuk - $totalKeluar;


/*
========================================
STOCK PAKAN
========================================
*/

$qStock = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(stok) as total
FROM pakan
"));

$totalStock = $qStock['total'] ?? 0;

/*
========================================
GRAFIK PERFORMA BISNIS
========================================
*/

$grafikTanggal = [];

$dataHDP = [];
$dataMortalitas = [];
$dataPakan = [];

$queryGrafik = mysqli_query($conn,"
SELECT
    DAY(tanggal) as hari,
    
    SUM(jumlah_telur) as total_telur,
    SUM(jumlah_ayam_aktif) as total_ayam,
    
    SUM(mortalitas_harian) as total_mortalitas,
    
    SUM(pemakaian_pakan) as total_pakan

FROM produksi
WHERE tanggal 
BETWEEN '$tanggal_awal' 
AND '$tanggal_akhir'

GROUP BY DAY(tanggal)

ORDER BY DAY(tanggal) ASC
");

$grafik = [];

while($g = mysqli_fetch_assoc($queryGrafik)){

    $hari = $g['hari'];

    // HITUNG HDP
    $hdpHarian = 0;

    if($g['total_ayam'] > 0){

        $hdpHarian = ($g['total_telur'] / $g['total_ayam']) * 100;

    }

    $grafik[$hari] = [

        'hdp' => round($hdpHarian,2),

        'mortalitas' => $g['total_mortalitas'],

        'pakan' => $g['total_pakan']

    ];

}

/*
========================================
ISI TANGGAL 1-31
========================================
*/

$jumlahHari = date('t');

for($i=1; $i <= $jumlahHari; $i++){

    $grafikTanggal[] = $i;

    $dataHDP[] = $grafik[$i]['hdp'] ?? 0;

    $dataMortalitas[] = $grafik[$i]['mortalitas'] ?? 0;

    $dataPakan[] = $grafik[$i]['pakan'] ?? 0;

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Farm</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:'Poppins',sans-serif;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    min-height:100vh;
    background:linear-gradient(180deg,#198754,#146c43);
    position:fixed;
    left:0;
    top:0;
    padding:20px;
    overflow-y:auto;
    box-shadow:3px 0 10px rgba(0,0,0,0.1);
}

/* LOGO */
.logo{
    text-align:center;
    padding-bottom:20px;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

.logo h3{
    color:white;
    font-weight:700;
    margin:0;
}

.logo small{
    color:#dfeee7;
}

/* MENU */
.sidebar .nav-link{
    color:white;
    border-radius:12px;
    padding:11px 15px;
    margin-bottom:6px;
    transition:0.3s;
    font-size:14px;
}

.sidebar .nav-link:hover{
    background:rgba(255,255,255,0.15);
    color:white;
}

.sidebar .collapse .nav-link{
    font-size:13px;
    padding:8px 15px;
}

/* CONTENT */
.content{
    margin-left:260px;
    padding:30px;
}

/* HEADER */
.header-box{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

/* TITLE */
.page-title{
    font-weight:700;
    margin:0;
}

/* FILTER */
.filter-select{
    width:180px;
    border-radius:12px;
    padding:10px;
    border:1px solid #dee2e6;
}

/* CARD */
.dashboard-card{
    background:white;
    border-radius:20px;
    padding:22px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
    transition:0.3s;
    height:100%;
}

.dashboard-card:hover{
    transform:translateY(-4px);
}

/* TITLE SMALL */
.card-title-small{
    font-size:13px;
    color:#6c757d;
    margin-bottom:10px;
}

/* VALUE */
.card-value{
    font-size:30px;
    font-weight:700;
    line-height:1.2;
}

/* SUB */
.card-sub{
    font-size:13px;
    color:#6c757d;
    margin-top:5px;
}

/* ICON */
.icon-box{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
    color:white;
}

.green{
    background:#20c997;
}

.orange{
    background:#fd7e14;
}

.blue{
    background:#0d6efd;
}

.purple{
    background:#6f42c1;
}

.red{
    background:#dc3545;
}

/* SECTION */
.section-title{
    font-size:20px;
    font-weight:700;
    margin-bottom:20px;
    margin-top:10px;
}

/* CHART */
.chart-box{
    background:white;
    border-radius:20px;
    padding:22px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
    height:100%;
}

.chart-value{
    font-size:34px;
    font-weight:700;
}

.trend-up{
    color:#20c997;
    font-size:14px;
    font-weight:600;
}

.trend-down{
    color:#dc3545;
    font-size:14px;
    font-weight:600;
}

.graph{
    width:100%;
    height:70px;
    margin-top:15px;
}

/* ========================================
ANIMATED CHART
======================================== */

.chart-live{
    position:relative;
    overflow:hidden;
}

.chart-live::before{
    content:'';
    position:absolute;
    width:200%;
    height:200%;
    background:linear-gradient(
        45deg,
        rgba(255,255,255,0.05),
        rgba(255,255,255,0)
    );
    top:-50%;
    left:-50%;
    animation:shine 6s linear infinite;
}

@keyframes shine{
    0%{
        transform:rotate(0deg);
    }
    100%{
        transform:rotate(360deg);
    }
}

.graph{
    width:100%;
    height:90px;
    margin-top:15px;
}

.graph polyline{
    stroke-linecap:round;
    stroke-linejoin:round;
    filter:drop-shadow(0 0 6px rgba(0,0,0,0.2));
    animation:graphAnim 2s ease;
}

@keyframes graphAnim{
    from{
        stroke-dasharray:500;
        stroke-dashoffset:500;
    }
    to{
        stroke-dashoffset:0;
    }
}

.chart-label{
    display:flex;
    justify-content:space-between;
    margin-top:10px;
    font-size:12px;
    color:#6c757d;
}

.live-dot{
    width:10px;
    height:10px;
    border-radius:50%;
    background:#20c997;
    display:inline-block;
    margin-right:5px;
    animation:pulse 1.5s infinite;
}

@keyframes pulse{
    0%{
        transform:scale(1);
        opacity:1;
    }
    50%{
        transform:scale(1.5);
        opacity:0.5;
    }
    100%{
        transform:scale(1);
        opacity:1;
    }
}
/* FOOTER */
.footer-card{
    background:white;
    border-radius:20px;
    padding:22px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
    height:100%;
}

.footer-value{
    font-size:28px;
    font-weight:700;
}

/* RESPONSIVE */
@media(max-width:991px){

    .sidebar{
        position:relative;
        width:100%;
        min-height:auto;
    }

    .content{
        margin-left:0;
    }

    .header-box{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }

}

.filter-select{
    min-width:180px;
    border-radius:14px;
    padding:10px 14px;
    border:1px solid #dee2e6;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

</style>

</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <!-- LOGO -->
        <div class="logo mb-4">

            <h3>🐔 Farm System</h3>

            <small>Management Peternakan</small>

        </div>

        <!-- MENU -->
        <ul class="nav flex-column">

            <!-- DASHBOARD -->
            <li class="nav-item mb-2">

                <a href="../dashboard/index.php"
                   class="nav-link">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

            </li>

            <!-- PERFORMA BISNIS -->
            <li class="nav-item mb-2">

                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#performaMenu">

                    <span>
                        <i class="bi bi-graph-up-arrow"></i>
                        Performa Bisnis
                    </span>

                    <i class="bi bi-chevron-down"></i>

                </a>

                <div class="collapse show" id="performaMenu">

                    <ul class="nav flex-column ms-3 mt-2">
    <a href="../performa/filter.php" class="nav-link">
                                    Filter
                                </a>
                            </li>

                            <li>
                            <a href="../performa/hdp.php" class="nav-link">
                                HDP
                            </a>
                        </li>

                        <li>
                            <a href="../performa/mortalitas.php" class="nav-link">
                                Mortalitas
                            </a>
                        </li>

                        <li>
                            <a href="../performa/fcr.php" class="nav-link">
                                 FCR
                            </a>
                        </li>
                                 <li>
                            <a href="../performa/dcr.php" class="nav-link">
                                 DCR
                            </a>
                        </li>


                    </ul>

                </div>

            </li>

            
            <!-- MASTER KANDANG -->
            <li class="nav-item mb-2">

                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#kandangMenu">

                    <span>
                        <i class="bi bi-house-door-fill"></i>
                        Master Kandang
                    </span>

                    <i class="bi bi-chevron-down"></i>

                </a>

                <div class="collapse" id="kandangMenu">

                    <ul class="nav flex-column ms-3 mt-2">

                        <li>
                            <a href="../kandang/index.php" class="nav-link">
                                Data Kandang
                            </a>
                        </li>

                        <li>
                            <a href="../produksi/index.php" class="nav-link">
                                Produksi
                            </a>
                        </li>

                    </ul>

                </div>

            </li>

            <!-- MASTER PAKAN -->
            <li class="nav-item mb-2">

                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#pakanMenu">

                    <span>
                        <i class="bi bi-box-seam"></i>
                        Master Pakan
                    </span>

                    <i class="bi bi-chevron-down"></i>

                </a>

                <div class="collapse" id="pakanMenu">

                    <ul class="nav flex-column ms-3 mt-2">

                        <li>
                            <a href="../pakan/index.php" class="nav-link">
                                Data Pakan
                            </a>
                        </li>

                        <li>
                            <a href="../pembelian/index.php" class="nav-link">
                                Pembelian Pakan
                            </a>
                        </li>

                        <li>
                            <a href="../penggunaan_pakan/index.php" class="nav-link">
                                Penggunaan Pakan
                            </a>
                        </li>

                        <li>
                            <a href="../rencana_pakan/index.php" class="nav-link">
                                Rencana Pakan
                            </a>
                        </li>

                    </ul>

                </div>

            </li>

            <!-- KEUANGAN -->
            <li class="nav-item mb-2">

                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#keuanganMenu">

                    <span>
                        <i class="bi bi-cash-stack"></i>
                        Keuangan
                    </span>

                    <i class="bi bi-chevron-down"></i>

                </a>

                <div class="collapse" id="keuanganMenu">

                    <ul class="nav flex-column ms-3 mt-2">

                        <li>
                            <a href="../keuangan/index.php" class="nav-link">
                                Data Keuangan
                            </a>
                        </li>

                        <li>
                            <a href="../keuangan/performa_keuangan.php" class="nav-link">
                                Performa Keuangan
                            </a>
                        </li>

                    </ul>

                </div>

            </li>

            <!-- STOCK -->
            <li class="nav-item mb-2">

                <a href="../stock/index.php"
                   class="nav-link">

                    <i class="bi bi-box-fill"></i>
                    Stock

                </a>

            </li>

            <!-- PEGAWAI -->
            <li class="nav-item mb-2">

                <a href="../pegawai/index.php"
                   class="nav-link">

                    <i class="bi bi-people-fill"></i>
                    Pegawai

                </a>

            </li>

            <!-- LOGOUT -->
            <li class="nav-item mt-4">

                <a href="../auth/logout.php"
                   class="btn btn-danger w-100">

                    <i class="bi bi-box-arrow-right"></i>
                    Logout

                </a>

            </li>

        </ul>

    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- HEADER -->
        <div class="header-box">

            <h3 class="page-title">
                Dashboard Farm
            </h3>

            <!-- FILTER -->
          <form method="GET" class="d-flex gap-2 flex-wrap">

    <input type="date"
           name="tanggal_awal"
           class="form-control filter-select"
           value="<?= $tanggal_awal; ?>">

    <input type="date"
           name="tanggal_akhir"
           class="form-control filter-select"
           value="<?= $tanggal_akhir; ?>">

    <button class="btn btn-success px-4">
        <i class="bi bi-funnel-fill"></i>
        Filter
    </button>

</form>
        </div>

        <!-- TOP CARD -->
<div class="row g-4 mb-4">

    <!-- KANDANG -->
    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="card-title-small">
                        Kandang Aktif
                    </div>

                    <div class="card-value">
                        <?= $totalKandang ?>
                    </div>

                    <div class="card-sub">
                        Unit Kandang
                    </div>

                </div>

                <div class="icon-box green">

                    <i class="bi bi-house-fill"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- AYAM -->
    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="card-title-small">
                        Ayam Aktif
                    </div>

                    <div class="card-value">
                        <?= number_format($totalAyam) ?>
                    </div>

                    <div class="card-sub">
                        Ekor
                    </div>

                </div>

                <div class="icon-box blue">

                    <i class="bi bi-twitter"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- TELUR -->
    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="card-title-small">
                        Total Telur
                    </div>

                    <div class="card-value">
                        <?= number_format($totalTelur) ?>
                    </div>

                    <div class="card-sub">
                        Butir
                    </div>

                </div>

                <div class="icon-box orange">

                    <i class="bi bi-egg-fill"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- DCR -->
    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="card-title-small">
                        DCR
                    </div>

                    <div class="card-value">
                        <?= number_format($dcr,2) ?>
                    </div>

                    <div class="card-sub">
                        gram/ekor/hari
                    </div>

                </div>

                <div class="icon-box purple">

                    <i class="bi bi-speedometer2"></i>

                </div>

            </div>

        </div>

    </div>

    
<!-- PERFORMA BISNIS -->
<h5 class="section-title">
    Performa Bisnis
</h5>

<div class="row g-4 mb-4">

    <!-- HDP -->
    <div class="col-md-4">

        <div class="chart-box">

            <h6 class="fw-bold">
                HDP (%)
            </h6>

            <div class="chart-value">
                <?= number_format($hdp,2) ?>%
            </div>

            <div class="trend-up">
                ▲ Produktivitas Ayam
            </div>

            <small class="text-muted">
                Dari tabel produksi
            </small>

            <svg class="graph" viewBox="0 0 300 80">

                <polyline
                    fill="none"
                    stroke="#20c997"
                    stroke-width="4"
                    points="0,60 50,30 100,35 150,20 200,40 250,25 300,10"
                />

            </svg>

        </div>

    </div>

    <!-- MORTALITAS -->
    <div class="col-md-4">

        <div class="chart-box">

            <h6 class="fw-bold">
                Mortalitas (%)
            </h6>

            <div class="chart-value">
                <?= number_format($mortalitas,2) ?>%
            </div>

            <div class="trend-down">
                ▼ Ayam Mati
            </div>

            <small class="text-muted">

                Periode :

                <?= date('d F Y', strtotime($tanggal_awal)); ?>
                s/d
                <?= date('d F Y', strtotime($tanggal_akhir)); ?>

            </small>

            <svg class="graph" viewBox="0 0 300 80">

                <polyline
                    fill="none"
                    stroke="#dc3545"
                    stroke-width="4"
                    points="0,50 50,20 100,25 150,15 200,35 250,45 300,30"
                />

            </svg>

        </div>

    </div>

    <!-- FCR -->
    <div class="col-md-4">

        <div class="chart-box">

            <h6 class="fw-bold">
                FCR
            </h6>

            <div class="chart-value">
                <?= number_format($fcr,2) ?>
            </div>

            <div class="trend-up">
                ▲ Feed Conversion Ratio
            </div>

            <small class="text-muted">

                <?= date('d F Y', strtotime($tanggal_awal)); ?>

            </small>

            <svg class="graph" viewBox="0 0 300 80">

                <polyline
                    fill="none"
                    stroke="#0d6efd"
                    stroke-width="4"
                    points="0,40 50,25 100,35 150,28 200,18 250,45 300,30"
                />

            </svg>

        </div>

    </div>

</div>

        <!-- KEUANGAN -->
        <h5 class="section-title">
            Keuangan
        </h5>

        <div class="row g-4">

            <!-- MASUK -->
            <div class="col-md-3">

                <div class="footer-card">

                    <div class="text-muted mb-2">
                        Arus Kas Masuk
                    </div>

                    <div class="footer-value text-success">
                        Rp <?= number_format($totalMasuk) ?>
                    </div>

                </div>

            </div>

            <!-- KELUAR -->
            <div class="col-md-3">

                <div class="footer-card">

                    <div class="text-muted mb-2">
                        Arus Kas Keluar
                    </div>

                    <div class="footer-value text-danger">
                        Rp <?= number_format($totalKeluar) ?>
                    </div>

                </div>

            </div>

            <!-- SALDO -->
            <div class="col-md-3">

                <div class="footer-card">

                    <div class="text-muted mb-2">
                        Saldo Final
                    </div>

                    <div class="footer-value text-primary">
                        Rp <?= number_format($saldo) ?>
                    </div>

                </div>

            </div>

            <!-- STOCK -->
            <div class="col-md-3">

                <div class="footer-card">

                    <div class="text-muted mb-2">
                        Stock Pakan
                    </div>

                    <div class="footer-value text-warning">
                        <?= number_format($totalStock) ?> kg
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>