<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}

$id_user = $_SESSION['user'];

// Tambah ke keranjang
if(isset($_GET['id'])){

    $id_game = $_GET['id'];

    $cek = mysqli_query($conn,"SELECT * FROM keranjang
    WHERE id_user='$id_user' AND id_game='$id_game'");

    if(mysqli_num_rows($cek)>0){

        mysqli_query($conn,"UPDATE keranjang
        SET jumlah=jumlah+1
        WHERE id_user='$id_user' AND id_game='$id_game'");

    }else{

        mysqli_query($conn,"INSERT INTO keranjang(id_user,id_game,jumlah)
        VALUES('$id_user','$id_game',1)");

    }

    header("Location:keranjang.php");
    exit;
}

// Hapus item
if(isset($_GET['hapus'])){

    $hapus = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM keranjang
    WHERE id_keranjang='$hapus'");

    header("Location:keranjang.php");
    exit;
}

$data=mysqli_query($conn,"
SELECT
keranjang.*,
game.nama_game,
game.harga,
game.gambar
FROM keranjang
JOIN game
ON game.id_game=keranjang.id_game
WHERE id_user='$id_user'
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Keranjang Belanja</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Keranjang Belanja</h2>

<a href="home.php" class="btn btn-secondary mb-3">
← Kembali
</a>

<table class="table table-bordered">

<tr class="table-dark">

<th>Gambar</th>
<th>Game</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Subtotal</th>
<th>Aksi</th>

</tr>

<?php

$total=0;

while($d=mysqli_fetch_array($data)){

$subtotal=$d['harga']*$d['jumlah'];

$total+=$subtotal;

?>

<tr>

<td width="120">

<img
src="../assets/images/<?php echo $d['gambar'];?>"
width="100">

</td>

<td>

<?php echo $d['nama_game']; ?>

</td>

<td>

Rp <?php echo number_format($d['harga']); ?>

</td>

<td>

<?php echo $d['jumlah']; ?>

</td>

<td>

Rp <?php echo number_format($subtotal); ?>

</td>

<td>

<a
href="?hapus=<?php echo $d['id_keranjang'];?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

<tr class="table-success">

<th colspan="4">

Total

</th>

<th>

Rp <?php echo number_format($total);?>

</th>

<th></th>

</tr>

</table>

<a href="checkout.php" class="btn btn-success">

Checkout

</a>

</div>

</body>
</html>