<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

$data=mysqli_query($conn,"
SELECT game.*,kategori.nama_kategori
FROM game
JOIN kategori
ON kategori.id_kategori=game.id_kategori
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Game</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Data Game</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">
Dashboard
</a>

<a href="tambah_game.php" class="btn btn-primary mb-3">
Tambah Game
</a>

<table class="table table-bordered">

<tr class="table-dark">

<th>No</th>

<th>Gambar</th>

<th>Game</th>

<th>Kategori</th>

<th>Harga</th>

<th>Stok</th>

<th>Aksi</th>

</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td width="120">

<img src="../assets/images/<?= $d['gambar']; ?>" width="100">

</td>

<td><?= $d['nama_game']; ?></td>

<td><?= $d['nama_kategori']; ?></td>

<td>Rp <?= number_format($d['harga']); ?></td>

<td><?= $d['stok']; ?></td>

<td>

<a href="edit_game.php?id=<?= $d['id_game']; ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus_game.php?id=<?= $d['id_game']; ?>" class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>