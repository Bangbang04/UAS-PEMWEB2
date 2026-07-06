<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

include "../koneksi.php";

$data = mysqli_query($conn,"
SELECT
pembayaran.*,
user.nama,
transaksi.id_transaksi
FROM pembayaran
JOIN transaksi ON transaksi.id_transaksi=pembayaran.id_transaksi
JOIN user ON user.id_user=transaksi.id_user
ORDER BY pembayaran.id_pembayaran DESC
");

if(isset($_GET['verifikasi'])){

$id=$_GET['verifikasi'];

mysqli_query($conn,"
UPDATE pembayaran
SET status='Sudah Diverifikasi'
WHERE id_pembayaran='$id'
");

header("Location:pembayaran.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Data Pembayaran</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Kembali
</a>

<table class="table table-bordered">

<tr>

<th>No</th>

<th>Nama User</th>

<th>ID Transaksi</th>

<th>Bukti</th>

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

<td><?= $d['id_transaksi']; ?></td>

<td>

<img src="../assets/bukti/<?= $d['bukti']; ?>" width="120">

</td>

<td>

<?= $d['status']; ?>

</td>

<td>

<?php

if($d['status']=="Belum Diverifikasi"){

?>

<a href="?verifikasi=<?= $d['id_pembayaran']; ?>" class="btn btn-success btn-sm">

Verifikasi

</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>