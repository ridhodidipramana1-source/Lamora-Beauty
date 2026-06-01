<?php

include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../upload/".$gambar);

    $query = mysqli_query($conn,
    "INSERT INTO produk
    (nama_produk,harga,stok,gambar,deskripsi)

    VALUES

    ('$nama_produk',
    '$harga',
    '$stok',
    '$gambar',
    '$deskripsi')");

    if($query){

        echo "<script>alert('Produk berhasil ditambah!');</script>";

    } else {

        echo "<script>alert('Produk gagal ditambah!');</script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Tambah Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background: #fdf1f5;
        }

        .card-form{
            width: 600px;
            background: white;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .btn-pink{
            background: #ff2e63;
            color: white;
            border: none;
        }

    </style>

</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card-form">

        <h2 class="text-center mb-4">
            Tambah Produk Kosmetik
        </h2>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">

                <label>Nama Produk</label>

                <input type="text"
                name="nama_produk"
                class="form-control"
                required>

            </div>

            <div class="mb-3">

                <label>Harga</label>

                <input type="number"
                name="harga"
                class="form-control"
                required>

            </div>

            <div class="mb-3">

                <label>Stok</label>

                <input type="number"
                name="stok"
                class="form-control"
                required>

            </div>

            <div class="mb-3">

                <label>Gambar Produk</label>

                <input type="file"
                name="gambar"
                class="form-control"
                required>

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea
                name="deskripsi"
                class="form-control"></textarea>

            </div>

            <button type="submit"
            name="simpan"
            class="btn btn-pink w-100">

                Simpan Produk

            </button>

        </form>

    </div>

</div>

</body>
</html>