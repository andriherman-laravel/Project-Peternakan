<?php
include '../config/koneksi.php';

/*
========================================
FILTER
========================================
*/

$filter = $_GET['filter'] ?? 'bulanan';

/*
========================================
PAGINATION & VIEW
========================================
*/

$limit = $_GET['limit'] ?? 10;

$page = $_GET['page'] ?? 1;

$start = ($page - 1) * $limit;

$where = "";

if($filter == 'harian'){

    $where = "WHERE produksi.tanggal = CURDATE()";

}elseif($filter == 'bulanan'){

    $where = "WHERE MONTH(produksi.tanggal)=MONTH(CURDATE())
              AND YEAR(produksi.tanggal)=YEAR(CURDATE())";

}elseif($filter == 'tahunan'){

    $where = "WHERE YEAR(produksi.tanggal)=YEAR(CURDATE())";
}

/*
========================================
TOTAL DATA
========================================
*/

$qTotal = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total
FROM produksi
$where
"));

$totalData = $qTotal['total'];

$totalPage = ceil($totalData / $limit);

/*
========================================
DATA FCR
========================================
*/

$data = mysqli_query($conn,"
SELECT
    produksi.*,
    kandang.nama_kandang

FROM produksi

LEFT JOIN kandang
ON produksi.id_kandang = kandang.id

$where

ORDER BY produksi.tanggal DESC

LIMIT $start,$limit
");

/*
========================================
SUMMARY
========================================
*/

$qSummary = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT
    SUM(jumlah_telur) as total_telur,
    SUM(pemakaian_pakan) as total_pakan

FROM produksi

$where
"));

$totalTelur = $qSummary['total_telur'] ?? 0;

$totalPakan = $qSummary['total_pakan'] ?? 0;

/*
========================================
FCR
Rumus:
Pakan (kg) / Berat Telur (kg)

Asumsi:
1 telur = 0.06 kg
========================================
*/

$totalBeratTelur = $totalTelur * 0.06;

$fcr = 0;

if($totalBeratTelur > 0){

    $fcr = $totalPakan / $totalBeratTelur;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Performa FCR</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.container-box{
    padding:30px;
}

.card-custom{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 3px 12px rgba(0,0,0,0.05);
}

.summary-box{
    background:linear-gradient(135deg,#0d6efd,#4dabf7);
    color:white;
    border-radius:20px;
    padding:30px;
    margin-bottom:25px;
}

.summary-value{
    font-size:50px;
    font-weight:bold;
}

.table{
    margin-top:20px;
}

.badge-status{
    padding:8px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.good{
    background:#d1e7dd;
    color:#0f5132;
}

.medium{
    background:#fff3cd;
    color:#664d03;
}

.bad{
    background:#f8d7da;
    color:#842029;
}

.filter-box{
    width:200px;
}

.view-box{
    width:120px;
}

.progress{
    height:10px;
    border-radius:20px;
}

.pagination{
    margin-top:25px;
    justify-content:center;
}

.pagination .page-link{
    border-radius:10px;
    margin:0 3px;
    color:#0d6efd;
    font-weight:bold;
}

.pagination .active .page-link{
    background:#0d6efd;
    border-color:#0d6efd;
    color:white;
}

.table-hover tbody tr:hover{
    background:#eef5ff;
}

</style>

</head>

<body>

<div class="container-fluid container-box">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h2 class="fw-bold">
                🥚 Feed Conversion Ratio (FCR)
            </h2>

            <small class="text-muted">
                Monitoring efisiensi penggunaan pakan
            </small>

        </div>

        <form method="GET">

            <div class="d-flex gap-2 flex-wrap">

                <select name="filter"
                        class="form-select filter-box">

                    <option value="harian"
                    <?= $filter=='harian' ? 'selected' : '' ?>>
                    Harian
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

                <select name="limit"
                        class="form-select view-box">

                    <option value="10"
                    <?= $limit == 10 ? 'selected' : '' ?>>
                    View 10
                    </option>

                    <option value="20"
                    <?= $limit == 20 ? 'selected' : '' ?>>
                    View 20
                    </option>

                    <option value="50"
                    <?= $limit == 50 ? 'selected' : '' ?>>
                    View 50
                    </option>

                    <option value="100"
                    <?= $limit == 100 ? 'selected' : '' ?>>
                    View 100
                    </option>

                </select>

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-funnel-fill"></i>
                    Terapkan

                </button>

            </div>

        </form>

    </div>

    <!-- SUMMARY -->

    <div class="summary-box">

        <div class="row align-items-center">

            <div class="col-md-8">

                <small>Nilai FCR</small>

                <div class="summary-value">
                    <?= number_format($fcr,2) ?>
                </div>

                <?php if($fcr <= 2.0){ ?>

                    <div>
                        ✅ Sangat Efisien
                    </div>

                <?php }elseif($fcr <= 2.5){ ?>

                    <div>
                        ⚠ Cukup Efisien
                    </div>

                <?php }else{ ?>

                    <div>
                        ❌ Boros Pakan
                    </div>

                <?php } ?>

            </div>

            <div class="col-md-4 text-end">

                <i class="bi bi-box-seam-fill"
                   style="font-size:90px;opacity:0.2;"></i>

            </div>

        </div>

    </div>

    <!-- TABLE -->

    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <h5 class="fw-bold">
                Analisis FCR Produksi
            </h5>

            <div class="text-muted">

                Total Data:
                <strong><?= number_format($totalData) ?></strong>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-primary">

                    <tr>

                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kandang</th>
                        <th>Total Telur</th>
                        <th>Pakan (Kg)</th>
                        <th>Berat Telur (Kg)</th>
                        <th>FCR</th>
                        <th>Status</th>
                        <th>Progress</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = $start + 1;

                while($row = mysqli_fetch_assoc($data)){

                    $telur = $row['jumlah_telur'];

                    $pakan = $row['pemakaian_pakan'];

                    /*
                    ========================================
                    BERAT TELUR
                    1 telur = 0.06 kg
                    ========================================
                    */

                    $beratTelur = $telur * 0.06;

                    /*
                    ========================================
                    HITUNG FCR
                    ========================================
                    */

                    $fcrRow = 0;

                    if($beratTelur > 0){

                        $fcrRow = $pakan / $beratTelur;
                    }

                    /*
                    ========================================
                    STATUS FCR
                    ========================================
                    */

                    if($fcrRow <= 2.0){

                        $status = "Efisien";

                        $class = "good";

                    }elseif($fcrRow <= 2.5){

                        $status = "Sedang";

                        $class = "medium";

                    }else{

                        $status = "Boros";

                        $class = "bad";
                    }

                    /*
                    ========================================
                    PROGRESS BAR
                    ========================================
                    */

                    $progress = 100 - ($fcrRow * 20);

                    if($progress < 5){

                        $progress = 5;
                    }
                ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>
                            <?= date('d-m-Y',
                            strtotime($row['tanggal'])) ?>
                        </td>

                        <td>
                            <?= $row['nama_kandang'] ?>
                        </td>

                        <td>
                            <strong>
                                <?= number_format($telur) ?>
                            </strong>
                            Butir
                        </td>

                        <td>
                            <?= number_format($pakan,2) ?>
                            Kg
                        </td>

                        <td>
                            <?= number_format($beratTelur,2) ?>
                            Kg
                        </td>

                        <td>

                            <strong>

                                <?= number_format($fcrRow,2) ?>

                            </strong>

                        </td>

                        <td>

                            <span class="badge-status <?= $class ?>">

                                <?= $status ?>

                            </span>

                        </td>

                        <td width="220">

                            <div class="progress">

                                <div class="progress-bar bg-primary"
                                     style="width:<?= $progress ?>%">

                                </div>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->

        <nav>

            <ul class="pagination">

            <?php for($i=1; $i<=$totalPage; $i++){ ?>

                <li class="page-item
                <?= ($page == $i) ? 'active' : '' ?>">

                    <a class="page-link"

                       href="?page=<?= $i ?>
                       &limit=<?= $limit ?>
                       &filter=<?= $filter ?>">

                       <?= $i ?>

                    </a>

                </li>

            <?php } ?>

            </ul>

        </nav>

    </div>

</div>

</body>
</html>