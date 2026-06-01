<?php

session_start();

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,

"DELETE FROM keranjang

WHERE id_keranjang='$id'
AND id_user='$_SESSION[id_user]'");

header("Location: keranjang.php");

?>