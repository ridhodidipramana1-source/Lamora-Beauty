<?php

session_start();

include '../config/koneksi.php';

$query = mysqli_query($conn,
"SELECT * FROM produk");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Lumora Beauty</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
    font-family: 'Poppins', sans-serif;
}

body{
    background: linear-gradient(to bottom,#fff5f8,#ffe3ec);
    min-height: 100vh;
}

/* NAVBAR */

.navbar{
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(255,255,255,0.3);
    padding: 18px;
}

.navbar-brand{
    font-size: 32px;
    font-weight: 600;
    color: #ff2e63 !important;
    letter-spacing: 1px;
}

.search-box{
    width: 420px;
    border-radius: 15px;
    border: none;
    padding: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

/* BUTTON */

.btn-pink{
    background: linear-gradient(to right,#ff4f8b,#ff2e63);
    border: none;
    color: white;
    border-radius: 14px;
    padding: 10px 18px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-pink:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(255,46,99,0.3);
    color: white;
}

.btn-dark,
.btn-secondary,
.btn-outline-danger{
    border-radius: 14px;
    padding: 10px 18px;
}

/* HERO */

.hero{
    margin-top: 40px;
    padding: 70px;
    border-radius: 35px;
    background: linear-gradient(to right,#ff4f8b,#ff2e63);
    color: white;
    position: relative;
    overflow: hidden;
}

.hero::before{
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
    top: -100px;
    right: -80px;
}

.hero h1{
    font-size: 60px;
    font-weight: 600;
}

.hero p{
    font-size: 18px;
    width: 60%;
}

/* CARD PRODUK */

.card-produk{
    border: none;
    border-radius: 28px;
    overflow: hidden;
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(12px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: 0.4s;
}

.card-produk:hover{
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 15px 35px rgba(255,46,99,0.2);
}

.card-produk img{
    height: 260px;
    object-fit: cover;
}

.card-body{
    padding: 20px;
}

.card-body h5{
    font-weight: 500;
}

.price{
    color: #ff2e63;
    font-size: 22px;
    font-weight: 600;
}

/* TITLE */

.section-title{
    font-size: 35px;
    font-weight: 600;
    margin-bottom: 25px;
}

/* RESPONSIVE */

@media(max-width:768px){

    .hero{
        padding: 40px;
    }

    .hero h1{
        font-size: 38px;
    }

    .hero p{
        width: 100%;
    }

    .search-box{
        width: 100%;
    }

}

    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="#">
            Lumora
        </a>

        <form class="d-flex">

            <input type="text"
            id="searchInput"
            class="form-control search-box me-2"
            placeholder="Cari skincare atau makeup..."
            onkeyup="cariProduk()">

            <button class="btn btn-pink"
            type="button">

                <i class="bi bi-search"></i>

            </button>

        </form>

        <div>

            <a href="dashboard.php"
            class="btn btn-secondary me-2">

                Dashboard

            </a>

            <a href="keranjang.php"
            class="btn btn-pink me-2">

                <i class="bi bi-cart"></i>

            </a>

            <a href="riwayat.php"
            class="btn btn-dark me-2">

                Pesanan

            </a>

            <a href="../logout.php"
            class="btn btn-outline-danger">

                Logout

            </a>

        </div>

    </div>

</nav>

<div class="container">

    <div class="hero">

        <h1>
            Glow Your Beauty ✨
        </h1>

        <p class="mt-3">

            Temukan skincare dan makeup terbaik
            untuk tampil lebih percaya diri.

        </p>

    </div>

    <div class="mt-5">

        <h2 class="section-title">
            Produk Best Seller ✨
        </h2>

    </div>

    <div class="row mt-4">

        <?php while($data = mysqli_fetch_assoc($query)){ ?>

        <div class="col-md-3 mb-4 produk-item">

            <div class="card card-produk">

                <img src="../upload/<?php echo $data['gambar']; ?>"
                class="card-img-top">

                <div class="card-body">

                    <h5>

                        <?php echo $data['nama_produk']; ?>

                    </h5>

                    <p class="price">

                        Rp.
                        <?php echo number_format($data['harga']); ?>

                    </p>

                    <a href="masuk_keranjang.php?id=<?php echo $data['id_produk']; ?>"
                    class="btn btn-pink w-100">

                        <i class="bi bi-cart-plus"></i>
                        Tambah Keranjang

                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<script>

function cariProduk(){

    let input =
    document.getElementById('searchInput')
    .value.toLowerCase();

    let produk =
    document.querySelectorAll('.produk-item');

    produk.forEach(function(item){

        let nama =
        item.innerText.toLowerCase();

        if(nama.includes(input)){

            item.style.display = 'block';

        } else {

            item.style.display = 'none';

        }

    });

}

</script>

</body>
</html>