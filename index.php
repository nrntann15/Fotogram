<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Fotogram Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Poppins',sans-serif;
    background:#f3f4f6;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#fff;
    position:fixed;
    left:0;
    top:0;
    padding:30px 20px;
    box-shadow:2px 0 10px rgba(0,0,0,0.1);
}

.logo{
    font-size:30px;
    font-weight:700;
    color:#E1306C;
    margin-bottom:40px;
}

.menu a{
    display:block;
    padding:15px;
    margin-bottom:10px;
    border-radius:12px;
    text-decoration:none;
    color:#333;
    transition:0.3s;
}

.menu a:hover{
    background:#E1306C;
    color:white;
}

.content{
    margin-left:270px;
    padding:40px;
}

.card-dashboard{
    border:none;
    border-radius:20px;
    color:white;
    padding:30px;
    transition:0.3s;
}

.card-dashboard:hover{
    transform:translateY(-5px);
}

.bg-pink{
    background:#E1306C;
}

.bg-blue{
    background:#405DE6;
}

.bg-purple{
    background:#833AB4;
}

.bg-orange{
    background:#F77737;
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
📸 Fotogram
</div>

<div class="menu">

<a href="pelanggan/index.php">
<i class="bi bi-people"></i>
Data Pelanggan
</a>

<a href="paket/index.php">
<i class="bi bi-camera"></i>
Data Paket
</a>

<a href="pemesanan/index.php">
<i class="bi bi-cart"></i>
Pemesanan
</a>

<a href="pembayaran/index.php">
<i class="bi bi-credit-card"></i>
Pembayaran
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

</div>

<div class="content">

<h2 class="mb-4">
Selamat Datang di Fotogram 📸
</h2>

<div class="row g-4">

<div class="col-md-3">

<div class="card-dashboard bg-pink">

<h1>
<i class="bi bi-people"></i>
</h1>

<h4>Pelanggan</h4>

<p>Kelola data pelanggan</p>

</div>

</div>

<div class="col-md-3">

<div class="card-dashboard bg-blue">

<h1>
<i class="bi bi-camera"></i>
</h1>

<h4>Paket Foto</h4>

<p>Kelola paket foto</p>

</div>

</div>

<div class="col-md-3">

<div class="card-dashboard bg-purple">

<h1>
<i class="bi bi-cart"></i>
</h1>

<h4>Pemesanan</h4>

<p>Kelola transaksi</p>

</div>

</div>

<div class="col-md-3">

<div class="card-dashboard bg-orange">

<h1>
<i class="bi bi-credit-card"></i>
</h1>

<h4>Pembayaran</h4>

<p>Kelola pembayaran</p>

</div>

</div>

</div>

</div>

</body>
</html>