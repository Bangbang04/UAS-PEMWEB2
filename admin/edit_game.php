<?php
session_start();
include "../koneksi.php";

$id=$_GET['id'];

$game=mysqli_query($conn,"SELECT * FROM game WHERE id_game='$id'");
$data=mysqli_fetch_assoc($game);

$kategori=mysqli_query($conn,"SELECT * FROM kategori");

if(isset($_POST['update'])){

$id_kategori=$_POST['id_kategori'];
$nama=$_POST['nama_game'];
$harga=$_POST['harga'];
$stok=$_POST['stok'];
$deskripsi=$_POST['deskripsi'];

if($_FILES['gambar']['name']!=""){

$gambar=$_FILES['gambar']['name'];
$tmp=$_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp,"../assets/images/".$gambar);

mysqli_query($conn,"
UPDATE game
SET
id_kategori='$id_kategori',
nama_game='$nama',
harga='$harga',
stok='$stok',
gambar='$gambar',
deskripsi='$deskripsi'
WHERE id_game='$id'
");

}else{

mysqli_query($conn,"
UPDATE game
SET
id_kategori='$id_kategori',
nama_game='$nama',
harga='$harga',
stok='$stok',
deskripsi='$deskripsi'
WHERE id_game='$id'
");

}

header("Location:game.php");

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Game</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Game</h2>

<form method="POST" enctype="multipart/form-data">

<select
name="id_kategori"
class="form-control mb-3">

<?php while($k=mysqli_fetch_assoc($kategori)){ ?>

<option
value="<?= $k['id_kategori'];?>"

<?=($data['id_kategori']==$k['id_kategori'])?'selected':'';?>>

<?= $k['nama_kategori'];?>

</option>

<?php } ?>

</select>

<input
type="text"
name="nama_game"
value="<?= $data['nama_game'];?>"
class="form-control mb-3">

<input
type="number"
name="harga"
value="<?= $data['harga'];?>"
class="form-control mb-3">

<input
type="number"
name="stok"
value="<?= $data['stok'];?>"
class="form-control mb-3">

<textarea
name="deskripsi"
class="form-control mb-3"><?= $data['deskripsi'];?></textarea>

<img
src="../assets/images/<?= $data['gambar'];?>"
width="150"
class="mb-3">

<input
type="file"
name="gambar"
class="form-control mb-3">

<button
name="update"
class="btn btn-warning">

Update

</button>

</form>

</div>

</body>

</html>