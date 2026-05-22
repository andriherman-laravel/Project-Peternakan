<?php
include '../config/koneksi.php';

/*
========================================
PROSES TAMBAH DATA
========================================
*/

if(isset($_POST['simpan'])){

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan  = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);

    $insert = mysqli_query($conn,"INSERT INTO pegawai 
    (nama,jabatan,no_hp,alamat)
    VALUES
    ('$nama','$jabatan','$no_hp','$alamat')");

    if($insert){
        echo "<script>
                alert('Data pegawai berhasil ditambahkan');
                window.location='pegawai.php';
              </script>";
    }else{
        echo "<script>
                alert('Gagal menambahkan data');
              </script>";
    }
}

/*
========================================
PROSES HAPUS
========================================
*/

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM pegawai WHERE idPrimary='$id'");

    echo "<script>
            alert('Data berhasil dihapus');
            window.location='pegawai.php';
          </script>";
}

/*
========================================
PROSES EDIT
========================================
*/

if(isset($_POST['update'])){

    $id       = $_POST['idPrimary'];
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan  = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $no_hp    = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat   = mysqli_real_escape_string($conn, $_POST['alamat']);

    $update = mysqli_query($conn,"UPDATE pegawai SET
        nama='$nama',
        jabatan='$jabatan',
        no_hp='$no_hp',
        alamat='$alamat'
        WHERE idPrimary='$id'
    ");

    if($update){
        echo "<script>
                alert('Data berhasil diupdate');
                window.location='pegawai.php';
              </script>";
    }else{
        echo "<script>
                alert('Gagal update data');
              </script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>

    <style>

        body{
            font-family: Arial;
            background:#f5f5f5;
            padding:20px;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:10px;
        }

        input, textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
        }

        button{
            padding:10px 20px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
        }

        table th, table td{
            border:1px solid #ddd;
            padding:10px;
        }

        table th{
            background:#007bff;
            color:white;
        }

        .btn-edit{
            background:orange;
            color:white;
            padding:5px 10px;
            text-decoration:none;
            border-radius:5px;
        }

        .btn-hapus{
            background:red;
            color:white;
            padding:5px 10px;
            text-decoration:none;
            border-radius:5px;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>Data Pegawai</h2>

    <?php

    $edit = false;

    if(isset($_GET['edit'])){

        $edit = true;

        $idEdit = $_GET['edit'];

        $dataEdit = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pegawai WHERE idPrimary='$idEdit'"));
    }

    ?>

    <form method="POST">

        <input type="hidden" name="idPrimary"
        value="<?= $edit ? $dataEdit['idPrimary'] : '' ?>">

        <label>Nama</label>
        <input type="text" name="nama" required
        value="<?= $edit ? $dataEdit['nama'] : '' ?>">

        <label>Jabatan</label>
        <input type="text" name="jabatan"
        value="<?= $edit ? $dataEdit['jabatan'] : '' ?>">

        <label>No HP</label>
        <input type="text" name="no_hp"
        value="<?= $edit ? $dataEdit['no_hp'] : '' ?>">

        <label>Alamat</label>
        <textarea name="alamat"><?= $edit ? $dataEdit['alamat'] : '' ?></textarea>

        <?php if($edit){ ?>

            <button type="submit" name="update">Update Data</button>

        <?php }else{ ?>

            <button type="submit" name="simpan">Simpan Data</button>

        <?php } ?>

    </form>

    <table>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php

        $no = 1;

        $query = mysqli_query($conn,"SELECT * FROM pegawai ORDER BY idPrimary DESC");

        while($data = mysqli_fetch_assoc($query)){

        ?>

        <tr>

            <td><?= $no++ ?></td>
            <td><?= $data['nama'] ?></td>
            <td><?= $data['jabatan'] ?></td>
            <td><?= $data['no_hp'] ?></td>
            <td><?= $data['alamat'] ?></td>

            <td>

                <a class="btn-edit"
                href="pegawai.php?edit=<?= $data['idPrimary'] ?>">
                Edit
                </a>

                <a class="btn-hapus"
                href="pegawai.php?hapus=<?= $data['idPrimary'] ?>"
                onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>