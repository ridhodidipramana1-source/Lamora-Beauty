<?php

session_start();

include '../config/koneksi.php';

$query = mysqli_query($conn,

"SELECT * FROM pesanan

ORDER BY id_pesanan DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Data Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background: #fdf1f5;
        }

        .card-order{
            background: white;
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

    </style>

</head>
<body>

<div class="container py-5">

    <div class="card-order">

        <h1 class="mb-4">
            Semua Pesanan Customer
        </h1>

        <table class="table table-bordered">

            <tr>

                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Total</th>

            </tr>

            <?php
            $no = 1;

            while($data = mysqli_fetch_assoc($query)){
            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>

                <td>
                    <?php echo $data['nama_penerima']; ?>
                </td>

                <td>
                    <?php echo $data['alamat']; ?>
                </td>

                <td>
                    <?php echo $data['no_hp']; ?>
                </td>

                <td>

                    Rp.
                    <?php echo number_format($data['total']); ?>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>