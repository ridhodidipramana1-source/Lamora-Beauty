<?php
session_start();

include '../config/koneksi.php';

$query = mysqli_query($conn,

"SELECT * FROM keranjang

WHERE id_user='".$_SESSION['id_user']."'");

$total = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Keranjang Belanja</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background: #fdf1f5;
        }

        .card-cart{
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .produk-img{
            width: 100px;
            border-radius: 15px;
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

    <h1 class="mb-5 text-center">
        Keranjang Belanja
    </h1>

    <?php while($data = mysqli_fetch_assoc($query)) {

        $subtotal = $data['harga'] * $data['qty'];

        $total += $subtotal;

    ?>

    <div class="card-cart mb-4">

        <div class="row align-items-center">

            <div class="col-md-2">

                <img src="../upload/<?php echo $data['gambar']; ?>"
                class="produk-img">

            </div>

            <div class="col-md-3">

                <h4>

                    <?php echo $data['nama_produk']; ?>

                </h4>

            </div>

            <div class="col-md-2">

                Rp.
                <?php echo number_format($data['harga']); ?>

            </div>

            <div class="col-md-2">

                Qty:
                <?php echo $data['qty']; ?>

            </div>

            <div class="col-md-3 text-end">

                <h5 class="text-danger">

                    Rp.
                    <?php echo number_format($subtotal); ?>

                </h5>

                <a href="hapus_keranjang.php?id=<?php echo $data['id_keranjang']; ?>"
                class="btn btn-danger btn-sm mt-2">

                    Hapus

                </a>

            </div>

        </div>

    </div>

    <?php } ?>

    <div class="card-cart">

        <h3>

            Total Belanja:
            <span class="text-danger">

                Rp.
                <?php echo number_format($total); ?>

            </span>

        </h3>

        <a href="checkout.php"
        class="btn btn-pink mt-3">

            Checkout

        </a>

    </div>

</div>

</body>
</html>