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

    <title>Kasir Lumora</title>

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
    background: linear-gradient(to bottom,#fff5f8,#ffe6ef);
    overflow-x: hidden;
}

/* NAVBAR */

.navbar{
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(15px);
    padding: 18px 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.logo{
    font-size: 34px;
    font-weight: 600;
    color: #ff2e63;
}

.menu-right a{
    text-decoration: none;
    color: #555;
    margin-left: 22px;
    font-size: 17px;
    transition: 0.3s;
}

.menu-right a:hover{
    color: #ff2e63;
}

/* TITLE */

.page-title{
    font-size: 38px;
    font-weight: 600;
    margin-bottom: 25px;
    color: #222;
}

/* SEARCH */

.search-box{
    background: rgba(255,255,255,0.85);
    border-radius: 18px;
    padding: 16px;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* CARD PRODUK */

.card-produk{
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(14px);
    border-radius: 25px;
    overflow: hidden;
    transition: 0.4s;
    border: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    cursor: pointer;
}

.card-produk:hover{
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(255,46,99,0.18);
}

.card-produk img{
    height: 220px;
    object-fit: cover;
}

.card-body{
    padding: 20px;
}

.card-body h5{
    font-size: 19px;
    font-weight: 500;
}

.harga{
    color: #ff2e63;
    font-size: 24px;
    font-weight: 600;
}

.stok{
    color: gray;
    font-size: 15px;
}

/* SIDEBAR */

.sidebar-cart{
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(14px);
    height: 100vh;
    padding: 30px;
    border-left: 1px solid rgba(255,255,255,0.4);
    box-shadow: -5px 0 15px rgba(0,0,0,0.03);
}

.cart-title{
    font-size: 30px;
    font-weight: 600;
    color: #ff2e63;
}

.empty-cart{
    color: gray;
    margin-top: 30px;
    font-size: 16px;
}

/* CART ITEM */

.cart-item{
    background: white;
    border-radius: 18px;
    padding: 15px;
    margin-bottom: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

/* TOTAL */

.total-box{
    font-size: 42px;
    font-weight: 600;
    color: #ff2e63;
}

/* BUTTON */

.btn-pink{
    background: linear-gradient(to right,#ff4f8b,#ff2e63);
    border: none;
    color: white;
    border-radius: 18px;
    padding: 16px;
    font-size: 20px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-pink:hover{
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(255,46,99,0.2);
    color: white;
}

.modal-content{
    border-radius: 25px;
}

.form-control,
.form-select{
    height: 55px;
    border-radius: 15px;
}

</style>

</head>
<body>

<nav class="navbar d-flex justify-content-between">

    <div class="logo">
        Lumora Beauty 
    </div>

    <div class="menu-right">

        <a href="dashboard.php"
        class="text-danger">

            <i class="bi bi-grid"></i>
            Dashboard

        </a>

        <a href="riwayat_kasir.php">

            <i class="bi bi-clock-history"></i>
            Riwayat

        </a>

        <a href="dashboard.php">

            <i class="bi bi-person-circle"></i>

            <?php echo $_SESSION['nama']; ?>

        </a>

        <a href="../logout.php">

            <i class="bi bi-box-arrow-right"></i>
            Keluar

        </a>

    </div>

</nav>

<div class="container-fluid">

    <div class="row">

        <!-- PRODUK -->

        <div class="col-md-8 p-4">

            <div class="page-title">
                Produk Kosmetik ✨
            </div>

            <input type="text"
            id="searchInput"
            class="form-control search-box mb-4"
            placeholder="Cari produk kosmetik..."
            onkeyup="cariProduk()">

            <div class="row">

                <?php while($data = mysqli_fetch_assoc($query)){ ?>

                <div class="col-md-3 mb-4 produk-item">

                    <div class="card card-produk"

                    onclick="tambahProduk(
                    '<?php echo $data['nama_produk']; ?>',
                    '<?php echo $data['harga']; ?>'
                    )">

                        <img src="../upload/<?php echo $data['gambar']; ?>"
                        class="card-img-top">

                        <div class="card-body">

                            <h5>

                                <?php echo $data['nama_produk']; ?>

                            </h5>

                            <div class="harga">

                                Rp <?php echo number_format($data['harga']); ?>

                            </div>

                            <div class="stok">

                                Stok:
                                <?php echo $data['stok']; ?>

                            </div>

                        </div>

                    </div>

                </div>

                <?php } ?>

            </div>

        </div>

        <!-- SIDEBAR -->

        <div class="col-md-4 sidebar-cart">

            <div class="cart-title mb-4">

                Keranjang Kasir

            </div>

            <div class="empty-cart">

                Klik produk untuk menambahkan ✨

            </div>

            <div class="mt-5">

                <h5>Total Pembayaran</h5>

                <div class="total-box">

                    Rp 0

                </div>

            </div>

            <button
            class="btn btn-pink w-100 mt-4"
            data-bs-toggle="modal"
            data-bs-target="#modalBayar">

                Proses Pembayaran

            </button>

        </div>

    </div>

</div>

<!-- MODAL PEMBAYARAN -->

<div class="modal fade"
id="modalBayar"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">

    <h4 class="modal-title">

        Pembayaran Kasir ✨

    </h4>

    <button type="button"
    class="btn-close"
    data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<form action="proses_pembayaran.php"
method="POST">

    <input type="hidden"
    name="nama_produk"
    id="nama_produk">

    <input type="hidden"
    name="harga"
    id="harga">

    <input type="hidden"
    name="qty"
    value="1">

    <input type="hidden"
    name="total"
    id="total_input">

    <div class="mb-3">

        <label class="mb-2">

            Nama Kasir

        </label>

        <input type="text"
        class="form-control"
        value="<?php echo $_SESSION['nama']; ?>"
        readonly>

    </div>

    <div class="mb-3">

        <label class="mb-2">

            Metode Pembayaran

        </label>

        <select name="metode"
        class="form-select"
        required>

            <option value="">
                -- Pilih Pembayaran --
            </option>

            <option value="Tunai">
                Tunai
            </option>

            <option value="Transfer">
                Transfer
            </option>

        </select>

    </div>

    <div class="mb-4">

        <label class="mb-2">

            Total Bayar

        </label>

        <input type="text"
        id="show_total"
        class="form-control"
        readonly>

    </div>

    <button type="submit"
    name="bayar"
    class="btn btn-pink w-100">

        Bayar Sekarang

    </button>

</form>

</div>

</div>

</div>

</div>

<script>

let total = 0;

function tambahProduk(nama,harga){

    const cart = document.querySelector('.empty-cart');

    if(cart.innerHTML.includes('Klik produk')){
        cart.innerHTML = '';
    }

    cart.innerHTML += `

    <div class="cart-item d-flex justify-content-between align-items-center">

        <div>

            <b>${nama}</b><br>

            Rp ${parseInt(harga).toLocaleString()}

        </div>

        <button class="btn btn-danger btn-sm"
        onclick="hapusProduk(this,${harga})">

            <i class="bi bi-trash"></i>

        </button>

    </div>

    `;

    total += parseInt(harga);

    updateTotal();

    document.getElementById('nama_produk').value = nama;

    document.getElementById('harga').value = harga;

    document.getElementById('total_input').value = total;

    document.getElementById('show_total').value =
    'Rp ' + total.toLocaleString();

}

function hapusProduk(button,harga){

    button.parentElement.remove();

    total -= parseInt(harga);

    updateTotal();

    document.getElementById('total_input').value = total;

    document.getElementById('show_total').value =
    'Rp ' + total.toLocaleString();

    const cart = document.querySelector('.empty-cart');

    if(cart.innerHTML.trim() == ''){

        cart.innerHTML =
        'Klik produk untuk menambahkan ✨';

    }

}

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

function updateTotal(){

    document.querySelector('.total-box').innerHTML =
    'Rp ' + total.toLocaleString();

}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>