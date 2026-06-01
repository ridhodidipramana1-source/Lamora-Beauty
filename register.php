<?php

include 'config/koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = mysqli_query($conn,
    "INSERT INTO users(nama,email,password,role)
    VALUES('$nama','$email','$password','$role')");

    if($query){
        echo "<script>alert('Register berhasil!');</script>";
    } else {
        echo "<script>alert('Register gagal!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Lumora</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #fdf1f5;
            font-family: Arial, sans-serif;
        }

        .register-card{
            width: 420px;
            background: white;
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-control,
        .form-select{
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

    <div class="register-card">

        <h2 class="text-center mb-4">
            Lumora Beauty
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label>Nama Lengkap</label>

                <div class="icon-input">

                    <i class="bi bi-person"></i>

                    <input type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Nama lengkap"
                    required>

                </div>

            </div>

            <div class="mb-3">

                <label>Email</label>

                <div class="icon-input">

                    <i class="bi bi-envelope"></i>

                    <input type="email"
                    name="email"
                    class="form-control"
                    placeholder="nama@email.com"
                    required>

                </div>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <div class="icon-input">

                    <i class="bi bi-lock"></i>

                    <input type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 6 karakter"
                    required>

                </div>

            </div>

            <div class="mb-4">

                <label>Pilih Role</label>

                <select name="role" class="form-select">

                    <option value="customer">Customer</option>
                    <option value="kasir">Kasir</option>
                    <option value="admin">Admin</option>

                </select>

            </div>

            <button type="submit"
            name="register"
            class="btn btn-pink w-100">

                Daftar

            </button>

        </form>

        <p class="text-center mt-3">

            Sudah punya akun?

            <a href="login.php">
                Masuk
            </a>

        </p>

    </div>

</div>

</body>
</html>