<?php
session_start();

include '../config/koneksi.php';

$query = mysqli_query($conn,

"SELECT * FROM keranjang

WHERE id_user='".$_SESSION['id_user']."'");

$total = 0;

while($data = mysqli_fetch_assoc($query)){

    $subtotal = $data['harga'] * $data['qty'];

    $total += $subtotal;

}

if(isset($_POST['checkout'])){

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    mysqli_query($conn,

    "INSERT INTO pesanan
    (id_user,nama_penerima,alamat,no_hp,total)

    VALUES

    (
    '".$_SESSION['id_user']."',
    '$nama',
    '$alamat',
    '$no_hp',
    '$total'
    )");

    mysqli_query($conn,

    "DELETE FROM keranjang

    WHERE id_user='".$_SESSION['id_user']."'");

    echo "<script>

    alert('Checkout berhasil!');

    window.location='riwayat.php';

    </script>";

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background: #fdf1f5;
        }

        .card-checkout{
            background: white;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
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

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card-checkout">

                <h2 class="mb-4 text-center">
                    Checkout Pesanan
                </h2>

                <form method="POST">

                    <div class="mb-3">

                        <label>Nama Penerima</label>

                        <input type="text"
                        name="nama"
                        class="form-control"
                        required>

                    </div>

                    <div class="mb-3">

                        <label>Alamat</label>

                        <textarea
                        name="alamat"
                        class="form-control"
                        required></textarea>

                    </div>

                    <div class="mb-3">

                        <label>No HP</label>

                        <input type="text"
                        name="no_hp"
                        class="form-control"
                        required>

                    </div>

                    <h4 class="mb-4">

                        Total:
                        <span class="text-danger">

                            Rp.
                            <?php echo number_format($total); ?>

                        </span>

                    </h4>

                    <button type="submit"
                    name="checkout"
                    class="btn btn-pink w-100">

                        Checkout Sekarang

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>