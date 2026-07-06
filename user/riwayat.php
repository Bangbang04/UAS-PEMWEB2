<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}

$id_user=$_SESSION['user'];

$data=mysqli_query($conn,"
SELECT *
FROM transaksi
WHERE id_user='$id_user'
ORDER BY id_transaksi DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Riwayat Pembelian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Riwayat Pembelian</h2>

<a href="home.php" class="btn btn-secondary mb-3">

Kembali

</a>

<table class="table table-bordered">

<tr class="table-dark">

<th>No</th>

<th>Tanggal</th>

<th>Total</th>

<th>Status</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['tanggal']; ?></td>

<td>

Rp <?= number_format($d['total']); ?>

</td>

<td>

<?= $d['status']; ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>