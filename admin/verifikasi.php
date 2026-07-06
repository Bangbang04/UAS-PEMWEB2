<?php
include "../koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"
UPDATE transaksi
SET status='Lunas'
WHERE id_transaksi='$id'
");

mysqli_query($conn,"
UPDATE pembayaran
SET status='Valid'
WHERE id_transaksi='$id'
");

header("Location:transaksi.php");
?>