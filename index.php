<?php

include 'config/koneksi.php';

$query = mysqli_query($conn,
"SELECT * FROM produk LIMIT 6");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Lumora Beauty</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #fff;
            font-family: Arial, sans-serif;
        }

        .navbar{
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .navbar-brand{
            font-size: 28px;
            font-weight: bold;
            color: #ff2e63;
        }

        .hero{
            background: linear-gradient(to right,#ffe0ea,#fff5f8);
            padding: 100px 0;
        }

        .hero h1{
            font-size: 60px;
            font-weight: bold;
        }

        .hero span{
            color: #ff2e63;
        }

        .btn-pink{
            background: #ff2e63;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
        }

        .btn-pink:hover{
            background: #ff2e63;
            color: white;
        }

        .card-produk{
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .card-produk:hover{
            transform: translateY(-5px);
        }

        .card-produk img{
            height: 250px;
            object-fit: cover;
        }

        .section-title{
            font-size: 40px;
            font-weight: bold;
        }

    </style>

</head>
<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="#">
            Lumora Beauty
        </a>

        <div>

            <a href="login.php"
            class="btn btn-outline-dark me-2">

                Login

            </a>

            <a href="register.php"
            class="btn btn-pink">

                Register

            </a>

        </div>

    </div>

</nav>

<!-- Hero -->

<section class="hero">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">

                <h1>

                    Reveal Your
                    <span>Natural Glow</span>

                </h1>

                <p class="mt-4">

                    Temukan skincare dan makeup terbaik
                    untuk kecantikan alami kamu.

                </p>

                <a href="customer/produk.php"
                class="btn btn-pink mt-3">

                    Belanja Sekarang

                </a>

            </div>

            <div class="col-md-6 text-center">

                <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=800"
                class="img-fluid rounded-4">

            </div>

        </div>

    </div>

</section>

<!-- Produk -->

<section class="py-5">

    <div class="container">

        <h2 class="text-center section-title mb-5">

            Produk Terpopuler

        </h2>

        <div class="row">

            <?php while($data = mysqli_fetch_assoc($query)) { ?>

            <div class="col-md-4 mb-4">

                <div class="card card-produk">

                    <img src="upload/<?php echo $data['gambar']; ?>">

                    <div class="card-body">

                        <h4>

                            <?php echo $data['nama_produk']; ?>

                        </h4>

                        <h5 class="text-danger">

                            Rp.
                            <?php echo number_format($data['harga']); ?>

                        </h5>

                        <p>

                            <?php echo $data['deskripsi']; ?>

                        </p>

                        <button class="btn btn-pink w-100">

                            Beli Sekarang

                        </button>

                    </div>

                </div>

            </div>

            <?php } ?>

        </div>

    </div>

</section>

</body>
</html>