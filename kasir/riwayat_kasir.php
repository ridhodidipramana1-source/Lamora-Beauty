<?php

session_start();

include '../config/koneksi.php';

$query = mysqli_query($conn,

"SELECT * FROM pesanan_kasir
ORDER BY id_pesanan DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Riwayat Kasir</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

<style>

body{
    background: linear-gradient(to bottom,#fff5f8,#ffe6ef);
    font-family: Poppins;
}

.card-order{
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(14px);
    padding: 35px;
    border-radius: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

.title{
    font-size: 35px;
    font-weight: 600;
    margin-bottom: 30px;
    color: #ff2e63;
}

.table{
    overflow: hidden;
    border-radius: 20px;
}

thead{
    background: linear-gradient(to right,#ff4f8b,#ff2e63);
    color: white;
}

.table td,
.table th{
    vertical-align: middle;
}

.badge-kasir{
    background: #ffe5ee;
    color: #ff2e63;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 14px;
}

</style>

</head>
<body>

<div class="container py-5">

    <div class="card-order">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div class="title">
                Riwayat Transaksi Kasir ✨
            </div>

            <a href="dashboard.php"
            class="btn btn-dark">

                Kembali

            </a>

        </div>

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Kasir</th>
                    <th>Tanggal</th>

                </tr>

            </thead>

            <tbody>

                <?php
                $no = 1;

                while($data = mysqli_fetch_assoc($query)){
                ?>

                <tr>

                    <td>

                        <?php echo $no++; ?>

                    </td>

                    <td>

                        <?php echo $data['nama_produk']; ?>

                    </td>

                    <td>

                        Rp
                        <?php echo number_format($data['harga']); ?>

                    </td>

                    <td>

                        <?php echo $data['qty']; ?>

                    </td>

                    <td>

                        <b>

                        Rp
                        <?php echo number_format($data['total']); ?>

                        </b>

                    </td>

                    <td>

                        <span class="badge-kasir">

                            <?php echo $data['nama_kasir']; ?>

                        </span>

                    </td>

                    <td>

                        <?php echo $data['tanggal']; ?>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>