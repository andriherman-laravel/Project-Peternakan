<?php
include '../config/koneksi.php';

/*
========================================
FILTER
========================================
*/

$filter = $_GET['filter'] ?? 'harian';

$where = "";
$jumlahHari = 1;
$labelFilter = "Hari Ini";

if($filter == 'harian'){

    $where = "
    WHERE tanggal = CURDATE()
    ";

    $jumlahHari = 1;
    $labelFilter = "Hari Ini";

}elseif($filter == 'mingguan'){

    $where = "
    WHERE YEARWEEK(tanggal,1)=YEARWEEK(CURDATE(),1)
    ";

    $jumlahHari = 7;
    $labelFilter = "Minggu Ini";

}elseif($filter == 'bulanan'){

    $where = "
    WHERE MONTH(tanggal)=MONTH(CURDATE())
    AND YEAR(tanggal)=YEAR(CURDATE())
    ";

    $jumlahHari = date('t');
    $labelFilter = "Bulan Ini";

}elseif($filter == 'tahunan'){

    $where = "
    WHERE YEAR(tanggal)=YEAR(CURDATE())
    ";

    $jumlahHari = 365;
    $labelFilter = "Tahun Ini";

}

/*
========================================
RUMUS DCR
DCR = Total Pakan / (Rata Ayam × Hari) × 1000
hasil = gram / ekor / hari
========================================
*/

$query = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT

    SUM(pemakaian_pakan) as total_pakan,
    AVG(jumlah_ayam_aktif) as rata_ayam,
    SUM(jumlah_telur) as total_telur

FROM produksi

$where
"));

$totalPakan = $query['total_pakan'] ?? 0;
$rataAyam   = $query['rata_ayam'] ?? 0;
$totalTelur = $query['total_telur'] ?? 0;

/*
========================================
HITUNG DCR
========================================
*/

$dcr = 0;

if($rataAyam > 0 && $jumlahHari > 0){

    $dcr =
    ($totalPakan / ($rataAyam * $jumlahHari)) * 1000;

}

/*
========================================
AVERAGE PAKAN
========================================
*/

$averagePakan = 0;

if($jumlahHari > 0){

    $averagePakan = $totalPakan / $jumlahHari;

}

/*
========================================
STATUS DCR
========================================
*/

$statusDcr = "";
$warnaStatus = "";

if($dcr <= 110){

    $statusDcr = "Efisien";
    $warnaStatus = "success";

}elseif($dcr <= 125){

    $statusDcr = "Normal";
    $warnaStatus = "warning";

}else{

    $statusDcr = "Boros";
    $warnaStatus = "danger";

}

/*
========================================
GRAFIK DCR
========================================
*/

$label = [];
$dataDCR = [];

$queryGrafik = mysqli_query($conn,"
SELECT

    DAY(tanggal) as hari,

    SUM(pemakaian_pakan) as total_pakan,
    AVG(jumlah_ayam_aktif) as rata_ayam

FROM produksi

WHERE MONTH(tanggal)=MONTH(CURDATE())
AND YEAR(tanggal)=YEAR(CURDATE())

GROUP BY DAY(tanggal)

ORDER BY DAY(tanggal) ASC
");

$grafik = [];

while($g = mysqli_fetch_assoc($queryGrafik)){

    $nilaiDcr = 0;

    if($g['rata_ayam'] > 0){

        $nilaiDcr =
        ($g['total_pakan'] / $g['rata_ayam']) * 1000;

    }

    $grafik[$g['hari']] = round($nilaiDcr,2);

}

$jumlahHariBulan = date('t');

for($i=1; $i <= $jumlahHariBulan; $i++){

    $label[] = $i;

    $dataDCR[] = $grafik[$i] ?? 0;

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>DCR Farm</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<!-- ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet">

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:'Poppins',sans-serif;
}

.card-box{
    background:white;
    border-radius:22px;
    padding:25px;
    box-shadow:0 4px 15px rgba(0,0,0,0.06);
}

.title{
    font-weight:700;
}

.sub{
    color:#6c757d;
}

.dcr-value{
    font-size:60px;
    font-weight:700;
    color:#198754;
    line-height:1;
}

.info-box{
    border-radius:20px;
    padding:22px;
    color:white;
    height:100%;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.bg-blue{
    background:linear-gradient(135deg,#0d6efd,#0dcaf0);
}

.bg-red{
    background:linear-gradient(135deg,#dc3545,#ff6b6b);
}

.bg-orange{
    background:linear-gradient(135deg,#fd7e14,#ffc107);
}

.bg-green{
    background:linear-gradient(135deg,#198754,#20c997);
}

.info-title{
    font-size:14px;
    opacity:0.9;
}

.info-value{
    font-size:30px;
    font-weight:700;
    margin-top:10px;
}

.filter-box{
    min-width:200px;
}

.chart-container{
    position:relative;
    height:350px;
}

.badge-status{
    font-size:15px;
    padding:10px 16px;
    border-radius:14px;
}

</style>

</head>

<body>

<div class="container py-5">

    <!-- HEADER -->
    <div class="d-flex
                justify-content-between
                align-items-center
                flex-wrap
                gap-3
                mb-4">

        <div>

            <h2 class="title mb-1">

                <i class="bi bi-speedometer2"></i>
                Dashboard DCR Farm

            </h2>

            <div class="sub">

                Daily Consumption Rate Monitoring

            </div>

        </div>

        <!-- FILTER -->
        <form method="GET">

            <select name="filter"
                    class="form-select filter-box"
                    onchange="this.form.submit()">

                <option value="harian"
                    <?= $filter=='harian' ? 'selected' : '' ?>>

                    Hari Ini

                </option>

                <option value="mingguan"
                    <?= $filter=='mingguan' ? 'selected' : '' ?>>

                    Mingguan

                </option>

                <option value="bulanan"
                    <?= $filter=='bulanan' ? 'selected' : '' ?>>

                    Bulanan

                </option>

                <option value="tahunan"
                    <?= $filter=='tahunan' ? 'selected' : '' ?>>

                    Tahunan

                </option>

            </select>

        </form>

    </div>

    <!-- ROW -->
    <div class="row g-4 mb-4">

        <!-- DCR -->
        <div class="col-md-4">

            <div class="card-box text-center h-100">

                <div class="mb-3">

                    <i class="bi bi-speedometer2"
                       style="font-size:55px;color:#198754"></i>

                </div>

                <div class="sub">

                    DCR <?= $labelFilter ?>

                </div>

                <div class="dcr-value mt-2">

                    <?= number_format($dcr,2) ?>

                </div>

                <div class="sub mt-2">

                    gram / ekor / hari

                </div>

            </div>

        </div>

        <!-- STATUS -->
        <div class="col-md-4">

            <div class="info-box bg-red d-flex flex-column justify-content-center">

                <div class="info-title">

                    Status DCR

                </div>

                <div class="info-value">

                    <?= $statusDcr ?>

                </div>

                <div class="mt-3">

                    <?php if($statusDcr == 'Efisien'){ ?>

                        <span class="badge bg-success badge-status">
                            Konsumsi Pakan Hemat
                        </span>

                    <?php }elseif($statusDcr == 'Normal'){ ?>

                        <span class="badge bg-warning text-dark badge-status">
                            Konsumsi Pakan Stabil
                        </span>

                    <?php }else{ ?>

                        <span class="badge bg-danger badge-status">
                            Konsumsi Pakan Tinggi
                        </span>

                    <?php } ?>

                </div>

            </div>

        </div>

        <!-- TOTAL PAKAN -->
        <div class="col-md-4">

            <div class="info-box bg-blue">

                <div class="info-title">

                    Total Pakan

                </div>

                <div class="info-value">

                    <?= number_format($totalPakan,2) ?> Kg

                </div>

                <hr>

                <div class="info-title">

                    Average Pakan

                </div>

                <div class="info-value"
                     style="font-size:24px;">

                    <?= number_format($averagePakan,2) ?> Kg

                </div>

            </div>

        </div>

    </div>

    <!-- DETAIL -->
    <div class="row g-4 mb-4">

        <!-- RATA AYAM -->
        <div class="col-md-6">

            <div class="info-box bg-orange">

                <div class="info-title">

                    Rata-rata Ayam Aktif

                </div>

                <div class="info-value">

                    <?= number_format($rataAyam) ?> Ekor

                </div>

            </div>

        </div>

        <!-- TOTAL TELUR -->
        <div class="col-md-6">

            <div class="info-box bg-green">

                <div class="info-title">

                    Total Telur

                </div>

                <div class="info-value">

                    <?= number_format($totalTelur) ?> Butir

                </div>

            </div>

        </div>

    </div>

    <!-- GRAFIK -->
    <div class="card-box">

        <div class="d-flex
                    justify-content-between
                    align-items-center
                    mb-4">

            <div>

                <h5 class="fw-bold mb-1">

                    Grafik DCR Bulanan

                </h5>

                <div class="sub">

                    Monitoring konsumsi pakan ayam

                </div>

            </div>

        </div>

        <div class="chart-container">

            <canvas id="chartDcr"></canvas>

        </div>

    </div>

</div>

<script>

const ctx =
document.getElementById('chartDcr');

new Chart(ctx,{

    type:'line',

    data:{

        labels:
        <?= json_encode($label) ?>,

        datasets:[{

            label:'DCR (gram/ekor/hari)',

            data:
            <?= json_encode($dataDCR) ?>,

            borderColor:'#198754',

            backgroundColor:'rgba(25,135,84,0.1)',

            tension:0.4,

            fill:true,

            borderWidth:3,

            pointRadius:4,

            pointBackgroundColor:'#198754'

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false,

        plugins:{

            legend:{
                display:true
            }

        },

        scales:{

            y:{
                beginAtZero:true
            }

        }

    }

});

</script>

</body>
</html>