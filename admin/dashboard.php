<?php

session_start();

if(!isset($_SESSION['role'])){

    header("Location: ../login.php");

}

if($_SESSION['role'] != 'admin'){

    header("Location: ../login.php");

}

include '../config/koneksi.php';

$produk = mysqli_query($conn,
"SELECT * FROM produk");

$total_produk = mysqli_num_rows($produk);

$pesanan = mysqli_query($conn,
"SELECT * FROM pesanan");

$total_pesanan = mysqli_num_rows($pesanan);

$penjualan = mysqli_query($conn,
"SELECT SUM(total) as total_semua FROM pesanan");

$data_penjualan = mysqli_fetch_assoc($penjualan);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Lumora</title>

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
    background:
    linear-gradient(to bottom,#fff5f8,#ffe3ec);
    overflow-x: hidden;
}

/* SIDEBAR */

.sidebar{
    width: 270px;
    height: 100vh;
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(15px);
    position: fixed;
    padding: 35px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
}

.logo{
    font-size: 34px;
    font-weight: 600;
    color: #ff2e63;
    margin-bottom: 45px;
}

.sidebar a{
    display: block;
    text-decoration: none;
    color: #444;
    padding: 15px 18px;
    border-radius: 18px;
    margin-bottom: 15px;
    font-size: 17px;
    transition: 0.3s;
}

.sidebar a:hover{
    background: linear-gradient(to right,#ff4f8b,#ff2e63);
    color: white;
    transform: translateX(5px);
}

/* CONTENT */

.content{
    margin-left: 290px;
    padding: 40px;
}

/* TOPBAR */

.topbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
}

.topbar h1{
    font-size: 42px;
    font-weight: 600;
}

.admin-box{
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(12px);
    padding: 12px 20px;
    border-radius: 18px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* CARD */

.dashboard-card{
    border: none;
    border-radius: 30px;
    padding: 35px;
    color: white;
    transition: 0.4s;
    overflow: hidden;
    position: relative;
}

.dashboard-card:hover{
    transform: translateY(-10px);
}

.dashboard-card i{
    font-size: 55px;
    opacity: 0.3;
    position: absolute;
    right: 25px;
    top: 25px;
}

.bg-pink{
    background:
    linear-gradient(to right,#ff4f8b,#ff2e63);
}

.bg-purple{
    background:
    linear-gradient(to right,#8e2de2,#4a00e0);
}

.bg-blue{
    background:
    linear-gradient(to right,#2193b0,#6dd5ed);
}

.dashboard-card h5{
    font-size: 20px;
    font-weight: 400;
}

.dashboard-card h2{
    font-size: 45px;
    font-weight: 600;
}

/* TABLE */

.table-box{
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(12px);
    padding: 30px;
    border-radius: 30px;
    margin-top: 40px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.table th{
    font-weight: 500;
}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        Lumora
    </div>

    <a href="dashboard.php">

        <i class="bi bi-grid"></i>
        Dashboard

    </a>

    <a href="produk.php">

        <i class="bi bi-bag"></i>
        Produk

    </a>

    <a href="pesanan.php">

        <i class="bi bi-receipt"></i>
        Pesanan Customer

    </a>

    <a href="riwayat_kasir.php">

        <i class="bi bi-clock-history"></i>
        Riwayat Kasir

    </a>

    <a href="../logout.php">

        <i class="bi bi-box-arrow-right"></i>
        Logout

    </a>

</div>

<!-- CONTENT -->

<div class="content">

    <div class="topbar">

        <h1>
            Dashboard Admin ✨
        </h1>

        <div class="admin-box">

            <i class="bi bi-person-circle"></i>

            <?php echo $_SESSION['nama']; ?>

        </div>

    </div>

    <!-- CARD -->

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="dashboard-card bg-pink">

                <i class="bi bi-bag"></i>

                <h5>Total Produk</h5>

                <h2>

                    <?php echo $total_produk; ?>

                </h2>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="dashboard-card bg-purple">

                <i class="bi bi-cart-check"></i>

                <h5>Total Pesanan</h5>

                <h2>

                    <?php echo $total_pesanan; ?>

                </h2>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="dashboard-card bg-blue">

                <i class="bi bi-cash-stack"></i>

                <h5>Total Penjualan</h5>

                <h2>

                    Rp
                    <?php echo number_format($data_penjualan['total_semua']); ?>

                </h2>

            </div>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-box">

        <h3 class="mb-4">
            Pesanan Terbaru ✨
        </h3>

        <table class="table">

            <tr>

                <th>No</th>
                <th>Nama</th>
                <th>Total</th>

            </tr>

            <?php

            $ambil = mysqli_query($conn,
            "SELECT * FROM pesanan
            ORDER BY id_pesanan DESC
            LIMIT 5");

            $no = 1;

            while($d = mysqli_fetch_assoc($ambil)){

            ?>

            <tr>

                <td>
                    <?php echo $no++; ?>
                </td>

                <td>
                    <?php echo $d['nama_penerima']; ?>
                </td>

                <td>

                    Rp
                    <?php echo number_format($d['total']); ?>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>