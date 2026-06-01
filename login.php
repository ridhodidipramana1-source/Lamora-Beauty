<?php

session_start();
include 'config/koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'");

    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['id_user'] = $data['id_user'];

        if($data['role'] == 'admin'){

            header("Location: admin/dashboard.php");

        } elseif($data['role'] == 'kasir'){

            header("Location: kasir/dashboard.php");

        } else {

            header("Location: customer/produk.php");

        }

    } else {

        echo "<script>alert('Email atau Password salah!');</script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Login Lumora</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #fdf1f5;
            font-family: Arial, sans-serif;
        }

        .login-card{
            width: 420px;
            background: white;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-control{
            height: 55px;
            border-radius: 15px;
        }

        .btn-pink{
            background: linear-gradient(to right,#ff4f8b,#ff2e63);
            color: white;
            border: none;
            height: 55px;
            border-radius: 15px;
            font-size: 20px;
            font-weight: bold;
        }

        .btn-pink:hover{
            opacity: 0.9;
            color: white;
        }

        .icon-input{
            position: relative;
        }

        .icon-input i{
            position: absolute;
            top: 15px;
            left: 15px;
            color: gray;
        }

        .icon-input input{
            padding-left: 45px;
        }

        a{
            text-decoration: none;
        }

    </style>

</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="login-card">

        <h2 class="text-center mb-4">
            Lumora Beauty
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label>Email</label>

                <div class="icon-input">

                    <i class="bi bi-envelope"></i>

                    <input type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    required>

                </div>

            </div>

            <div class="mb-4">

                <label>Password</label>

                <div class="icon-input">

                    <i class="bi bi-lock"></i>

                    <input type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>

                </div>

            </div>

            <button type="submit"
            name="login"
            class="btn btn-pink w-100">

                Login

            </button>

        </form>

        <p class="text-center mt-3">

            Belum punya akun?

            <a href="register.php">
                Daftar
            </a>

        </p>

    </div>

</div>

</body>
</html>