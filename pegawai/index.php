<?php include '../config/koneksi.php'; ?>

<?php
// SIMPAN / UPDATE
if(isset($_POST['simpan'])){
  if($_POST['id'] == ''){
    mysqli_query($conn,"INSERT INTO pegawai VALUES('','$_POST[nama]','$_POST[departemen]','$_POST[posisi]')");
  } else {
    mysqli_query($conn,"UPDATE pegawai SET 
      nama='$_POST[nama]',
      departemen='$_POST[departemen]',
      posisi='$_POST[posisi]'
      WHERE id='$_POST[id]'");
  }
}

// HAPUS
if(isset($_GET['hapus'])){
  mysqli_query($conn,"DELETE FROM pegawai WHERE id='$_GET[id]'");
}

// EDIT (AMBIL DATA)
$edit = ['id'=>'','nama'=>'','departemen'=>'','posisi'=>''];

if(isset($_GET['edit'])){
  $e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pegawai WHERE id='$_GET[id]'"));
  $edit = $e;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pegawai</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: #f4f6f9;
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

<!-- HEADER + BACK -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <a href="../dashboard/" class="btn btn-outline-primary">
    <i class="bi bi-arrow-left"></i> Back
  </a>

  <h3 class="m-0">👨‍💼 Data Pegawai</h3>

  <div></div>
</div>

<!-- FORM -->
<div class="card p-4 shadow-sm mb-4">
<form method="POST">

<input type="hidden" name="id" value="<?= $edit['id'] ?>">

<div class="row g-3">

<div class="col-md-4">
<input name="nama" class="form-control" placeholder="Nama" value="<?= $edit['nama'] ?>" required>
</div>

<div class="col-md-4">
<input name="departemen" class="form-control" placeholder="Departemen" value="<?= $edit['departemen'] ?>" required>
</div>

<div class="col-md-4">
<input name="posisi" class="form-control" placeholder="Posisi" value="<?= $edit['posisi'] ?>" required>
</div>

</div>

<div class="mt-3 d-flex gap-2">

<button name="simpan" class="btn btn-success">
<i class="bi bi-save"></i> <?= $edit['id'] ? 'Update' : 'Simpan' ?>
</button>

<a href="index.php" class="btn btn-secondary">
<i class="bi bi-x-circle"></i> Batal
</a>

</div>

</form>
</div>

<!-- TABLE -->
<div class="card p-3 shadow-sm">
<table class="table table-striped table-hover">

<thead class="table-success">
<tr>
<th>No</th>
<th>Nama</th>
<th>Departemen</th>
<th>Posisi</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$data = mysqli_query($conn,"SELECT * FROM pegawai");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['departemen'] ?></td>
<td><?= $d['posisi'] ?></td>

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