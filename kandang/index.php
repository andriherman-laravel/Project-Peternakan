<?php
require_once __DIR__ . '/../config/koneksi.php';

/*
========================================
INPUT PARAMETER
========================================
*/
$aksi = $_GET['aksi'] ?? 'list';
$search = $_GET['search'] ?? '';

$limit = $_GET['limit'] ?? 10;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

/*
========================================
WHERE SEARCH (HARUS DI ATAS)
========================================
*/
$where = "";
if($search != ""){
    $where = "WHERE nama_kandang LIKE '%$search%' 
              OR kode_kandang LIKE '%$search%' 
              OR lokasi LIKE '%$search%'";
}

/*
========================================
TOTAL PAGINATION
========================================
*/
$total_data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as total FROM kandang $where")
);

$total_pages = ceil($total_data['total'] / $limit);

/*
========================================
AUTO KODE KANDANG
========================================
*/
function generateKode($conn){
    $q = mysqli_query($conn, "SELECT MAX(id) as max_id FROM kandang");
    $d = mysqli_fetch_assoc($q);
    $max = $d['max_id'] ?? 0;
    return "KD-" . str_pad($max + 1, 3, "0", STR_PAD_LEFT);
}

/*
========================================
TAMBAH
========================================
*/
if(isset($_POST['simpan'])){

    $kode_kandang = generateKode($conn);
    $nama_kandang = $_POST['nama_kandang'];
    $kapasitas = $_POST['kapasitas'];
    $lokasi = $_POST['lokasi'];
    $status = $_POST['status'];

    if(empty($kapasitas)){
        die("Kapasitas tidak boleh kosong!");
    }

    mysqli_query($conn, "INSERT INTO kandang 
    (kode_kandang, nama_kandang, kapasitas, lokasi, status)
    VALUES 
    ('$kode_kandang','$nama_kandang','$kapasitas','$lokasi','$status')");

    header("Location: master_kandang.php");
    exit;
}

/*
========================================
UPDATE
========================================
*/
if(isset($_POST['update'])){

    $id = $_POST['id'];
    $nama_kandang = $_POST['nama_kandang'];
    $kapasitas = $_POST['kapasitas'];
    $lokasi = $_POST['lokasi'];
    $status = $_POST['status'];

    if(empty($kapasitas)){
        die("Kapasitas tidak boleh kosong!");
    }

    mysqli_query($conn, "UPDATE kandang SET
        nama_kandang='$nama_kandang',
        kapasitas='$kapasitas',
        lokasi='$lokasi',
        status='$status'
        WHERE id='$id'
    ");

    header("Location: master_kandang.php");
    exit;
}

/*
========================================
DELETE
========================================
*/
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kandang WHERE id='$id'");
    header("Location: master_kandang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Master Kandang</title>

    <style>
        body{font-family:Arial;background:#f4f4f4;padding:20px;}
        .box{background:#fff;padding:20px;border-radius:10px;margin-bottom:20px;}

        table{width:100%;border-collapse:collapse;}
        table,th,td{border:1px solid #ddd;}
        th{background:#333;color:#fff;padding:10px;}
        td{padding:10px;}

        .btn-add{background:green;color:#fff;padding:5px 10px;border-radius:5px;text-decoration:none;}
        .btn-edit{background:orange;color:#fff;padding:5px 10px;border-radius:5px;text-decoration:none;}
        .btn-delete{background:red;color:#fff;padding:5px 10px;border-radius:5px;text-decoration:none;}

        .badge{padding:5px 10px;border-radius:5px;color:#fff;font-size:12px;}
        .aktif{background:green;}
        .nonaktif{background:red;}

        input,select{
            width:100%;
            padding:8px;
            margin-bottom:10px;
        }

        button{
            padding:10px;
            background:blue;
            color:#fff;
            border:none;
            cursor:pointer;
        }

        .search-box{display:flex;gap:10px;}
        .search-box input{flex:1;}
    </style>
</head>
<body>

<div class="box">
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h2>MASTER KANDANG</h2>

        <div>
            <a href="../dashboard/index.php" class="btn-delete">⬅ Back</a>
            <a href="tambah_kandang.php" class="btn-add">+ Tambah</a>
        </div>
    </div>
</div>

<?php if($aksi == 'list'){ ?>

<div class="box">

<!-- SEARCH -->
<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Cari kode, nama, lokasi..." value="<?= $search; ?>">
    <button type="submit">Search</button>
</form>

<!-- TABLE -->
<table>
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Nama</th>
    <th>Kapasitas</th>
    <th>Lokasi</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<!-- VIEW LIMIT -->
<form method="GET" style="margin-bottom:10px;">
    <input type="hidden" name="search" value="<?= $search; ?>">
  <label>View:</label>
    <select name="limit" onchange="this.form.submit()">
        <option value="10" <?= $limit==10?'selected':''; ?>>10</option>
        <option value="20" <?= $limit==20?'selected':''; ?>>20</option>
        <option value="50" <?= $limit==50?'selected':''; ?>>50</option>
        <option value="100" <?= $limit==100?'selected':''; ?>>100</option>
    </select>
</form>

<?php
$no = $start + 1;
$data = mysqli_query($conn, "SELECT * FROM kandang $where ORDER BY id DESC LIMIT $start, $limit");

while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['kode_kandang']; ?></td>
    <td><?= $d['nama_kandang']; ?></td>
    <td><?= $d['kapasitas']; ?></td>
    <td><?= $d['lokasi']; ?></td>
    <td>
        <span class="badge <?= $d['status']; ?>">
            <?= strtoupper($d['status']); ?>
        </span>
    </td>
    <td>
        <a href="master_kandang.php?aksi=edit&id=<?= $d['id']; ?>" class="btn-edit">Edit</a>
        <a href="master_kandang.php?hapus=<?= $d['id']; ?>" class="btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<!-- PAGINATION -->
<div style="margin-top:20px;text-align:center;">
<?php for($i=1; $i <= $total_pages; $i++): ?>
    <a href="?page=<?= $i; ?>&limit=<?= $limit; ?>&search=<?= $search; ?>"
       style="padding:5px 10px;margin:2px;
       background:<?= ($i==$page)?'blue':'#ccc'; ?>;
       color:#fff;text-decoration:none;border-radius:5px;">
       <?= $i; ?>
    </a>
<?php endfor; ?>
</div>

</div>

<?php } ?>

</body>
</html>