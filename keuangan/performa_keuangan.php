<?php
session_start();
include '../config/koneksi.php';

/*
========================================
FILTER
========================================
*/

$filter = $_GET['filter'] ?? 'bulanan';

$where = "";
$group = "";
$label = "";

/*
========================================
FILTER HARIAN
========================================
*/
if($filter == 'harian'){

    $where = "WHERE DATE(tanggal) = CURDATE()";

    $group = "
    GROUP BY DATE(tanggal)
    ";

    $label = "Hari Ini";
}

/*
========================================
FILTER BULANAN
========================================
*/
elseif($filter == 'bulanan'){

    $where = "
    WHERE MONTH(tanggal)=MONTH(CURDATE())
    AND YEAR(tanggal)=YEAR(CURDATE())
    ";

    $group = "
    GROUP BY DATE(tanggal)
    ";

    $label = "Bulan Ini";
}

/*
========================================
FILTER TAHUNAN
========================================
*/
else{

    $where = "
    WHERE YEAR(tanggal)=YEAR(CURDATE())
    ";

    $group = "
    GROUP BY MONTH(tanggal)
    ";

    $label = "Tahun Ini";
}

/*
========================================
TOTAL KEUANGAN
========================================
*/

$masuk = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(total_nominal) as total_masuk
    FROM keuangan
    WHERE arus_kas='Masuk'
"));

$keluar = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(total_nominal) as total_keluar
    FROM keuangan
    WHERE arus_kas='Keluar'
"));

$totalMasuk  = $masuk['total_masuk'] ?? 0;
$totalKeluar = $keluar['total_keluar'] ?? 0;
$labaBersih  = $totalMasuk - $totalKeluar;

/*
========================================
TRANSAKSI TERBARU
========================================
*/
$transaksi = mysqli_query($conn,"
    SELECT *
    FROM keuangan
    ORDER BY id DESC
    LIMIT 10
");

/*
========================================
DATA GRAFIK
========================================
*/
$grafik = mysqli_query($conn,"
    SELECT

    tanggal,

    SUM(
        CASE
            WHEN arus_kas='Masuk'
            THEN total_nominal
            ELSE 0
        END
    ) as pemasukan,

    SUM(
        CASE
            WHEN arus_kas='Keluar'
            THEN total_nominal
            ELSE 0
        END
    ) as pengeluaran

    FROM keuangan

    $where

    $group

    ORDER BY tanggal ASC
");

$labels = [];
$masukData = [];
$keluarData = [];

while($g = mysqli_fetch_assoc($grafik)){

    /*
    ========================================
    LABEL HARIAN
    ========================================
    */
    if($filter == 'harian'){

        $labels[] = date('d M', strtotime($g['tanggal']));
    }

    /*
    ========================================
    LABEL BULANAN
    ========================================
    */
    elseif($filter == 'bulanan'){

        $labels[] = date('d M', strtotime($g['tanggal']));
    }

    /*
    ========================================
    LABEL TAHUNAN
    ========================================
    */
    else{

        $labels[] = date('M', strtotime($g['tanggal']));
    }

    $masukData[] = $g['pemasukan'];
    $keluarData[] = $g['pengeluaran'];
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Performa Keuangan</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    font-family: 'Poppins', sans-serif;
}

body{
    background: #f4f6f9;
}

.wrapper{
    padding: 40px;
}

.page-title{
    font-size: 32px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 25px;
}

.card-custom{
    border: none;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
    margin-bottom: 30px;
    background: white;
}

.card-body-custom{
    padding: 25px;
}

.summary-box{
    border-radius: 20px;
    padding: 25px;
    color: white;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}

.summary-box::before{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    background: rgba(255,255,255,0.15);
    border-radius:50%;
    top:-30px;
    right:-30px;
}

.summary-title{
    font-size: 14px;
    opacity: 0.9;
}

.summary-value{
    font-size: 30px;
    font-weight: 700;
    margin-top: 10px;
}

.bg-masuk{
    background: linear-gradient(135deg,#198754,#20c997);
}

.bg-keluar{
    background: linear-gradient(135deg,#dc3545,#fd7e14);
}

.bg-laba{
    background: linear-gradient(135deg,#0d6efd,#0dcaf0);
}

.filter-btn{
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 600;
    text-decoration: none;
    margin-right: 10px;
}

.active-filter{
    background: #0d6efd;
    color: white !important;
}

.chart-container{
    position: relative;
    height: 420px;
}

.table thead{
    background: #0d6efd;
    color: white;
}

.table thead th{
    border: none;
    padding: 14px;
}

.table tbody td{
    padding: 14px;
    vertical-align: middle;
}

.badge-masuk{
    background: #198754;
    color: white;
    padding: 8px 14px;
    border-radius: 50px;
    font-size: 12px;
}

.badge-keluar{
    background: #dc3545;
    color: white;
    padding: 8px 14px;
    border-radius: 50px;
    font-size: 12px;
}

.btn-custom{
    border-radius: 12px;
    padding: 10px 20px;
    font-weight: 600;
}

@media(max-width:768px){

    .wrapper{
        padding: 20px;
    }

    .page-title{
        font-size: 25px;
    }

}

</style>

</head>

<body>

<div class="wrapper">

    <h1 class="page-title">
        📈 Performa Keuangan
    </h1>

    <!-- Dashboard -->
    <div class="mb-4">

        <a href="../dashboard/index.php" class="btn btn-dark btn-custom">
            ← Kembali ke Dashboard
        </a>

    </div>

    <!-- SUMMARY -->
    <div class="row">

        <div class="col-md-4">

            <div class="summary-box bg-masuk">

                <div class="summary-title">
                    Total Pemasukan
                </div>

                <div class="summary-value">
                    Rp <?= number_format($totalMasuk); ?>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="summary-box bg-keluar">

                <div class="summary-title">
                    Total Pengeluaran
                </div>

                <div class="summary-value">
                    Rp <?= number_format($totalKeluar); ?>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="summary-box bg-laba">

                <div class="summary-title">
                    Laba Bersih
                </div>

                <div class="summary-value">
                    Rp <?= number_format($labaBersih); ?>
                </div>

            </div>

        </div>

    </div>

    <!-- FILTER -->
    <div class="mb-4">

        <a 
            href="?filter=harian"
            class="btn btn-light filter-btn <?= $filter=='harian' ? 'active-filter' : ''; ?>"
        >
            Harian
        </a>

        <a 
            href="?filter=bulanan"
            class="btn btn-light filter-btn <?= $filter=='bulanan' ? 'active-filter' : ''; ?>"
        >
            Bulanan
        </a>

        <a 
            href="?filter=tahunan"
            class="btn btn-light filter-btn <?= $filter=='tahunan' ? 'active-filter' : ''; ?>"
        >
            Tahunan
        </a>

    </div>

    <!-- GRAFIK -->
    <div class="card-custom">

        <div class="card-body-custom">

            <h4 class="mb-4">
                Grafik Keuangan <?= $label; ?>
            </h4>

            <div class="chart-container">

                <canvas id="grafikKeuangan"></canvas>

            </div>

        </div>

    </div>

    <!-- TRANSAKSI -->
    <div class="card-custom">

        <div class="card-body-custom">

            <h4 class="mb-4">
                Transaksi Terbaru
            </h4>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Arus Kas</th>
                            <th>Kategori</th>
                            <th>Total</th>
                            <th>Keterangan</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        while($row = mysqli_fetch_assoc($transaksi)){
                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                            </td>

                            <td>

                                <?php if($row['arus_kas']=='Masuk'){ ?>

                                    <span class="badge-masuk">
                                        Masuk
                                    </span>

                                <?php } else { ?>

                                    <span class="badge-keluar">
                                        Keluar
                                    </span>

                                <?php } ?>

                            </td>

                            <td><?= $row['kategori']; ?></td>

                            <td>
                                <strong>
                                    Rp <?= number_format($row['total_nominal']); ?>
                                </strong>
                            </td>

                            <td><?= $row['keterangan']; ?></td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('grafikKeuangan').getContext('2d');

/*
========================================
GRADIENT
========================================
*/

const gradientMasuk = ctx.createLinearGradient(0,0,0,400);

gradientMasuk.addColorStop(0,'rgba(25,135,84,0.9)');
gradientMasuk.addColorStop(1,'rgba(25,135,84,0.05)');

const gradientKeluar = ctx.createLinearGradient(0,0,0,400);

gradientKeluar.addColorStop(0,'rgba(220,53,69,0.9)');
gradientKeluar.addColorStop(1,'rgba(220,53,69,0.05)');

/*
========================================
CHART
========================================
*/

new Chart(ctx, {

    type: 'line',

    data: {

        labels: <?= json_encode($labels); ?>,

        datasets: [

            {
                label: 'Pemasukan',

                data: <?= json_encode($masukData); ?>,

                borderColor: '#198754',

                backgroundColor: gradientMasuk,

                fill: true,

                tension: 0.4,

                pointRadius: 5,

                pointHoverRadius: 8,

                pointBackgroundColor: '#198754',

                borderWidth: 3

            },

            {
                label: 'Pengeluaran',

                data: <?= json_encode($keluarData); ?>,

                borderColor: '#dc3545',

                backgroundColor: gradientKeluar,

                fill: true,

                tension: 0.4,

                pointRadius: 5,

                pointHoverRadius: 8,

                pointBackgroundColor: '#dc3545',

                borderWidth: 3

            }

        ]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        interaction: {

            mode: 'index',
            intersect: false

        },

        plugins: {

            legend: {

                position: 'top',

                labels: {

                    usePointStyle: true,
                    padding: 20

                }

            },

            tooltip: {

                backgroundColor: '#fff',

                titleColor: '#111',

                bodyColor: '#444',

                borderColor: '#ddd',

                borderWidth: 1,

                padding: 12,

                callbacks: {

                    label: function(context){

                        return context.dataset.label +
                        ': Rp ' +
                        new Intl.NumberFormat('id-ID').format(context.raw);

                    }

                }

            }

        },

        scales: {

            y: {

                beginAtZero: true,

                grid: {
                    color: 'rgba(0,0,0,0.05)'
                },

                ticks: {

                    callback: function(value){

                        return 'Rp ' +
                        new Intl.NumberFormat('id-ID').format(value);

                    }

                }

            },

            x: {

                grid: {
                    display: false
                }

            }

        }

    }

});

</script>

<script>

const ctx = document.getElementById('grafikKeuangan').getContext('2d');

/*
========================================
GRADIENT MODERN
========================================
*/
const gradientMasuk = ctx.createLinearGradient(0, 0, 0, 400);
gradientMasuk.addColorStop(0, 'rgba(25, 135, 84, 0.35)');
gradientMasuk.addColorStop(1, 'rgba(25, 135, 84, 0)');

const gradientKeluar = ctx.createLinearGradient(0, 0, 0, 400);
gradientKeluar.addColorStop(0, 'rgba(220, 53, 69, 0.35)');
gradientKeluar.addColorStop(1, 'rgba(220, 53, 69, 0)');

/*
========================================
LINE CHART NAIK TURUN
========================================
*/
new Chart(ctx, {

    type: 'line',

    data: {

        labels: <?= json_encode($labels); ?>,

        datasets: [

            {
                label: 'Pemasukan',

                data: <?= json_encode($masukData); ?>,

                borderColor: '#198754',

                backgroundColor: gradientMasuk,

                fill: true,

                tension: 0.5, // <-- bikin garis naik turun smooth

                pointRadius: 4,
                pointHoverRadius: 7,

                pointBackgroundColor: '#198754',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,

                borderWidth: 3

            },

            {
                label: 'Pengeluaran',

                data: <?= json_encode($keluarData); ?>,

                borderColor: '#dc3545',

                backgroundColor: gradientKeluar,

                fill: true,

                tension: 0.5, // <-- naik turun smooth

                pointRadius: 4,
                pointHoverRadius: 7,

                pointBackgroundColor: '#dc3545',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,

                borderWidth: 3

            }

        ]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        interaction: {
            mode: 'index',
            intersect: false
        },

        plugins: {

            legend: {
                position: 'top',
                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    padding: 20,
                    font: {
                        size: 13,
                        weight: '600'
                    }
                }
            },

            tooltip: {

                backgroundColor: '#fff',
                titleColor: '#111',
                bodyColor: '#333',
                borderColor: '#ddd',
                borderWidth: 1,
                padding: 12,

                callbacks: {

                    label: function(context){

                        return context.dataset.label + ': Rp ' +
                        new Intl.NumberFormat('id-ID').format(context.raw);

                    }

                }

            }

        },

        scales: {

            y: {

                beginAtZero: true,

                grid: {
                    color: 'rgba(0,0,0,0.05)'
                },

                ticks: {

                    callback: function(value){

                        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);

                    }

                }

            },

            x: {

                grid: {
                    display: false
                }

            }

        }

    }

});

</script>

</body>
</html>