<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include "../koneksi.php";

// Hitung jumlah data
$game = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM game"));
$user = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM user"));
$kategori = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM kategori"));
$transaksi = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM transaksi"));

$belum = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM pembayaran
WHERE status='Belum Diverifikasi'
"));

$lunas = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM transaksi
WHERE status='Lunas'
"));
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
}

.card h2{
    font-weight:bold;
}

.navbar-brand{
    font-weight:bold;
}

.menu .btn{
    width:180px;
    margin:5px;
}

footer{
    margin-top:50px;
    text-align:center;
    color:#777;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand">
🎮 GameStore Admin
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</nav>

<div class="container mt-4">

<h2 class="mb-4 text-center">
Dashboard Admin
</h2>

<div class="row">

<div class="col-md-4 mb-3">

<div class="card bg-primary text-white shadow">

<div class="card-body text-center">

<h5>Total Game</h5>

<h2><?= $game; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card bg-success text-white shadow">

<div class="card-body text-center">

<h5>Total User</h5>

<h2><?= $user; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card bg-info text-white shadow">

<div class="card-body text-center">

<h5>Total Kategori</h5>

<h2><?= $kategori; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card bg-warning shadow">

<div class="card-body text-center">

<h5>Total Transaksi</h5>

<h2><?= $transaksi; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card bg-danger text-white shadow">

<div class="card-body text-center">

<h5>Belum Diverifikasi</h5>

<h2><?= $belum; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card bg-secondary text-white shadow">

<div class="card-body text-center">

<h5>Transaksi Lunas</h5>

<h2><?= $lunas; ?></h2>

</div>

</div>

</div>

</div>

<hr>

<div class="menu text-center">

<a href="kategori.php" class="btn btn-success">
Kategori
</a>

<a href="game.php" class="btn btn-primary">
Game
</a>

<a href="transaksi.php" class="btn btn-warning">
Transaksi
</a>

<a href="pembayaran.php" class="btn btn-info text-white">
Pembayaran
</a>

<a href="user.php" class="btn btn-dark">
User
</a>

</div>

</div>

<footer>

<hr>

<p>

Copyright © 2026 Bangbang Ramadhan 23552011177<br>

Universitas Teknologi Bandung

</p>

</footer>

</body>

</html>