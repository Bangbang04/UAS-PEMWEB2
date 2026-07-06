<?php
session_start();
include "../koneksi.php";

$data=mysqli_query($conn,"
SELECT transaksi.*,user.nama
FROM transaksi
JOIN user
ON user.id_user=transaksi.id_user
ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Laporan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body onload="window.print()">

<div class="container">

<h2 class="text-center">

LAPORAN TRANSAKSI GAMESTORE

</h2>

<table class="table table-bordered">

<tr>

<th>No</th>

<th>Nama</th>

<th>Tanggal</th>

<th>Total</th>

<th>Status</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama']; ?></td>

<td><?= $d['tanggal']; ?></td>

<td>Rp <?= number_format($d['total']); ?></td>

<td><?= $d['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>