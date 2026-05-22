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

    $id_pakan = $_POST['id_pakan'];
    $tanggal  = $_POST['tanggal'];
    $qty      = $_POST['qty'];
    $harga    = $_POST['harga'];

    $total = $qty * $harga;

    // Simpan pembelian
    mysqli_query($conn,"
        INSERT INTO pembelian
        (id_pakan, tanggal, qty, harga, total)
        VALUES
        ('$id_pakan','$tanggal','$qty','$harga','$total')
    ");

    // Tambah stok pakan
    mysqli_query($conn,"
        UPDATE pakan
        SET stok = stok + '$qty'
        WHERE id = '$id_pakan'
    ");

    echo "
    <script>
        alert('Pembelian berhasil disimpan');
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

    // Ambil data qty & pakan
    $ambil = mysqli_query($conn,"
        SELECT * FROM pembelian
        WHERE id='$id'
    ");

    $row = mysqli_fetch_assoc($ambil);

    // Kurangi stok kembali
    mysqli_query($conn,"
        UPDATE pakan
        SET stok = stok - '$row[qty]'
        WHERE id = '$row[id_pakan]'
    ");

    // Hapus pembelian
    mysqli_query($conn,"
        DELETE FROM pembelian
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data pembelian berhasil dihapus');
        window.location='index.php';
    </script>
    ";
}

/*
========================================
TOTAL DATA
========================================
*/

$totalData = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM pembelian
"));

$total = $totalData['total'];

$total_pages = ceil($total / $limit);

/*
========================================
AMBIL DATA PEMBELIAN
========================================
*/
$data = mysqli_query($conn,"
    SELECT
    pembelian.*,
    pakan.nama_pakan,
    pakan.kategori

    FROM pembelian

    LEFT JOIN pakan
    ON pembelian.id_pakan = pakan.id

    ORDER BY pembelian.id DESC

    LIMIT $start,$limit
");

/*
========================================
AMBIL DATA PAKAN
========================================
*/
$pakan = mysqli_query($conn,"
    SELECT * FROM pakan
    ORDER BY nama_pakan ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembelian Pakan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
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
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .card-header-custom{
            background: linear-gradient(135deg,#0d6efd,#0dcaf0);
            color: white;
            padding: 18px 25px;
            font-size: 18px;
            font-weight: 600;
        }

        .card-body-custom{
            background: white;
            padding: 25px;
        }

        .form-label{
            font-weight: 600;
        }

        .form-control,
        .form-select{
            border-radius: 12px;
            padding: 12px;
        }

        .btn-custom{
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-custom:hover{
            transform: translateY(-2px);
        }

        .table thead{
            background: #0d6efd;
            color: white;
        }

        .table thead th{
            border: none;
            padding: 14px;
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

        .badge-total{
            background: #198754;
            color: white;
            padding: 8px 14px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
        }

        .top-bar{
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
            background:#0d6efd;
        }

        .info-data{
            font-size:14px;
            color:#555;
        }

        @media(max-width:768px){

            .wrapper{
                padding: 20px;
            }

            .page-title{
                font-size: 24px;
            }

            .top-bar{
                flex-direction:column;
                align-items:flex-start;
            }

        }

    </style>

</head>

<body>

<div class="wrapper">

    <h1 class="page-title">
        🛒 Pembelian Pakan
    </h1>

    <!-- Tombol Dashboard -->
    <div class="mb-4">

        <a href="../dashboard/index.php" class="btn btn-dark btn-custom">
            ← Kembali ke Dashboard
        </a>

    </div>

    <!-- FORM -->
    <div class="card-custom">

        <div class="card-header-custom">
            ➕ Tambah Pembelian
        </div>

        <div class="card-body-custom">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Pilih Pakan
                        </label>

                        <select name="id_pakan" class="form-select" required>

                            <option value="">
                                -- Pilih Pakan --
                            </option>

                            <?php while($p = mysqli_fetch_assoc($pakan)){ ?>

                                <option value="<?= $p['id']; ?>">
                                    <?= $p['nama_pakan']; ?> 
                                    (<?= $p['kategori']; ?>)
                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Tanggal
                        </label>

                        <input 
                            type="date"
                            name="tanggal"
                            class="form-control"
                            required
                            value="<?= date('Y-m-d'); ?>"
                        >

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Qty
                        </label>

                        <input 
                            type="number"
                            name="qty"
                            class="form-control"
                            placeholder="Masukkan jumlah"
                            required
                        >

                    </div>

                    <div class="col-md-6 mb-4">

                        <label class="form-label">
                            Harga / Kg
                        </label>

                        <input 
                            type="number"
                            name="harga"
                            class="form-control"
                            placeholder="Masukkan harga"
                            required
                        >

                    </div>

                </div>

                <button type="submit" name="simpan" class="btn btn-primary btn-custom">
                    Simpan Pembelian
                </button>

            </form>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card-custom">

        <div class="card-header-custom">
            📋 Data Pembelian
        </div>

        <div class="card-body-custom">

            <!-- VIEW -->
            <div class="top-bar">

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
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Pakan</th>
                            <th>Kategori</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Total</th>
                            <th width="180">Aksi</th>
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
                                <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                            </td>

                            <td>
                                <strong><?= $row['nama_pakan']; ?></strong>
                            </td>

                            <td><?= $row['kategori']; ?></td>

                            <td><?= number_format($row['qty']); ?> Kg</td>

                            <td>
                                Rp <?= number_format($row['harga']); ?>
                            </td>

                            <td>

                                <span class="badge-total">
                                    Rp <?= number_format($row['total']); ?>
                                </span>

                            </td>

                            <td>

                                <a 
                                    href="edit.php?id=<?= $row['id']; ?>"
                                    class="btn btn-primary btn-sm btn-custom"
                                >
                                    Edit
                                </a>

                                <a 
                                    href="index.php?hapus=<?= $row['id']; ?>"
                                    class="btn btn-danger btn-sm btn-custom"
                                    onclick="return confirm('Yakin hapus data?')"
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