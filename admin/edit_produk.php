<?php

include '../config/koneksi.php';

$id = $_GET['id'];

$produk = mysqli_query($conn,
"SELECT * FROM produk WHERE id_produk='$id'");

$data = mysqli_fetch_assoc($produk);

if(isset($_POST['update'])){

    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    mysqli_query($conn,
    "UPDATE produk SET

    nama_produk='$nama_produk',
    harga='$harga',
    stok='$stok',
    deskripsi='$deskripsi'

    WHERE id_produk='$id'");

    header("Location: produk.php");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>
<body style="background:#fdf1f5;">

<div class="container py-5">

    <div class="card p-4 shadow rounded-4">

        <h2 class="mb-4">
            Edit Produk
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label>Nama Produk</label>

                <input type="text"
                name="nama_produk"
                class="form-control"

                value="<?php echo $data['nama_produk']; ?>">

            </div>

            <div class="mb-3">

                <label>Harga</label>

                <input type="number"
                name="harga"
                class="form-control"

                value="<?php echo $data['harga']; ?>">

            </div>

            <div class="mb-3">

                <label>Stok</label>

                <input type="number"
                name="stok"
                class="form-control"

                value="<?php echo $data['stok']; ?>">

            </div>

            <div class="mb-3">

                <label>Deskripsi</label>

                <textarea
                name="deskripsi"
                class="form-control"><?php echo $data['deskripsi']; ?></textarea>

            </div>

            <button type="submit"
            name="update"
            class="btn btn-primary">

                Update Produk

            </button>

        </form>

    </div>

</div>

</body>
</html>