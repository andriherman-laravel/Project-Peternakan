<?php include '../config/koneksi.php'; ?>

<?php
$notif = "";

// ================= SIMPAN =================
if(isset($_POST['simpan'])){
  $tanggal = $_POST['tanggal'];
  $id_pakan = $_POST['id_pakan'];
  $qty = $_POST['qty'];
  $harga = $_POST['harga'];
  $total = $qty * $harga;

  mysqli_query($conn,"INSERT INTO pembelian_pakan 
  (tanggal,id_pakan,qty,harga,total)
  VALUES('$tanggal','$id_pakan','$qty','$harga','$total')");

  // tambah stok
  mysqli_query($conn,"UPDATE pakan 
  SET stok = stok + $qty 
  WHERE id='$id_pakan'");

  $notif = "<div class='alert alert-success'>✅ Data berhasil disimpan</div>";
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
  mysqli_query($conn,"DELETE FROM pembelian_pakan WHERE id='$_GET[id]'");
  header("Location: pembelian.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembelian Pakan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(to right, #198754, #20c997);
}

.card {
  border-radius: 15px;
  border: none;
}

.btn {
  border-radius: 10px;
}

.table {
  border-radius: 10px;
  overflow: hidden;
}
</style>

</head>

<body>

<div class="container mt-5">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <a href="../dashboard/index.php" class="btn btn-light">
    <i class="bi bi-arrow-left"></i> Dashboard
  </a>

  <h3 class="text-white">🛒 Pembelian Pakan</h3>

  <div></div>
</div>

<?= $notif ?>

<!-- FORM -->
<div class="card p-4 shadow mb-4">
<form method="POST">

<div class="row g-3">

<div class="col-md-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>

<div class="col-md-3">
<label>Pakan</label>
<select name="id_pakan" class="form-control" required>
<option value="">Pilih</option>
<?php
$p = mysqli_query($conn,"SELECT * FROM pakan");
while($row = mysqli_fetch_assoc($p)){
?>
<option value="<?= $row['id'] ?>"><?= $row['nama_pakan'] ?></option>
<?php } ?>
</select>
</div>

<div class="col-md-2">
<label>Qty</label>
<input type="number" name="qty" class="form-control" required>
</div>

<div class="col-md-2">
<label>Harga</label>
<input type="number" name="harga" class="form-control" required>
</div>

<div class="col-md-2 d-flex align-items-end">
<button name="simpan" class="btn btn-success w-100">
<i class="bi bi-save"></i> Simpan
</button>
</div>

</div>

</form>
</div>

<!-- TABLE -->
<div class="card p-3 shadow">

<h5>📋 Data Pembelian</h5>

<table class="table table-bordered table-hover mt-3">

<thead class="table-success">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Pakan</th>
<th>Qty</th>
<th>Harga</th>
<th>Total</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($conn,"
SELECT pembelian_pakan.*, pakan.nama_pakan
FROM pembelian_pakan
JOIN pakan ON pembelian_pakan.id_pakan = pakan.id
ORDER BY tanggal DESC
");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['nama_pakan'] ?></td>
<td><?= $d['qty'] ?> kg</td>
<td>Rp <?= number_format($d['harga']) ?></td>
<td><b>Rp <?= number_format($d['total']) ?></b></td>

<td>
<a href="?hapus&id=<?= $d['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
<i class="bi bi-trash"></i>
</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>