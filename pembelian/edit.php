    <?php
    session_start();
    include '../config/koneksi.php';

    $id = $_GET['id'];

    /*
    ========================================
    AMBIL DATA LAMA
    ========================================
    */

    $query = mysqli_query($conn,"
    SELECT * FROM pembelian
    WHERE id='$id'
    ");

    $data = mysqli_fetch_assoc($query);

    /*
    ========================================
    UPDATE DATA
    ========================================
    */

    if(isset($_POST['update'])){

        $id_pakan = $_POST['id_pakan'];
        $tanggal  = $_POST['tanggal'];
        $qty      = $_POST['qty'];
        $harga    = $_POST['harga'];

        $total = $qty * $harga;

        /*
        ========================================
        KEMBALIKAN STOK LAMA
        ========================================
        */

        mysqli_query($conn,"
        UPDATE pakan
        SET stok = stok - '$data[qty]'
        WHERE id='$data[id_pakan]'
        ");

        /*
        ========================================
        TAMBAH STOK BARU
        ========================================
        */

        mysqli_query($conn,"
        UPDATE pakan
        SET stok = stok + '$qty'
        WHERE id='$id_pakan'
        ");

        /*
        ========================================
        UPDATE PEMBELIAN
        ========================================
        */

        mysqli_query($conn,"
        UPDATE pembelian SET

            id_pakan='$id_pakan',
            tanggal='$tanggal',
            qty='$qty',
            harga='$harga',
            total='$total'

        WHERE id='$id'
        ");

        echo "
        <script>
            alert('Data berhasil diupdate');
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
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pembelian</title>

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
        max-width:700px;
        margin:auto;
    }

    .card-header-custom{
        background:linear-gradient(135deg,#0d6efd,#0dcaf0);
        color:white;
        padding:18px 25px;
        font-size:20px;
        font-weight:600;
    }

    .card-body-custom{
        background:white;
        padding:25px;
    }

    .form-label{
        font-weight:600;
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

    </style>

    </head>

    <body>

    <div class="wrapper">

        <div class="card-custom">

            <div class="card-header-custom">
                ✏ Edit Pembelian Pakan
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

                                <?= ($data['id_pakan'] == $p['id']) ? 'selected' : ''; ?>>

                                    <?= $p['nama_pakan']; ?>
                                    (<?= $p['kategori']; ?>)

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Tanggal
                        </label>

                        <input type="date"
                            name="tanggal"
                            class="form-control"
                            value="<?= $data['tanggal']; ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Qty
                        </label>

                        <input type="number"
                            name="qty"
                            class="form-control"
                            value="<?= $data['qty']; ?>"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Harga / Kg
                        </label>

                        <input type="number"
                            name="harga"
                            class="form-control"
                            value="<?= $data['harga']; ?>"
                            required>

                    </div>

                    <button type="submit"
                            name="update"
                            class="btn btn-primary btn-custom">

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