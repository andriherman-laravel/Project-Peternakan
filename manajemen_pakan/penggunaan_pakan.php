<?php include '../config/koneksi.php'; ?>

<?php
$notif = "";

// ================= SIMPAN =================
if(isset($_POST['simpan'])){
  $tanggal = $_POST['tanggal'];
  $id_kandang = $_POST['id_kandang'];
  $id_pakan = $_POST['id_pakan'];
  $qty = $_POST['qty'];

  mysqli_query($conn,"INSERT INTO penggunaan_pakan 
  (tanggal,id_kandang,id_pakan,qty)
  VALUES('$tanggal','$id_kandang','$id_pakan','$qty')");

  // Kurangi stok
  mysqli_query($conn,"UPDATE pakan 
  SET stok = stok - $qty 
  WHERE id='$id_pakan'");

  $notif = "<div class='alert alert-success'>✅ Penggunaan pakan berhasil disimpan</div>";
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
  mysqli_query($conn,"DELETE FROM penggunaan_pakan WHERE id='$_GET[id]'");
  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Penggunaan Pakan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg,#dc3545,#ff6b6b);
}

/* HEADER */
.header {
  background: white;
  padding: 15px 20px;
  border-radius: 12px;
}

/* CARD */
.card {
  border-radius: 15px;
  border: none;
}

/* BUTTON */
.btn {
  border-radius: 10px;
}

/* TABLE */
.table {
  border-radius: 10px;
  overflow: hidden;
}
</style>

</head>

<body>

<div class="container mt-5">

<!-- HEADER -->
<div class="header d-flex justify-content-between align-items-center mb-4">

  <a href="../dashboard/index.php" class="btn btn-danger">
    <i class="bi bi-arrow-left"></i> Dashboard
  </a>

  <h4 class="m-0">🍽️ Penggunaan Pakan</h4>

  <small><?= date('d M Y') ?></small>

</div>

<?= $notif ?>

<!-- FORM -->
<div class="card p-4 shadow mb-4">
<h5 class="mb-3">Input Penggunaan Pakan</h5>

<form method="POST">

<div class="row g-3">

<div class="col-md-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>

<div class="col-md-3">
<label>Kandang</label>
<select name="id_kandang" class="form-select" required>
<option value="">Pilih</option>
<?php
$k = mysqli_query($conn,"SELECT * FROM kandang");
while($row = mysqli_fetch_assoc($k)){
?>
<option value="<?= $row['id'] ?>"><?= $row['nama_kandang'] ?></option>
<?php } ?>
</select>
</div>

<div class="col-md-3">
<label>Pakan</label>
<select name="id_pakan" class="form-select" required>
<option value="">Pilih</option>
<?php
$p = mysqli_query($conn,"SELECT * FROM pakan");
while($row = mysqli_fetch_assoc($p)){
?>
<option value="<?= $row['id'] ?>">
  <?= $row['nama_pakan'] ?> (Stok: <?= $row['stok'] ?> kg)
</option>
<?php } ?>
</select>
</div>

<div class="col-md-2">
<label>Qty (kg)</label>
<input type="number" name="qty" class="form-control" required>
</div>

<div class="col-md-1 d-flex align-items-end">
<button name="simpan" class="btn btn-dark w-100">
<i class="bi bi-check"></i>
</button>
</div>

</div>

</form>
</div>

<!-- TABLE -->
<div class="card p-3 shadow">

<h5>📋 Data Penggunaan</h5>

<table class="table table-bordered table-hover mt-3">

<thead class="table-danger">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Kandang</th>
<th>Pakan</th>
<th>Qty</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($conn,"
SELECT penggunaan_pakan.*, kandang.nama_kandang, pakan.nama_pakan
FROM penggunaan_pakan
JOIN kandang ON penggunaan_pakan.id_kandang = kandang.id
JOIN pakan ON penggunaan_pakan.id_pakan = pakan.id
ORDER BY tanggal DESC
");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['nama_kandang'] ?></td>
<td><?= $d['nama_pakan'] ?></td>
<td><b><?= $d['qty'] ?> kg</b></td>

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