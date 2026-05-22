<?php
session_start();
include '../config/koneksi.php';

/*
========================================
VIEW & PAGINATION
========================================
*/

$view = $_GET['view'] ?? 10;

$allowedView = [10,25,50,100];

if(!in_array($view,$allowedView)){
    $view = 10;
}

$halaman = $_GET['halaman'] ?? 1;

if($halaman < 1){
    $halaman = 1;
}

$limit = $view;
$offset = ($halaman - 1) * $limit;

/*
========================================
SIMPAN DATA
========================================
*/
if(isset($_POST['simpan'])){

    $id_pakan = $_POST['id_pakan'];
    $tanggal  = $_POST['tanggal'];
    $qty      = $_POST['qty'];
    $catatan  = mysqli_real_escape_string($conn, $_POST['catatan']);

    mysqli_query($conn,"
        INSERT INTO rencana_pakan
        (id_pakan, tanggal, qty, catatan)
        VALUES
        ('$id_pakan','$tanggal','$qty','$catatan')
    ");

    echo "
    <script>
        alert('Rencana pakan berhasil disimpan');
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

    mysqli_query($conn,"
        DELETE FROM rencana_pakan
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data rencana pakan berhasil dihapus');
        window.location='index.php';
    </script>
    ";
}

/*
========================================
AMBIL DATA PAKAN
========================================
*/
$pakan = mysqli_query($conn,"
    SELECT * FROM pakan
    ORDER BY nama_pakan ASC
");

/*
========================================
TOTAL DATA
========================================
*/

$totalDataQuery = mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM rencana_pakan
");

$totalData = mysqli_fetch_assoc($totalDataQuery)['total'];

$totalHalaman = ceil($totalData / $limit);

/*
========================================
AMBIL DATA RENCANA
========================================
*/
$data = mysqli_query($conn,"
    SELECT

    rencana_pakan.*,
    pakan.nama_pakan,
    pakan.kategori,
    pakan.stok

    FROM rencana_pakan

    LEFT JOIN pakan
    ON rencana_pakan.id_pakan = pakan.id

    ORDER BY rencana_pakan.id DESC

    LIMIT $limit OFFSET $offset
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rencana Pakan</title>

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
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .card-header-custom{
            background: linear-gradient(135deg,#198754,#20c997);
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

        textarea{
            resize: none;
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
            background: #198754;
            color: white;
        }

        .table thead th{
            border: none;
            padding: 14px;
        }

        .table tbody td{
            padding: 14px;
            vertical-align: middle;
        }

        .table tbody tr:hover{
            background: #f8f9fa;
        }

        .badge-qty{
            background: #198754;
            color: white;
            padding: 8px 14px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-stok{
            background: #0d6efd;
            color: white;
            padding: 7px 12px;
            border-radius: 50px;
            font-size: 12px;
        }

        .pagination .page-link{
            border-radius:10px;
            margin:0 3px;
            color:#198754;
        }

        .pagination .active .page-link{
            background:#198754;
            border-color:#198754;
            color:white;
        }

        @media(max-width:768px){

            .wrapper{
                padding: 20px;
            }

            .page-title{
                font-size: 24px;
            }

        }

    </style>

</head>

<body>

<div class="wrapper">

    <h1 class="page-title">
        📋 Rencana Pakan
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
            ➕ Tambah Rencana Pakan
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
                                    -
                                    <?= $p['kategori']; ?>
                                    (Stok : <?= $p['stok']; ?> Kg)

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

                <div class="mb-3">

                    <label class="form-label">
                        Qty Rencana
                    </label>

                    <input 
                        type="number"
                        name="qty"
                        class="form-control"
                        required
                        placeholder="Masukkan qty rencana"
                    >

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Catatan
                    </label>

                    <textarea 
                        name="catatan"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan catatan rencana pakan"
                    ></textarea>

                </div>

                <button type="submit" name="simpan" class="btn btn-success btn-custom">
                    Simpan Rencana
                </button>

            </form>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card-custom">

        <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">

            <span>📑 Data Rencana Pakan</span>

            <!-- VIEW -->
            <form method="GET">

                <select name="view"
                        class="form-select"
                        onchange="this.form.submit()"
                        style="width:120px;">

                    <option value="10" <?= $view==10 ? 'selected' : '' ?>>
                        10 Data
                    </option>

                    <option value="25" <?= $view==25 ? 'selected' : '' ?>>
                        25 Data
                    </option>

                    <option value="50" <?= $view==50 ? 'selected' : '' ?>>
                        50 Data
                    </option>

                    <option value="100" <?= $view==100 ? 'selected' : '' ?>>
                        100 Data
                    </option>

                </select>

            </form>

        </div>

        <div class="card-body-custom table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Pakan</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Qty Rencana</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = $offset + 1;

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

                        <td>

                            <span class="badge-stok">
                                <?= $row['stok']; ?> Kg
                            </span>

                        </td>

                        <td>

                            <span class="badge-qty">
                                <?= $row['qty']; ?> Kg
                            </span>

                        </td>

                        <td><?= $row['catatan']; ?></td>

                        <td>

                            <a 
                                href="index.php?hapus=<?= $row['id']; ?>"
                                class="btn btn-danger btn-sm btn-custom"
                                onclick="return confirm('Yakin ingin menghapus data?')"
                            >
                                Hapus
                            </a>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

            <!-- PAGINATION -->
            <nav class="mt-4">

                <ul class="pagination justify-content-center flex-wrap">

                    <?php if($halaman > 1){ ?>

                        <li class="page-item">

                            <a class="page-link"
                               href="?halaman=<?= $halaman-1 ?>&view=<?= $view ?>">
                                «
                            </a>

                        </li>

                    <?php } ?>

                    <?php for($i=1; $i <= $totalHalaman; $i++){ ?>

                        <li class="page-item <?= $i == $halaman ? 'active' : '' ?>">

                            <a class="page-link"
                               href="?halaman=<?= $i ?>&view=<?= $view ?>">

                               <?= $i ?>

                            </a>

                        </li>

                    <?php } ?>

                    <?php if($halaman < $totalHalaman){ ?>

                        <li class="page-item">

                            <a class="page-link"
                               href="?halaman=<?= $halaman+1 ?>&view=<?= $view ?>">
                                »
                            </a>

                        </li>

                    <?php } ?>

                </ul>

            </nav>

        </div>

    </div>

</div>

</body>
</html>