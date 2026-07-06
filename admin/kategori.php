<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

$data=mysqli_query($conn,"SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Data Kategori</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">

Dashboard

</a>

<a href="tambah_kategori.php" class="btn btn-primary mb-3">

Tambah Kategori

</a>

<table class="table table-bordered">

<tr class="table-dark">

<th>No</th>
<th>Nama Kategori</th>
<th>Aksi</th>

</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_kategori']; ?></td>

<td>

<a href="edit_kategori.php?id=<?= $d['id_kategori']; ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus_kategori.php?id=<?= $d['id_kategori']; ?>" class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>