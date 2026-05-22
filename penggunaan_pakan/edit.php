<?php
session_start();
include '../config/koneksi.php';

$id = $_GET['id'];

/*
========================================
AMBIL DATA
========================================
*/
$query = mysqli_query($conn,"
    SELECT * FROM penggunaan_pakan
    WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);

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
UPDATE DATA
========================================
*/
if(isset($_POST['update'])){

    $id_pakan   = $_POST['id_pakan'];
    $tanggal    = $_POST['tanggal'];
    $qtyBaru    = $_POST['qty'];
    $keterangan = mysqli_real_escape_string($conn,$_POST['keterangan']);

    /*
    ========================================
    DATA LAMA
    ========================================
    */

    $qtyLama     = $data['qty'];
    $idPakanLama = $data['id_pakan'];

    /*
    ========================================
    BALIKIN STOK LAMA
    ========================================
    */

    mysqli_query($conn,"
        UPDATE pakan
        SET stok = stok + '$qtyLama'
        WHERE id='$idPakanLama'
    ");

    /*
    ========================================
    CEK STOK BARU
    ========================================
    */

    $cekPakan = mysqli_query($conn,"
        SELECT * FROM pakan
        WHERE id='$id_pakan'
    ");

    $dataPakan = mysqli_fetch_assoc($cekPakan);

    if($qtyBaru > $dataPakan['stok']){

        // kembalikan lagi kondisi awal
        mysqli_query($conn,"
            UPDATE pakan
            SET stok = stok - '$qtyLama'
            WHERE id='$idPakanLama'
        ");

        echo "
        <script>
            alert('Stok tidak mencukupi!');
            window.location='edit.php?id=$id';
        </script>
        ";

    } else {

        /*
        ========================================
        UPDATE DATA
        ========================================
        */

        mysqli_query($conn,"
            UPDATE penggunaan_pakan SET

                id_pakan   = '$id_pakan',
                tanggal    = '$tanggal',
                qty        = '$qtyBaru',
                keterangan = '$keterangan'

            WHERE id='$id'
        ");

        /*
        ========================================
        KURANGI STOK BARU
        ========================================
        */

        mysqli_query($conn,"
            UPDATE pakan
            SET stok = stok - '$qtyBaru'
            WHERE id='$id_pakan'
        ");

        echo "
        <script>
            alert('Data berhasil diupdate');
            window.location='index.php';
        </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Penggunaan Pakan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f6f9;
}

.wrapper{
    padding:40px;
}

.card-custom{
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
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
    border-radius:12px;
    padding:12px;
}

.btn-custom{
    border-radius:12px;
    padding:10px 20px;
    font-weight:600;
}

body{
    background:#eef5f1;
}

.card-custom{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(25,135,84,0.10);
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

.btn-warning{
    background:#198754;
    border:none;
    color:white;
}

.btn-warning:hover{
    background:#157347;
    color:white;
}

.btn-secondary{
    background:#6c757d;
    border:none;
}

label{
    font-weight:600;
    color:#2c3e50;
}
</style>

</head>

<body>

<div class="wrapper">

    <div class="card-custom">

        <div class="card-header-custom">
            ✏ Edit Penggunaan Pakan
        </div>

        <div class="card-body-custom">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Pilih Pakan
                    </label>

                    <select name="id_pakan"
                            class="form-select"
                            required>

                        <?php while($p = mysqli_fetch_assoc($pakan)){ ?>

                        <option value="<?= $p['id']; ?>"

                            <?= ($p['id'] == $data['id_pakan'])
                            ? 'selected'
                            : ''; ?>>

                            <?= $p['nama_pakan']; ?>
                            -
                            <?= $p['kategori']; ?>
                            (Stok : <?= $p['stok']; ?> Kg)

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        required
                        value="<?= $data['tanggal']; ?>"
                    >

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
                        value="<?= $data['qty']; ?>"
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
                    ><?= $data['keterangan']; ?></textarea>

                </div>

                <button type="submit"
                        name="update"
                        class="btn btn-success btn-custom">

                    Update Data

                </button>

                <a href="index.php"
                   class="btn btn-secondary btn-custom">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>