<?php

session_start();

include '../config/koneksi.php';

if(isset($_POST['bayar'])){

    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $qty = $_POST['qty'];
    $total = $_POST['total'];

    $kasir = $_SESSION['nama'];

    mysqli_query($conn,

    "INSERT INTO pesanan_kasir
    (nama_produk,harga,qty,total,nama_kasir)

    VALUES

    ('$nama_produk',
    '$harga',
    '$qty',
    '$total',
    '$kasir')");

    echo "<script>

    alert('Pembayaran berhasil!');

    window.location='dashboard.php';

    </script>";

}

?>