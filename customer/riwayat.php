<?php
session_start();

include '../config/koneksi.php';

$query = mysqli_query($conn,

"SELECT * FROM pesanan

WHERE id_user='".$_SESSION['id_user']."'

ORDER BY id_pesanan DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Riwayat Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background: #fdf1f5;
        }

        .card-riwayat{
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .badge-status{
            background: #ff2e63;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
        }

    </style>

</head>
<body>

<div class="container py-5">

    <h1 class="text-center mb-5">

        Riwayat Pesanan

    </h1>

    <?php while($data = mysqli_fetch_assoc($query)) { ?>

    <div class="card-riwayat mb-4">

        <div class="d-flex justify-content-between">

            <h4>

                Pesanan #<?php echo $data['id_pesanan']; ?>

            </h4>

            <span class="badge-status">

                Berhasil

            </span>

        </div>

        <hr>

        <p>

            <strong>Nama Penerima:</strong>
            <?php echo $data['nama_penerima']; ?>

        </p>

        <p>

            <strong>Alamat:</strong>
            <?php echo $data['alamat']; ?>

        </p>

        <p>

            <strong>No HP:</strong>
            <?php echo $data['no_hp']; ?>

        </p>

        <h5 class="text-danger">

            Total:
            Rp. <?php echo number_format($data['total']); ?>

        </h5>

    </div>

    <?php } ?>

</div>

</body>
</html>