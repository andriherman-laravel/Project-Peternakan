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

$limit  = $view;
$offset = ($halaman - 1) * $limit;

/*
========================================
SIMPAN DATA
========================================
*/
if(isset($_POST['simpan'])){

    $tanggal       = $_POST['tanggal'];
    $arus_kas      = $_POST['arus_kas'];
    $kategori      = mysqli_real_escape_string($conn, $_POST['kategori']);
    $qty           = $_POST['qty'];
    $satuan        = mysqli_real_escape_string($conn, $_POST['satuan']);
    $harga_satuan  = $_POST['harga_satuan'];
    $keterangan    = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $total_nominal = $qty * $harga_satuan;

    mysqli_query($conn,"
        INSERT INTO keuangan
        (
            tanggal,
            arus_kas,
            kategori,
            qty,
            satuan,
            harga_satuan,
            total_nominal,
            keterangan
        )

        VALUES
        (
            '$tanggal',
            '$arus_kas',
            '$kategori',
            '$qty',
            '$satuan',
            '$harga_satuan',
            '$total_nominal',
            '$keterangan'
        )
    ");

    echo "
    <script>
        alert('Data keuangan berhasil disimpan');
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
        DELETE FROM keuangan
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location='index.php';
    </script>
    ";
}

/*
========================================
TOTAL DATA
========================================
*/

$totalDataQuery = mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM keuangan
");

$totalData = mysqli_fetch_assoc($totalDataQuery)['total'];

$totalHalaman = ceil($totalData / $limit);

/*
========================================
AMBIL DATA
========================================
*/
$data = mysqli_query($conn,"
    SELECT * FROM keuangan
    ORDER BY id DESC
    LIMIT $limit OFFSET $offset
");

/*
========================================
TOTAL KEUANGAN
========================================
*/
$masuk = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(total_nominal) as total
    FROM keuangan
    WHERE arus_kas='Masuk'
"));

$keluar = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(total_nominal) as total
    FROM keuangan
    WHERE arus_kas='Keluar'
"));

$totalMasuk  = $masuk['total'] ?? 0;
$totalKeluar = $keluar['total'] ?? 0;
$saldo       = $totalMasuk - $totalKeluar;

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Keuangan</title>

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
            background: linear-gradient(135deg,#6f42c1,#0d6efd);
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

        .summary-box{
            border-radius: 18px;
            padding: 25px;
            color: white;
            margin-bottom: 20px;
        }

        .summary-title{
            font-size: 15px;
            opacity: 0.9;
        }

        .summary-value{
            font-size: 28px;
            font-weight: 700;
            margin-top: 10px;
        }

        .bg-masuk{
            background: linear-gradient(135deg,#198754,#20c997);
        }

        .bg-keluar{
            background: linear-gradient(135deg,#dc3545,#fd7e14);
        }

        .bg-saldo{
            background: linear-gradient(135deg,#0d6efd,#0dcaf0);
        }

        .table thead{
            background: #6f42c1;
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

        .badge-masuk{
            background: #198754;
            color: white;
            padding: 8px 14px;
            border-radius: 50px;
            font-size: 12px;
        }

        .badge-keluar{
            background: #dc3545;
            color: white;
            padding: 8px 14px;
            border-radius: 50px;
            font-size: 12px;
        }

        .pagination .page-link{
            border-radius:10px;
            margin:0 3px;
            color:#6f42c1;
        }

        .pagination .active .page-link{
            background:#6f42c1;
            border-color:#6f42c1;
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
        💰 Data Keuangan
    </h1>

    <!-- Tombol Dashboard -->
    <div class="mb-4">

        <a href="../dashboard/index.php" class="btn btn-dark btn-custom">
            ← Kembali ke Dashboard
        </a>

    </div>

    <!-- SUMMARY -->
    <div class="row">

        <div class="col-md-4">

            <div class="summary-box bg-masuk">

                <div class="summary-title">
                    Total Kas Masuk
                </div>

                <div class="summary-value">
                    Rp <?= number_format($totalMasuk); ?>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="summary-box bg-keluar">

                <div class="summary-title">
                    Total Kas Keluar
                </div>

                <div class="summary-value">
                    Rp <?= number_format($totalKeluar); ?>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="summary-box bg-saldo">

                <div class="summary-title">
                    Saldo Akhir
                </div>

                <div class="summary-value">
                    Rp <?= number_format($saldo); ?>
                </div>

            </div>

        </div>

    </div>

    <!-- FORM -->
    <div class="card-custom">

        <div class="card-header-custom">
            ➕ Tambah Data Keuangan
        </div>

        <div class="card-body-custom">

            <form method="POST">

                <div class="row">

                    <div class="col-md-4 mb-3">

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

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Arus Kas
                        </label>

                        <select 
                            name="arus_kas" 
                            id="arus_kas"
                            class="form-select" 
                            required
                            onchange="ubahKategori()"
                        >

                            <option value="">
                                -- Pilih --
                            </option>

                            <option value="Masuk">
                                Kas Masuk
                            </option>

                            <option value="Keluar">
                                Kas Keluar
                            </option>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select 
                            name="kategori"
                            id="kategori"
                            class="form-select"
                            required
                        >

                            <option value="">
                                -- Pilih Arus Kas Dulu --
                            </option>

                        </select>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Qty
                        </label>

                        <input 
                            type="number"
                            name="qty"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Satuan
                        </label>

                        <input 
                            type="text"
                            name="satuan"
                            class="form-control"
                            placeholder="Kg / Box / Ekor"
                            required
                        >

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Harga Satuan
                        </label>

                        <input 
                            type="number"
                            name="harga_satuan"
                            class="form-control"
                            placeholder="Masukkan harga"
                            required
                        >

                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Keterangan
                    </label>

                    <textarea 
                        name="keterangan"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan keterangan transaksi"
                    ></textarea>

                </div>

                <button type="submit" name="simpan" class="btn btn-primary btn-custom">
                    Simpan Data
                </button>

            </form>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card-custom">

        <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">

            <span>📋 Data Transaksi Keuangan</span>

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
                        <th>Arus Kas</th>
                        <th>Kategori</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Keterangan</th>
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

                            <?php if($row['arus_kas'] == 'Masuk'){ ?>

                                <span class="badge-masuk">
                                    Kas Masuk
                                </span>

                            <?php } else { ?>

                                <span class="badge-keluar">
                                    Kas Keluar
                                </span>

                            <?php } ?>

                        </td>

                        <td>
                            <?= $row['kategori']; ?>
                        </td>

                        <td>
                            <?= rtrim(rtrim(number_format($row['qty'],2,'.',''),'0'),'.'); ?>
                            <?= $row['satuan']; ?>
                        </td>

                        <td>
                            Rp <?= number_format($row['harga_satuan']); ?>
                        </td>

                        <td>
                            <strong>
                                Rp <?= number_format($row['total_nominal']); ?>
                            </strong>
                        </td>

                        <td>
                            <?= $row['keterangan']; ?>
                        </td>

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

<script>

function ubahKategori(){

    let arusKas = document.getElementById('arus_kas').value;

    let kategori = document.getElementById('kategori');

    kategori.innerHTML = '';

    // KAS MASUK
    if(arusKas == 'Masuk'){

        let dataMasuk = [

            'Penjualan Telur',
            'Penjualan Ayam Afkir',
            'Penjualan Kotoran',
            'Penjualan Lainnya'

        ];

        kategori.innerHTML += `
            <option value="">
                -- Pilih Kategori --
            </option>
        `;

        dataMasuk.forEach(function(item){

            kategori.innerHTML += `
                <option value="${item}">
                    ${item}
                </option>
            `;

        });

    }

    // KAS KELUAR
    else if(arusKas == 'Keluar'){

        let dataKeluar = [

            'Biaya Pakan',
            'Biaya Gaji',
            'Biaya Listrik',
            'Biaya Obat & Vaksin',
            'Biaya Maintenance',
            'Biaya Lain-lain'

        ];

        kategori.innerHTML += `
            <option value="">
                -- Pilih Kategori --
            </option>
        `;

        dataKeluar.forEach(function(item){

            kategori.innerHTML += `
                <option value="${item}">
                    ${item}
                </option>
            `;

        });

    }

}

</script>

</body>
</html>