<?php include '../config/koneksi.php'; ?>

<?php
// ================= SIMPAN / UPDATE =================
if(isset($_POST['simpan'])){
  $id = $_POST['id'];
  $tanggal = $_POST['tanggal'];
  $jumlah = $_POST['jumlah'];
  $grade = $_POST['grade'];
  $harga = $_POST['harga'];
  $kandang = $_POST['id_kandang'];

  if($id == ''){
    mysqli_query($conn,"INSERT INTO produksi (tanggal, jumlah_telur, grade, harga, id_kandang)
    VALUES('$tanggal','$jumlah','$grade','$harga','$kandang')");
  } else {
    mysqli_query($conn,"UPDATE produksi SET 
      tanggal='$tanggal',
      jumlah_telur='$jumlah',
      grade='$grade',
      harga='$harga',
      id_kandang='$kandang'
      WHERE id='$id'");
  }
}

// ================= HAPUS =================
if(isset($_GET['hapus'])){
  mysqli_query($conn,"DELETE FROM produksi WHERE id='$_GET[id]'");
}

// ================= EDIT =================
$edit = ['id'=>'','tanggal'=>'','jumlah_telur'=>'','grade'=>'','harga'=>'','id_kandang'=>''];

if(isset($_GET['edit'])){
  $e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produksi WHERE id='$_GET[id]'"));
  $edit = $e;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Produksi Telur</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background: #f4f6f9; }
.card { border-radius: 15px; border: none; }
.btn { border-radius: 10px; }
.table { border-radius: 10px; overflow: hidden; }
</style>

</head>
<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-4">
  <a href="../dashboard/" class="btn btn-outline-success">
    <i class="bi bi-arrow-left"></i> Dashboard
  </a>
  <h3>🥚 Produksi Telur</h3>
  <div></div>
</div>

<!-- FORM -->
<div class="card p-4 shadow-sm mb-4">
<form method="POST">

<input type="hidden" name="id" value="<?= $edit['id'] ?>">

<div class="row g-3">

<div class="col-md-2">
<input type="date" name="tanggal" class="form-control" value="<?= $edit['tanggal'] ?>" required>
</div>

<div class="col-md-2">
<input type="number" name="jumlah" class="form-control" placeholder="Jumlah" value="<?= $edit['jumlah_telur'] ?>" required>
</div>

<div class="col-md-2">
<select name="grade" class="form-control" required>
  <option value="">Grade</option>
  <option <?= $edit['grade']=='A'?'selected':'' ?>>A</option>
  <option <?= $edit['grade']=='B'?'selected':'' ?>>B</option>
  <option <?= $edit['grade']=='C'?'selected':'' ?>>C</option>
  <option <?= $edit['grade']=='Retak'?'selected':'' ?>>Retak</option>
  <option <?= $edit['grade']=='Pecah'?'selected':'' ?>>Pecah</option>
</select>
</div>

<div class="col-md-2">
<input type="number" name="harga" class="form-control" placeholder="Harga / butir" value="<?= $edit['harga'] ?>" required>
</div>

<div class="col-md-4">
<select name="id_kandang" class="form-control" required>
  <option value="">Pilih Kandang</option>
  <?php
  $k = mysqli_query($conn,"SELECT * FROM kandang");
  while($row = mysqli_fetch_assoc($k)){
  ?>
    <option value="<?= $row['id'] ?>" <?= $edit['id_kandang']==$row['id']?'selected':'' ?>>
      <?= $row['nama_kandang'] ?>
    </option>
  <?php } ?>
</select>
</div>

</div>

<div class="mt-3 d-flex gap-2">
<button name="simpan" class="btn btn-success">
<i class="bi bi-save"></i> <?= $edit['id'] ? 'Update' : 'Simpan' ?>
</button>

<a href="index.php" class="btn btn-secondary">Batal</a>
</div>

</form>
</div>

<!-- TABLE -->
<div class="card p-3 shadow-sm">
<table class="table table-striped table-hover">

<thead class="table-success">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Kandang</th>
<th>Grade</th>
<th>Jumlah</th>
<th>Harga</th>
<th>Total</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$total_telur = 0;
$total_uang = 0;

$data = mysqli_query($conn,"
SELECT produksi.*, kandang.nama_kandang 
FROM produksi 
JOIN kandang ON produksi.id_kandang = kandang.id
ORDER BY tanggal DESC
");

while($d = mysqli_fetch_assoc($data)){
  $subtotal = $d['jumlah_telur'] * $d['harga'];

  $total_telur += $d['jumlah_telur'];
  $total_uang += $subtotal;
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['tanggal'] ?></td>
<td><?= $d['nama_kandang'] ?></td>

<td>
<span class="badge 
<?= $d['grade']=='A'?'bg-success':
   ($d['grade']=='B'?'bg-primary':
   ($d['grade']=='C'?'bg-warning':
   ($d['grade']=='Retak'?'bg-danger':'bg-dark'))) ?>">
<?= $d['grade'] ?>
</span>
</td>

<td><?= number_format($d['jumlah_telur']) ?></td>
<td>Rp <?= number_format($d['harga']) ?></td>
<td><b>Rp <?= number_format($subtotal) ?></b></td>

<td>
<a href="?edit&id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="?hapus&id=<?= $d['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">
<i class="bi bi-trash"></i>
</a>
</td>

</tr>

<?php } ?>

</tbody>

</table>
</div>

<!-- TOTAL -->
<div class="mt-3">
<h5>Total Telur: <?= number_format($total_telur) ?></h5>
<h5>Total Nilai: Rp <?= number_format($total_uang) ?></h5>
</div>

</div>

</body>
</html>