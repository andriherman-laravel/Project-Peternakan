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

    $id_pakan   = $_POST['id_pakan'];
    $tanggal    = $_POST['tanggal'];
    $qty        = $_POST['qty'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // cek stok pakan
    $cek = mysqli_query($conn,"
        SELECT * FROM pakan
        WHERE id='$id_pakan'
    ");

    $dataPakan = mysqli_fetch_assoc($cek);

    // validasi stok
    if($qty > $dataPakan['stok']){

        echo "
        <script>
            alert('Stok pakan tidak mencukupi!');
            window.location='index.php';
        </script>
        ";

    } else {

        // simpan penggunaan
        mysqli_query($conn,"
            INSERT INTO penggunaan_pakan
            (id_pakan, tanggal, qty, keterangan)
            VALUES
            ('$id_pakan','$tanggal','$qty','$keterangan')
        ");

        // kurangi stok
        mysqli_query($conn,"
            UPDATE pakan
            SET stok = stok - '$qty'
            WHERE id='$id_pakan'
        ");

        echo "
        <script>
            alert('Penggunaan pakan berhasil disimpan');
            window.location='index.php';
        </script>
        ";

    }
}

/*
========================================
HAPUS DATA
========================================
*/
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    // ambil data penggunaan
    $ambil = mysqli_query($conn,"
        SELECT * FROM penggunaan_pakan
        WHERE id='$id'
    ");

    $row = mysqli_fetch_assoc($ambil);

    // kembalikan stok
    mysqli_query($conn,"
        UPDATE pakan
        SET stok = stok + '$row[qty]'
        WHERE id='$row[id_pakan]'
    ");

    // hapus data
    mysqli_query($conn,"
        DELETE FROM penggunaan_pakan
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data penggunaan berhasil dihapus');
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

$totalData = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM penggunaan_pakan
"));

$total_pages = ceil($totalData['total'] / $limit);

/*
========================================
AMBIL DATA PENGGUNAAN
========================================
*/
$data = mysqli_query($conn,"
    SELECT

    penggunaan_pakan.*,
    pakan.nama_pakan,
    pakan.kategori

    FROM penggunaan_pakan

    LEFT JOIN pakan
    ON penggunaan_pakan.id_pakan = pakan.id

    ORDER BY penggunaan_pakan.id DESC

    LIMIT $start,$limit
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penggunaan Pakan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background:#eef5f1;
        }

        .wrapper{
            padding:40px;
        }

        .page-title{
            font-size:30px;
            font-weight:700;
            color:#2c3e50;
            margin-bottom:25px;
        }

        .card-custom{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(25,135,84,0.10);
            margin-bottom:30px;
            background:white;
        }

        .card-header-custom{
            background:linear-gradient(135deg,#198754,#20c997);
            color:white;
            padding:18px 25px;
            font-size:18px;
            font-weight:600;
        }

        .card-body-custom{
            background:white;
            padding:25px;
        }

        .form-control,
        .form-select{
            border-radius:14px;
            padding:12px;
            border:1px solid #d7e7dd;
        }

        .form-control:focus,
        .form-select:focus{
            border-color:#198754;
            box-shadow:0 0 0 0.15rem rgba(25,135,84,0.15);
        }

        textarea{
            resize:none;
        }

        label{
            font-weight:600;
            color:#2c3e50;
        }

        .btn-custom{
            border-radius:12px;
            padding:10px 20px;
            font-weight:600;
            transition:0.3s;
        }

        .btn-custom:hover{
            transform:translateY(-2px);
        }

        .table thead{
            background:#198754;
            color:white;
        }

        .table thead th{
            padding:14px;
            border:none;
            white-space:nowrap;
        }

        .table tbody td{
            padding:14px;
            vertical-align:middle;
            white-space:nowrap;
        }

        .table tbody tr:hover{
            background:#f8f9fa;
        }

        .badge-qty{
            background:#dc3545;
            color:white;
            padding:8px 14px;
            border-radius:50px;
            font-size:13px;
            font-weight:600;
        }

        .top-table{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            gap:15px;
            flex-wrap:wrap;
        }

        .pagination{
            margin-top:20px;
        }

        .pagination a{
            text-decoration:none;
            padding:10px 15px;
            border-radius:10px;
            margin:0 3px;
            background:#198754;
            color:white;
            font-weight:600;
        }

        .pagination a.active{
            background:#145c32;
        }

        @media(max-width:768px){

            .wrapper{
                padding:20px;
            }

            .page-title{
                font-size:24px;
            }

            .table{
                font-size:13px;
            }

        }

    </style>

</head>

<body>

<div class="wrapper">

    <h1 class="page-title">
        🐔 Penggunaan Pakan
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
            ➕ Tambah Penggunaan Pakan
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
                        Qty Digunakan
                    </label>

                    <input 
                        type="number"
                        name="qty"
                        class="form-control"
                        required
                        placeholder="Masukkan jumlah penggunaan"
                    >

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Keterangan
                    </label>

                    <textarea 
                        name="keterangan"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan keterangan penggunaan pakan"
                    ></textarea>

                </div>

                <button type="submit" name="simpan" class="btn btn-success btn-custom">
                    Simpan Penggunaan
                </button>

            </form>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card-custom">

        <div class="card-header-custom">
            📋 Data Penggunaan Pakan
        </div>

        <div class="card-body-custom table-responsive">

            <!-- VIEW -->
            <div class="top-table">

                <div>
                    <strong>
                        Total Data :
                        <?= number_format($totalData['total']); ?>
                    </strong>
                </div>

                <form method="GET">

                    <select 
                        name="limit"
                        class="form-select"
                        onchange="this.form.submit()"
                    >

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

            </div>

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Pakan</th>
                        <th>Kategori</th>
                        <th>Qty</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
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

                        <td>

                            <span class="badge-qty">
                                <?= $row['qty']; ?> Kg
                            </span>

                        </td>

                        <td><?= $row['keterangan']; ?></td>

                        <td>

                            <a 
                                href="edit.php?id=<?= $row['id']; ?>"
                                class="btn btn-success btn-sm btn-custom"
                            >
                                Edit
                            </a>

                            <a 
                                href="penggunaan_pakan.php?hapus=<?= $row['id']; ?>"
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
            <div class="pagination">

                <?php for($i=1; $i<=$total_pages; $i++): ?>

                    <a 
                        href="?page=<?= $i; ?>&limit=<?= $limit; ?>"
                        class="<?= ($i == $page) ? 'active' : ''; ?>"
                    >
                        <?= $i; ?>
                    </a>

                <?php endfor; ?>

            </div>

        </div>

    </div>

</div>

</body>
</html>