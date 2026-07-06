<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location:login.php");
    exit;
}

$kategori=mysqli_query($conn,"SELECT * FROM kategori");

if(isset($_POST['simpan'])){

    $id_kategori=$_POST['id_kategori'];
    $nama=$_POST['nama_game'];
    $harga=$_POST['harga'];
    $stok=$_POST['stok'];
    $deskripsi=$_POST['deskripsi'];

    $gambar=$_FILES['gambar']['name'];
    $tmp=$_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp,"../assets/images/".$gambar);

    mysqli_query($conn,"
    INSERT INTO game
    (id_kategori,nama_game,harga,stok,gambar,deskripsi)

    VALUES

    ('$id_kategori',
    '$nama',
    '$harga',
    '$stok',
    '$gambar',
    '$deskripsi')
    ");

    header("Location:game.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Game</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Tambah Game</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Kategori</label>

<select
name="id_kategori"
class="form-control">

<?php while($k=mysqli_fetch_assoc($kategori)){ ?>

<option value="<?= $k['id_kategori']; ?>">

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Nama Game</label>

<input
type="text"
name="nama_game"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Gambar</label>

<input
type="file"
name="gambar"
class="form-control"
required>

</div>

<button
name="simpan"
class="btn btn-success">

Simpan

</button>

<a href="game.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>

</html>