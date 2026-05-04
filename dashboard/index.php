<?php
session_start();
include '../config/koneksi.php';

// ================= FILTER =================
$filter = $_GET['filter'] ?? 'harian';
$id_kandang = $_GET['kandang'] ?? '';

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$bulan   = $_GET['bulan'] ?? date('Y-m');
$tahun   = $_GET['tahun'] ?? date('Y');

if($filter == 'harian'){
  $whereTanggal = "DATE(tanggal) = '$tanggal'";
  $group = "HOUR(tanggal)";
} elseif($filter == 'bulanan'){
  $bln = explode('-', $bulan);
  $whereTanggal = "MONTH(tanggal)='{$bln[1]}' AND YEAR(tanggal)='{$bln[0]}'";
  $group = "DAY(tanggal)";
} else {
  $whereTanggal = "YEAR(tanggal)='$tahun'";
  $group = "MONTH(tanggal)";
}

$whereKandang = $id_kandang ? "AND produksi.id_kandang='$id_kandang'" : "";

// ================= FUNCTION =================
function getData($conn, $query){
  $result = mysqli_query($conn, $query);
  if(!$result){
    die("SQL ERROR: " . mysqli_error($conn));
  }
  return mysqli_fetch_assoc($result);
}

// ================= KPI =================
$populasi = getData($conn,"SELECT COUNT(*) t FROM ternak");
$stok = getData($conn,"SELECT SUM(stok) t FROM pakan");

$produksi = getData($conn,"
SELECT 
  SUM(jumlah_telur) as total_telur,
  SUM(jumlah_telur * harga) as total_uang
FROM produksi 
WHERE $whereTanggal $whereKandang
");

$mati = getData($conn,"SELECT COUNT(*) t FROM ternak WHERE status='mati'");

$jumlah_telur = $produksi['total_telur'] ?? 0;
$total_uang   = $produksi['total_uang'] ?? 0;

$hdp = $jumlah_telur / max(($populasi['t'] ?? 1),1) * 100;
$mortalitas = ($mati['t'] ?? 0) / max(($populasi['t'] ?? 1),1) * 100;

// ================= CHART LINE =================
$periode_arr = [];
$total_arr = [];

$q = mysqli_query($conn,"
SELECT $group as periode, SUM(jumlah_telur) as total
FROM produksi
WHERE $whereTanggal $whereKandang
GROUP BY $group
");

while($d = mysqli_fetch_assoc($q)){
  $periode_arr[] = $d['periode'];
  $total_arr[] = $d['total'];
}

// ================= CHART PIE =================
$kandang_arr = [];
$produksi_kandang = [];

$q2 = mysqli_query($conn,"
SELECT kandang.nama_kandang, SUM(produksi.jumlah_telur) as total
FROM produksi
JOIN kandang ON produksi.id_kandang = kandang.id
WHERE $whereTanggal $whereKandang
GROUP BY kandang.id
");

while($d = mysqli_fetch_assoc($q2)){
  $kandang_arr[] = $d['nama_kandang'];
  $produksi_kandang[] = $d['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Farm Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { background: linear-gradient(to bottom, #c8c26a, #f4f6f9); }

.header {
  background: linear-gradient(to right, #198754, #20c997);
  color: white;
  padding: 15px;
  border-radius: 10px;
}

.sidebar {
  width: 230px;
  height: 100vh;
  position: fixed;
  background: #198754;
  color: white;
  padding: 15px;
}

.sidebar a {
  display: block;
  color: white;
  padding: 10px;
  text-decoration: none;
  border-radius: 6px;
}

.sidebar a:hover { background: rgba(255,255,255,0.2); }

.content {
  margin-left: 240px;
  padding: 20px;
}

.card {
  border: none;
  border-radius: 15px;
}

.kpi {
  border-left: 5px solid;
}

.chart-box {
  height: 280px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h5>🐔 Smart Farm</h5>
<hr>
<a href="index.php">Dashboard</a>
<a href="../pegawai/index.php">Pegawai</a>
<a href="../kandang/index.php">Kandang</a>
<a href="../produksi/index.php">Produksi</a>
<a href="../keuangan/index.php">Keuangan</a>
<a href="../manajemen_pakan/index.php">Master Pakan</a>
<a href="../manajemen_pakan/pembelian.php">Pembelian</a>
<a href="../manajemen_pakan/penggunaan_pakan.php">Penggunaan</a>
<a href="../manajemen_pakan/rencana_pakan.php">Rencana Pakan</a>
</div>

<!-- CONTENT -->
<div class="content">

<div class="header d-flex justify-content-between">
<h5>Dashboard</h5>
<div><?= $_SESSION['nama'] ?? 'User' ?></div>
</div>

<br>

<!-- FILTER -->
<form method="GET" class="mb-3 d-flex flex-wrap gap-2">

<select name="filter" id="filter" class="form-select w-auto" onchange="ubahFilter()">
  <option value="harian" <?= $filter=='harian'?'selected':'' ?>>Harian</option>
  <option value="bulanan" <?= $filter=='bulanan'?'selected':'' ?>>Bulanan</option>
  <option value="tahunan" <?= $filter=='tahunan'?'selected':'' ?>>Tahunan</option>
</select>

<input type="date" name="tanggal" id="tanggal"
class="form-control w-auto"
value="<?= $tanggal ?>">

<input type="month" name="bulan" id="bulan"
class="form-control w-auto"
value="<?= $bulan ?>">

<input type="number" name="tahun" id="tahun"
class="form-control w-auto"
value="<?= $tahun ?>">

<select name="kandang" class="form-select w-auto">
  <option value="">Semua Kandang</option>
  <?php
  $k = mysqli_query($conn,"SELECT * FROM kandang");
  while($row = mysqli_fetch_assoc($k)){
  ?>
    <option value="<?= $row['id'] ?>" <?= $id_kandang==$row['id']?'selected':'' ?>>
      <?= $row['nama_kandang'] ?>
    </option>
  <?php } ?>
</select>

<button class="btn btn-success">Filter</button>

</form>

<!-- KPI -->
<div class="row g-4">

<div class="col-md-3">
<div class="card p-3 kpi" style="border-color:#2196f3">
Populasi
<h3><?= $populasi['t'] ?? 0 ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 kpi" style="border-color:#4caf50">
Stok Pakan
<h3><?=number_format ($stok['t'] ?? 0) ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 kpi" style="border-color:#03a9f4">
Produksi
<h3><?= number_format($jumlah_telur) ?></h3>
<small>Butir</small>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 kpi" style="border-color:#673ab7">
Nilai Produksi
<h3>Rp <?= number_format($total_uang) ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 kpi" style="border-color:#00bcd4">
HDP
<h3><?= number_format($hdp,2) ?>%</h3>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 kpi" style="border-color:#f44336">
Mortalitas
<h3><?= number_format($mortalitas,2) ?>%</h3>
</div>
</div>

</div>

<br>

<!-- CHART -->
<div class="row">

<div class="col-md-6">
<div class="card p-3">
<h6>Distribusi Produksi</h6>
<div class="chart-box">
<canvas id="pieChart"></canvas>
</div>
</div>
</div>

<div class="col-md-6">
<div class="card p-3">
<h6>Trend Produksi</h6>
<div class="chart-box">
<canvas id="lineChart"></canvas>
</div>
</div>
</div>

</div>

</div>

<script>

// FILTER UI
function ubahFilter(){
  let f = document.getElementById('filter').value;

  document.getElementById('tanggal').style.display = 'none';
  document.getElementById('bulan').style.display = 'none';
  document.getElementById('tahun').style.display = 'none';

  if(f === 'harian'){
    document.getElementById('tanggal').style.display = 'block';
  } else if(f === 'bulanan'){
    document.getElementById('bulan').style.display = 'block';
  } else {
    document.getElementById('tahun').style.display = 'block';
  }
}
ubahFilter();

// PIE
new Chart(document.getElementById('pieChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode($kandang_arr) ?>,
    datasets: [{
      data: <?= json_encode($produksi_kandang) ?>
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false
  }
});

// LINE
new Chart(document.getElementById('lineChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode($periode_arr) ?>,
    datasets: [{
      label: 'Produksi Telur',
      data: <?= json_encode($total_arr) ?>,
      fill: true,
      tension: 0.4,
      borderWidth: 3,
      pointRadius: 5,
      backgroundColor: 'rgba(25,135,84,0.2)',
      borderColor: 'rgba(25,135,84,1)'
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false
  }
});

</script>

</body>
</html>