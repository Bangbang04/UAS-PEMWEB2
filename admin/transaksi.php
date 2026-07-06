<?php
session_start();
include "../koneksi.php";

$data=mysqli_query($conn,"
SELECT
transaksi.*,
user.nama
FROM transaksi
JOIN user
ON user.id_user=transaksi.id_user
ORDER BY transaksi.id_transaksi DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Data Transaksi</h2>

<table class="table table-bordered">

<tr class="table-dark">

<th>No</th>

<th>User</th>

<th>Total</th>

<th>Status</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama']; ?></td>

<td>Rp <?= number_format($d['total']); ?></td>

<td><?= $d['status']; ?></td>

<td>

<a
href="verifikasi.php?id=<?= $d['id_transaksi']; ?>"
class="btn btn-success btn-sm">

Verifikasi

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>