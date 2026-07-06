<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}

$id_user = $_SESSION['user'];

$data = mysqli_query($conn,"
SELECT
keranjang.*,
game.nama_game,
game.harga
FROM keranjang
JOIN game
ON game.id_game=keranjang.id_game
WHERE keranjang.id_user='$id_user'
");

$total = 0;

while($d=mysqli_fetch_assoc($data)){
    $total += $d['harga'] * $d['jumlah'];
}

if(isset($_POST['checkout'])){

    $tanggal = date("Y-m-d");

    mysqli_query($conn,"
    INSERT INTO transaksi
    (id_user,tanggal,total,status)
    VALUES
    ('$id_user','$tanggal','$total','Menunggu')
    ");

    $id_transaksi = mysqli_insert_id($conn);

    $keranjang = mysqli_query($conn,"
    SELECT
    keranjang.*,
    game.harga
    FROM keranjang
    JOIN game
    ON game.id_game=keranjang.id_game
    WHERE keranjang.id_user='$id_user'
    ");

    while($k=mysqli_fetch_assoc($keranjang)){

        $subtotal = $k['harga'] * $k['jumlah'];

        mysqli_query($conn,"
        INSERT INTO detail_transaksi
        (id_transaksi,id_game,jumlah,subtotal)
        VALUES
        ('$id_transaksi',
        '".$k['id_game']."',
        '".$k['jumlah']."',
        '$subtotal')
        ");

        mysqli_query($conn,"
        UPDATE game
        SET stok = stok-".$k['jumlah']."
        WHERE id_game='".$k['id_game']."'
        ");

    }

    mysqli_query($conn,"
    DELETE FROM keranjang
    WHERE id_user='$id_user'
    ");

    header("Location:upload.php?id=".$id_transaksi);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Checkout</h2>

<div class="card shadow">

<div class="card-body">

<h4>Total Pembayaran</h4>

<h2 class="text-success">

Rp <?php echo number_format($total); ?>

</h2>

<hr>

<p>

Silakan transfer ke rekening berikut:

</p>

<ul>

<li>BCA : 83102658960</li>

<li>BRI : 975318953218</li>

<li>Atas Nama : GameStore</li>

</ul>

<form method="POST">

<button
name="checkout"
class="btn btn-success">

Konfirmasi Checkout

</button>

<a href="keranjang.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>