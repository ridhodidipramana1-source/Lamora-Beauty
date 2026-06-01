<?php

include '../config/koneksi.php';

$query = mysqli_query($conn,
"SELECT * FROM produk");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Data Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background: #fdf1f5;
        }

        .table-card{
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .produk-img{
            width: 80px;
            border-radius: 10px;
        }

        .btn-pink{
            background: #ff2e63;
            color: white;
            border: none;
        }

    </style>

</head>
<body>

<div class="container py-5">

    <div class="table-card">

        <div class="d-flex justify-content-between mb-4">

            <h2>Data Produk</h2>

            <a href="tambah_produk.php"
            class="btn btn-pink">

                + Tambah Produk

            </a>

        </div>

        <table class="table table-bordered">

            <tr>

                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>

            </tr>

            <?php
            $no = 1;

            while($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>

                <td><?php echo $no++; ?></td>

                <td>

                    <img src="../upload/<?php echo $data['gambar']; ?>"
                    class="produk-img">

                </td>

                <td>

                    <?php echo $data['nama_produk']; ?>

                </td>

                <td>

                    Rp.
                    <?php echo number_format($data['harga']); ?>

                </td>

                <td>

                    <?php echo $data['stok']; ?>

                </td>

                <td>

                    <a href="edit_produk.php?id=<?php echo $data['id_produk']; ?>"
                    class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <a href="hapus_produk.php?id=<?php echo $data['id_produk']; ?>"
                    class="btn btn-danger btn-sm">

                        Hapus

                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>