<?php
session_start();
include '../config/koneksi.php';

/*
========================================
SIMPAN
========================================
*/
if(isset($_POST['simpan'])){

    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $qty         = $_POST['qty'];
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);

    mysqli_query($conn,"
        INSERT INTO stok (nama_barang, qty, satuan)
        VALUES ('$nama_barang','$qty','$satuan')
    ");

    echo "<script>alert('Berhasil');window.location='stok.php';</script>";
}

/*
========================================
UPDATE
========================================
*/
if(isset($_POST['update'])){

    $id          = $_POST['id'];
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $qty         = $_POST['qty'];
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);

    mysqli_query($conn,"
        UPDATE stok SET
        nama_barang='$nama_barang',
        qty='$qty',
        satuan='$satuan'
        WHERE id='$id'
    ");

    echo "<script>alert('Update berhasil');window.location='stok.php';</script>";
}

/*
========================================
HAPUS
========================================
*/
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM stok WHERE id='$id'");

    echo "<script>alert('Terhapus');window.location='stok.php';</script>";
}

/*
========================================
EDIT
========================================
*/
$edit = null;

if(isset($_GET['edit'])){

    $id = $_GET['edit'];

    $edit = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT * FROM stok WHERE id='$id'
    "));
}

/*
========================================
DATA
========================================
*/
$data = mysqli_query($conn,"SELECT * FROM stok ORDER BY qty ASC");

$labels = [];
$qtyData = [];

$chartData = mysqli_query($conn,"SELECT * FROM stok ORDER BY qty ASC");

while($c = mysqli_fetch_assoc($chartData)){
    $labels[] = $c['nama_barang'];
    $qtyData[] = $c['qty'];
}

/*
========================================
STOK KRITIS
========================================
*/
$kritis = mysqli_query($conn,"
    SELECT * FROM stok WHERE qty <= stok_minimum
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Stok Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f4f6f9;
    font-family:poppins;
}

.wrapper{
    padding:30px;
}

.card{
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    margin-bottom:20px;
}

.header{
    background:#0d6efd;
    color:#fff;
    padding:15px;
    border-radius:15px 15px 0 0;
    font-weight:bold;
}

.badge-red{
    background:red;
    color:white;
    padding:5px 10px;
    border-radius:10px;
}

.badge-yellow{
    background:orange;
    color:black;
    padding:5px 10px;
    border-radius:10px;
}

.badge-green{
    background:green;
    color:white;
    padding:5px 10px;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="wrapper">

<h2>📦 Stok Barang</h2>

<a href="../dashboard/index.php" class="btn btn-dark mb-3">Dashboard</a>

<!-- ALERT STOK KRITIS -->
<?php if(mysqli_num_rows($kritis) > 0){ ?>
<div class="alert alert-danger">
⚠️ Stok Menipis!
<ul>
<?php while($k=mysqli_fetch_assoc($kritis)){ ?>
<li><?= $k['nama_barang']; ?> (<?= $k['qty']; ?>)</li>
<?php } ?>
</ul>
</div>
<?php } ?>

<!-- FORM -->
<div class="card">
<div class="header">Form Stok</div>
<div class="p-3">

<form method="POST">

<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<input type="text" name="nama_barang" class="form-control mb-2" placeholder="Nama Barang"
value="<?= $edit['nama_barang'] ?? '' ?>">

<input type="number" name="qty" class="form-control mb-2" placeholder="Qty"
value="<?= $edit['qty'] ?? '' ?>">

<input type="text" name="satuan" class="form-control mb-2" placeholder="Satuan"
value="<?= $edit['satuan'] ?? '' ?>">

<?php if($edit){ ?>
<button name="update" class="btn btn-warning">Update</button>
<?php } else { ?>
<button name="simpan" class="btn btn-primary">Simpan</button>
<?php } ?>

</form>

</div>
</div>

<!-- CHART -->
<div class="card p-3">
<h5>📊 Grafik Stok</h5>
<canvas id="chart"></canvas>
</div>

<!-- TABLE -->
<div class="card">
<div class="header">Data Stok</div>

<div class="p-3 table-responsive">

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Barang</th>
<th>Qty</th>
<th>Satuan</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $no++; ?></td>
<td><?= $row['nama_barang']; ?></td>

<td>
<?php if($row['qty'] <= $row['stok_minimum']){ ?>
<span class="badge-red"><?= $row['qty']; ?> ⚠</span>
<?php } elseif($row['qty'] <= 20){ ?>
<span class="badge-yellow"><?= $row['qty']; ?></span>
<?php } else { ?>
<span class="badge-green"><?= $row['qty']; ?></span>
<?php } ?>
</td>

<td><?= $row['satuan']; ?></td>

<td>
<?= ($row['qty'] <= $row['stok_minimum']) ? "KRITIS" : "AMAN"; ?>
</td>

<td>
<a href="?edit=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>

</tr>

<?php } ?>

</table>

</div>
</div>

</div>

<script>

new Chart(document.getElementById('chart'), {

type:'line',

data:{

labels: <?= json_encode($labels); ?>,

datasets:[{

label:'Stok Barang',

data: <?= json_encode($qtyData); ?>,

borderColor:'#0d6efd',

tension:0.4,

fill:true,

backgroundColor:'rgba(13,110,253,0.2)',

pointRadius:5

}]

},

options:{

responsive:true,

plugins:{ legend:{ display:false } }

}

});

</script>

</body>
</html>