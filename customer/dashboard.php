<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Dashboard Customer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #fdf1f5;
        }

        .sidebar{
            width: 250px;
            height: 100vh;
            background: white;
            position: fixed;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.08);
        }

        .sidebar h2{
            color: #ff2e63;
            font-weight: bold;
        }

        .sidebar a{
            display: block;
            padding: 12px;
            margin-top: 10px;
            text-decoration: none;
            color: #333;
            border-radius: 12px;
        }

        .sidebar a:hover{
            background: #ff2e63;
            color: white;
        }

        .content{
            margin-left: 270px;
            padding: 40px;
        }

        .welcome-card{
            background: linear-gradient(to right,#ff4f8b,#ff2e63);
            color: white;
            padding: 40px;
            border-radius: 25px;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <h2>Lumora</h2>

    <a href="dashboard.php">

        <i class="bi bi-house"></i>
        Dashboard

    </a>

    <a href="produk.php">

        <i class="bi bi-bag"></i>
        Produk

    </a>

    <a href="keranjang.php">

        <i class="bi bi-cart"></i>
        Keranjang

    </a>

    <a href="riwayat.php">

        <i class="bi bi-clock-history"></i>
        Riwayat

    </a>

    <a href="../logout.php">

        <i class="bi bi-box-arrow-right"></i>
        Logout

    </a>

</div>

<div class="content">

    <div class="welcome-card">

        <h1>

            Welcome,
            <?php echo $_SESSION['nama']; ?> 💖

        </h1>

        <p>

            Selamat datang di Lumora Beauty Store.

        </p>

    </div>

</div>

</body>
</html>