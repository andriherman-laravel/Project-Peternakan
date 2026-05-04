<?php include '../config/koneksi.php'; ?>

<?php
$notif = "";

// ================= SIMPAN / UPDATE =================
if(isset($_POST['simpan'])){
  $id = $_POST['id'];
  $tanggal = $_POST['tanggal'];
  $id_kandang = $_POST['id_kandang'];
  $id_pakan = $_POST['id_pakan'];
  $jumlah = $_POST['jumlah'];

  if($id == ''){
    mysqli_query($conn,"INSERT INTO rencana_pakan 
    (tanggal,id_kandang,id_pakan,jumlah)
    VALUES('$tanggal','$id_kandang','$id_pakan','$jumlah')");

    $notif = "<div class='alert alert-success'>✅ Rencana pakan ditambahkan</div>";
  } else {
    mysqli_query($conn,"UPDATE rencana_pakan SET
      tanggal='$tanggal',
      id_kandang='$id_kandang',
      id_pakan='$id_pakan',
      jumlah='$jumlah'
      WHERE id='$id'");

    $notif = "<div class='alert alert-warning'>✏️ Rencana pakan diupdate</div>";
  }
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
  mysqli_query($conn,"DELETE FROM rencana_pakan WHERE id='$_GET[id]'");
  header("Location: index.php");
}

// ================= EDIT =================
$edit = ['id'=>'','tanggal'=>'','id_kandang'=>'','id_pakan'=>'','jumlah'=>''];

if(isset($_GET['edit'])){
  $e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM rencana_pakan WHERE id='$_GET[id]'"));
  $edit = $e;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rencana Pakan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg,#0dcaf0,#0aa2c0);
}

.header {
  background: white;
  padding: 15px 20px;
  border-radius: 12px;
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
<div class="header d-flex justify-content-between align-items-center mb-4">

  <a href="../dashboard/index.php" class="btn btn-info">
    <i class="bi bi-arrow-left"></i> Dashboard
  </a>

  <h4 class="m-0">📋 Rencana Pakan</h4>

  <small><?= date('d M Y') ?></small>

</div>

<?= $notif ?>

<!-- FORM -->
<div class="card p-4 shadow mb-4">

<h5 class="mb-3">Input Rencana</h5>

<form method="POST">

<input type="hidden" name="id" value="<?= $edit['id'] ?>">

<div class="row g-3">

<div class="col-md-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control"
value="<?= $edit['tanggal'] ?>" required>
</div>

<div class="col-md-3">
<label>Kandang</label>
<select name="id_kandang" class="form-select" required>
<option value="">Pilih</option>
<?php
$k = mysqli_query($conn,"SELECT * FROM kandang");
while($row = mysqli_fetch_assoc($k)){
?>
<option value="<?= $row['id'] ?>" 
<?= $edit['id_kandang']==$row['id']?'selected':'' ?>>
<?= $row['nama_kandang'] ?>
</option>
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
<option value="<?= $row['id'] ?>" 
<?= $edit['id_pakan']==$row['id']?'selected':'' ?>>
<?= $row['nama_pakan'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-2">
<label>Jumlah (kg)</label>
<input type="number" name="jumlah" class="form-control"
value="<?= $edit['jumlah'] ?>" required>
</div>

<div class="col-md-1 d-flex align-items-end">
<button name="simpan" class="btn btn-dark w-100">
<i class="bi bi-save"></i>
</button>
</div>

</div>

</form>

</div>

<!-- TABLE -->
<div class="card p-3 shadow">

<h5>📊 Data Rencana Pakan</h5>

<table class="table table-bordered table-hover mt-3">

<thead class="table-info">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Kandang</th>
<th>Pakan</th>
<th>Jumlah</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($conn,"
SELECT rencana_pakan.*, kandang.nama_kandang, pakan.nama_pakan
FROM rencana_pakan
JOIN kandang ON rencana_pakan.id_kandang = kandang.id
JOIN pakan ON rencana_pakan.id_pakan = pakan.id
ORDER BY tanggal DESC
");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['nama_kandang'] ?></td>
<td><?= $d['nama_pakan'] ?></td>
<td><b><?= $d['jumlah'] ?> kg</b></td>

<td>
<a href="?edit&id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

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