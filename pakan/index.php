<?php
session_start();
include '../config/koneksi.php';

/*
========================================
PAGINATION & VIEW
========================================
*/

$limit = $_GET['limit'] ?? 10;
$page  = $_GET['page'] ?? 1;

$start = ($page - 1) * $limit;

/*
========================================
SIMPAN DATA
========================================
*/
if(isset($_POST['simpan'])){

    $nama_pakan = mysqli_real_escape_string($conn, $_POST['nama_pakan']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok       = $_POST['stok'];

    mysqli_query($conn,"
        INSERT INTO pakan
        (nama_pakan, kategori, stok)
        VALUES
        ('$nama_pakan','$kategori','$stok')
    ");

    echo "
    <script>
        alert('Data pakan berhasil ditambahkan');
        window.location='index.php';
    </script>
    ";
}

/*
========================================
UPDATE DATA
========================================
*/
if(isset($_POST['update'])){

    $id          = $_POST['id'];
    $nama_pakan  = mysqli_real_escape_string($conn, $_POST['nama_pakan']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok        = $_POST['stok'];

    mysqli_query($conn,"
        UPDATE pakan SET
        nama_pakan = '$nama_pakan',
        kategori   = '$kategori',
        stok       = '$stok'
        WHERE id = '$id'
    ");

    echo "
    <script>
        alert('Data pakan berhasil diupdate');
        window.location='index.php';
    </script>
    ";
}

/*
========================================
HAPUS DATA
========================================
*/
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM pakan WHERE id='$id'");

    echo "
    <script>
        alert('Data pakan berhasil dihapus');
        window.location='index.php';
    </script>
    ";
}

/*
========================================
AMBIL DATA EDIT
========================================
*/
$edit = null;

if(isset($_GET['edit'])){

    $id = $_GET['edit'];

    $queryEdit = mysqli_query($conn,"
        SELECT * FROM pakan
        WHERE id='$id'
    ");

    $edit = mysqli_fetch_assoc($queryEdit);
}

/*
========================================
TOTAL DATA
========================================
*/

$totalData = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM pakan
"));

$total = $totalData['total'];

$total_pages = ceil($total / $limit);

/*
========================================
AMBIL SEMUA DATA
========================================
*/
$data = mysqli_query($conn,"
    SELECT * FROM pakan
    ORDER BY id DESC
    LIMIT $start,$limit
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pakan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: #f4f6f9;
        }

        .wrapper{
            padding: 40px;
        }

        .page-title{
            font-size: 30px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        .card-custom{
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-header-custom{
            background: linear-gradient(135deg, #198754, #20c997);
            color: white;
            padding: 18px 25px;
            font-size: 18px;
            font-weight: 600;
        }

        .card-body-custom{
            padding: 25px;
            background: white;
        }

        .form-label{
            font-weight: 600;
            color: #34495e;
        }

        .form-control{
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #dcdde1;
            transition: 0.3s;
        }

        .form-control:focus{
            border-color: #20c997;
            box-shadow: 0 0 8px rgba(32,201,151,0.3);
        }

        .btn-custom{
            border-radius: 12px;
            padding: 10px 22px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-custom:hover{
            transform: translateY(-2px);
        }

        .table{
            margin-bottom: 0;
        }

        .table thead{
            background: #198754;
            color: white;
        }

        .table thead th{
            padding: 15px;
            border: none;
            white-space: nowrap;
        }

        .table tbody td{
            padding: 14px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table tbody tr:hover{
            background: #f8f9fa;
        }

        .badge-stok{
            background: #20c997;
            color: white;
            padding: 8px 14px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-edit{
            background: #ffc107;
            color: black;
            border: none;
        }

        .btn-edit:hover{
            background: #e0a800;
            color: white;
        }

        .btn-hapus{
            background: #dc3545;
            color: white;
            border: none;
        }

        .btn-hapus:hover{
            background: #bb2d3b;
        }

        .top-table{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            flex-wrap:wrap;
            gap:10px;
        }

        .pagination{
            margin-top:25px;
            display:flex;
            justify-content:center;
            flex-wrap:wrap;
            gap:8px;
        }

        .pagination a{
            text-decoration:none;
            padding:8px 14px;
            border-radius:8px;
            background:#6c757d;
            color:white;
            font-size:14px;
            font-weight:500;
        }

        .pagination a.active{
            background:#198754;
        }

        .info-data{
            margin-top:15px;
            color:#555;
            font-size:14px;
        }

        @media(max-width:768px){

            .wrapper{
                padding: 20px;
            }

            .page-title{
                font-size: 24px;
            }

            .table{
                font-size: 13px;
            }

            .top-table{
                flex-direction:column;
                align-items:flex-start;
            }

        }

    </style>

</head>

<body>

<div class="wrapper">

    <h1 class="page-title">🐔 Data Pakan Ayam</h1>

    <div class="mb-4">

        <a href="../dashboard/index.php" class="btn btn-dark btn-custom">
            ← Kembali ke Dashboard
        </a>

    </div>

    <!-- FORM -->
    <div class="card-custom">

        <div class="card-header-custom">
            <?= $edit ? '✏️ Edit Data Pakan' : '➕ Tambah Data Pakan'; ?>
        </div>

        <div class="card-body-custom">

            <form method="POST">

                <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

                <div class="mb-3">

                    <label class="form-label">
                        Nama Pakan
                    </label>

                    <input 
                        type="text"
                        name="nama_pakan"
                        class="form-control"
                        required
                        placeholder="Masukkan nama pakan"
                        value="<?= $edit['nama_pakan'] ?? '' ?>"
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Kategori
                    </label>

                    <input 
                        type="text"
                        name="kategori"
                        class="form-control"
                        required
                        placeholder="Contoh: Starter / Finisher"
                        value="<?= $edit['kategori'] ?? '' ?>"
                    >

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Stok
                    </label>

                    <input 
                        type="number"
                        name="stok"
                        class="form-control"
                        required
                        placeholder="Masukkan stok"
                        value="<?= $edit['stok'] ?? 0 ?>"
                    >

                </div>

                <?php if($edit){ ?>

                    <button type="submit" name="update" class="btn btn-warning btn-custom">
                        Update Data
                    </button>

                    <a href="index.php" class="btn btn-secondary btn-custom">
                        Batal
                    </a>

                <?php } else { ?>

                    <button type="submit" name="simpan" class="btn btn-success btn-custom">
                        Simpan Data
                    </button>

                <?php } ?>

            </form>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card-custom">

        <div class="card-header-custom">
            📋 List Data Pakan
        </div>

        <div class="card-body-custom">

            <!-- VIEW -->
            <div class="top-table">

                <form method="GET">

                    <select name="limit"
                            class="form-select"
                            onchange="this.form.submit()"
                            style="width:150px;">

                        <option value="10"
                        <?= $limit == 10 ? 'selected' : ''; ?>>
                        View 10
                        </option>

                        <option value="20"
                        <?= $limit == 20 ? 'selected' : ''; ?>>
                        View 20
                        </option>

                        <option value="50"
                        <?= $limit == 50 ? 'selected' : ''; ?>>
                        View 50
                        </option>

                        <option value="100"
                        <?= $limit == 100 ? 'selected' : ''; ?>>
                        View 100
                        </option>

                    </select>

                </form>

                <div class="info-data">

                    Total Data :
                    <strong><?= number_format($total); ?></strong>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Pakan</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th width="18%">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php 
                        $no = $start + 1;

                        while($row = mysqli_fetch_assoc($data)){
                        ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <strong><?= $row['nama_pakan']; ?></strong>
                            </td>

                            <td><?= $row['kategori']; ?></td>

                            <td>
                                <span class="badge-stok">
                                    <?= number_format($row['stok']); ?> Kg
                                </span>
                            </td>

                            <td>

                                <a 
                                    href="index.php?edit=<?= $row['id']; ?>"
                                    class="btn btn-sm btn-edit btn-custom"
                                >
                                    Edit
                                </a>

                                <a 
                                    href="index.php?hapus=<?= $row['id']; ?>"
                                    class="btn btn-sm btn-hapus btn-custom"
                                    onclick="return confirm('Yakin ingin menghapus data?')"
                                >
                                    Hapus
                                </a>

                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="pagination">

                <?php for($i=1; $i <= $total_pages; $i++): ?>

                    <a href="?page=<?= $i; ?>&limit=<?= $limit; ?>"
                       class="<?= ($i == $page) ? 'active' : ''; ?>">

                        <?= $i; ?>

                    </a>

                <?php endfor; ?>

            </div>

        </div>

    </div>

</div>

</body>
</html>