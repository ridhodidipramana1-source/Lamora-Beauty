<?php

session_start();

include '../config/koneksi.php';

$id_produk = $_GET['id'];

$produk = mysqli_query($conn,
"SELECT * FROM produk WHERE id_produk='$id_produk'");

$data = mysqli_fetch_assoc($produk);

mysqli_query($conn,

"INSERT INTO keranjang
(id_user,id_produk,nama_produk,harga,gambar,qty)

VALUES

(
'".$_SESSION['id_user']."',
'".$data['id_produk']."',
'".$data['nama_produk']."',
'".$data['harga']."',
'".$data['gambar']."',
'1'
)");

header("Location: keranjang.php");

?>