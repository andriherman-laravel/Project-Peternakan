<?php include '../config/koneksi.php'; ?>

<?php
// ================= SIMPAN =================
if(isset($_POST['simpan'])){
  $tanggal = $_POST['tanggal'];
  $jenis = $_POST['jenis'];
  $jumlah = $_POST['jumlah'];
  $qty = $_POST['qty'];
  $status = $_POST['status'];
  $keterangan = $_POST['keterangan'];

  mysqli_query($conn,"INSERT INTO keuangan 
  (tanggal, jenis, jumlah, qty, status, keterangan) 
  VALUES 
  ('$tanggal','$jenis','$jumlah','$qty','$status','$keterangan')");
}

// ================= FILTER =================
$status_filter = $_GET['status'] ?? '';
$where = $status_filter ? "WHERE status='$status_filter'" : "";

// ================= RINGKASAN =================
$masuk = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(jumlah) t FROM keuangan WHERE jenis='masuk'"));
$keluar = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(jumlah) t FROM keuangan WHERE jenis='keluar'"));

$revenue = $masuk['t'] ?? 0;
$cost = $keluar['t'] ?? 0;
$laba = $revenue - $cost;
?>

<!DOCTYPE html>
<html>
<head>
<title>Keuangan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg,#198754,#20c997);
}

.header {
  background: white;
  padding: 15px 20px;
  border-radius: 12px;
}

.card {
  border-radius: 20px;
  border: none;
}

.btn {
  border-radius: 10px;
}
</style>

</head>

<body>

<div class="container mt-5">

<!-- HEADER -->
<div class="header d-flex justify-content-between align-items-center mb-4">

  <a href="../dashboard/index.php" class="btn btn-success">
    <i class="bi bi-arrow-left"></i> Dashboard
  </a>

  <h4 class="m-0">💰 Keuangan</h4>

  <small><?= date('d M Y') ?></small>

</div>

<!-- FORM -->
<div class="card p-4 shadow mb-4">
<h5 class="text-center mb-3">Tambah Transaksi</h5>

<form method="POST">

<div class="row g-3">

<div class="col-md-3">
<input type="date" name="tanggal" class="form-control" required>
</div>

<div class="col-md-2">
<select name="jenis" class="form-select" required>
<option value="">Jenis</option>
<option value="masuk">Masuk</option>
<option value="keluar">Keluar</option>
</select>
</div>

<div class="col-md-2">
<input type="number" name="qty" class="form-control" placeholder="Qty Telur">
</div>

<div class="col-md-2">
<input type="number" name="jumlah" class="form-control" placeholder="Jumlah Rp" required>
</div>

<div class="col-md-2">
<select name="status" class="form-select" required>
<option value="lunas">Lunas</option>
<option value="belum">Belum Bayar</option>
</select>
</div>

<div class="col-md-1">
<button name="simpan" class="btn btn-dark w-100">
<i class="bi bi-plus"></i>
</button>
</div>

</div>

<div class="mt-3">
<input type="text" name="keterangan" class="form-control" placeholder="Contoh: Jual telur / beli pakan">
</div>

</form>
</div>

<!-- FILTER -->
<div class="mb-3">
<a href="?" class="btn btn-secondary">Semua</a>
<a href="?status=lunas" class="btn btn-success">Lunas</a>
<a href="?status=belum" class="btn btn-warning">Belum Bayar</a>
</div>

<!-- RINGKASAN -->
<div class="row text-center mb-4">

<div class="col-md-4">
<div class="card p-3 bg-success text-white">
<h6>Revenue</h6>
<h4>Rp <?= number_format($revenue) ?></h4>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 bg-danger text-white">
<h6>Cost</h6>
<h4>Rp <?= number_format($cost) ?></h4>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 bg-primary text-white">
<h6>Laba</h6>
<h4>Rp <?= number_format($laba) ?></h4>
</div>
</div>

</div>

<!-- TABLE -->
<div class="card p-3 shadow">

<table class="table table-bordered table-hover">

<thead class="table-success">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Jenis</th>
<th>Qty</th>
<th>Jumlah</th>
<th>Status</th>
<th>Keterangan</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$data = mysqli_query($conn,"SELECT * FROM keuangan $where ORDER BY tanggal DESC");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['tanggal'] ?></td>

<td>
<?= $d['jenis']=='masuk' 
? '<span class="badge bg-success">Masuk</span>' 
: '<span class="badge bg-danger">Keluar</span>' ?>
</td>

<td><?= $d['qty'] ?: '-' ?></td>

<td>Rp <?= number_format($d['jumlah']) ?></td>

<td>
<?= $d['status']=='lunas' 
? '<span class="badge bg-success">Lunas</span>' 
: '<span class="badge bg-warning text-dark">Belum</span>' ?>
</td>

<td><?= $d['keterangan'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>