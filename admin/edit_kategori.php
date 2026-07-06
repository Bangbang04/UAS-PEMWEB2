<?php
session_start();
include "../koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"
SELECT *
FROM kategori
WHERE id_kategori='$id'
");

$d=mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama=$_POST['nama_kategori'];

mysqli_query($conn,"
UPDATE kategori
SET nama_kategori='$nama'
WHERE id_kategori='$id'
");

header("Location:kategori.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Kategori</h2>

<form method="POST">

<input
type="text"
name="nama_kategori"
value="<?= $d['nama_kategori'];?>"
class="form-control mb-3">

<button
name="update"
class="btn btn-warning">

Update

</button>

<a href="kategori.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>

</html>