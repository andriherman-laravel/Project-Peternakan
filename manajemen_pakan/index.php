<?php include '../config/koneksi.php'; ?>

<?php
$notif = "";

// ================= SIMPAN / UPDATE =================
if(isset($_POST['simpan'])){
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $kategori = $_POST['kategori'];

  if($id == ''){
    mysqli_query($conn,"INSERT INTO pakan (nama_pakan, kategori, stok) 
    VALUES ('$nama','$kategori',0)");
    $notif = "<div class='alert alert-success'>✅ Data berhasil ditambahkan</div>";
  } else {
    mysqli_query($conn,"UPDATE pakan SET 
      nama_pakan='$nama',
      kategori='$kategori'
      WHERE id='$id'");
    $notif = "<div class='alert alert-warning'>✏️ Data berhasil diupdate</div>";
  }
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
  mysqli_query($conn,"DELETE FROM pakan WHERE id='$_GET[id]'");
  header("Location: index.php");
}

// ================= EDIT =================
$edit = ['id'=>'','nama_pakan'=>'','kategori'=>''];

if(isset($_GET['edit'])){
  $e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pakan WHERE id='$_GET[id]'"));
  $edit = $e;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manajemen Pakan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg,#198754,#20c997);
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

  <a href="../dashboard/index.php" class="btn btn-success">
    <i class="bi bi-arrow-left"></i> Dashboard
  </a>

  <h4 class="m-0">📦 Manajemen Pakan</h4>

  <small><?= date('d M Y') ?></small>

</div>

<?= $notif ?>

<!-- FORM -->
<div class="card p-4 shadow mb-4">
<h5 class="mb-3">Tambah / Edit Pakan</h5>

<form method="POST">

<input type="hidden" name="id" value="<?= $edit['id'] ?>">

<div class="row g-3">

<div class="col-md-5">
<label>Nama Pakan</label>
<input type="text" name="nama" class="form-control"
value="<?= $edit['nama_pakan'] ?>" required>
</div>

<div class="col-md-5">
<label>Kategori</label>
<select name="kategori" class="form-select" required>
  <option value="">Pilih Kategori</option>
  <option <?= $edit['kategori']=='Starter'?'selected':'' ?>>Starter</option>
  <option <?= $edit['kategori']=='Grower'?'selected':'' ?>>Grower</option>
  <option <?= $edit['kategori']=='Layer'?'selected':'' ?>>Layer</option>
  <option <?= $edit['kategori']=='Campuran'?'selected':'' ?>>Campuran</option>
</select>
</div>

<div class="col-md-2 d-flex align-items-end">
<button name="simpan" class="btn btn-success w-100">
<i class="bi bi-save"></i> <?= $edit['id'] ? 'Update' : 'Tambah' ?>
</button>
</div>

</div>

</form>
</div>

<!-- TABLE -->
<div class="card p-3 shadow">

<h5>📋 Data Pakan</h5>

<table class="table table-bordered table-hover mt-3">

<thead class="table-success">
<tr>
<th>No</th>
<th>Nama Pakan</th>
<th>Kategori</th>
<th>Stok</th>
<th width="120">Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no=1;
$data = mysqli_query($conn,"SELECT * FROM pakan");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama_pakan'] ?></td>

<td>
<span class="badge bg-primary"><?= $d['kategori'] ?></span>
</td>

<td>
<b><?= number_format($d['stok']) ?></b> kg
</td>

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