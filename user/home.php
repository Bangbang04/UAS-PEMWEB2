<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}

include "../koneksi.php";

$data = mysqli_query($conn,"
SELECT
game.*,
kategori.nama_kategori
FROM game
JOIN kategori
ON kategori.id_kategori = game.id_kategori
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Home User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f5f5;
}

.card img{
    height:220px;
    object-fit:cover;
}

.card{
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}
</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
🎮 GameStore
</a>

<div>

<span class="text-white me-3">
Halo,
<b><?php echo $_SESSION['nama']; ?></b>
</span>

<a href="keranjang.php" class="btn btn-warning btn-sm">
🛒 Keranjang
</a>

<a href="riwayat.php" class="btn btn-info btn-sm">
📄 Riwayat
</a>

<a href="logout.php" class="btn btn-danger btn-sm">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2 class="mb-4">
Daftar Game
</h2>

<div class="row">

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<div class="col-md-3 mb-4">

<div class="card shadow h-100">

<img
src="../assets/images/<?php echo $d['gambar'];?>"
class="card-img-top">

<div class="card-body">

<h5>
<?php echo $d['nama_game']; ?>
</h5>

<span class="badge bg-primary">
<?php echo $d['nama_kategori']; ?>
</span>

<p class="mt-3">
<?php echo $d['deskripsi']; ?>
</p>

<h5 class="text-success">
Rp <?php echo number_format($d['harga']); ?>
</h5>

<p>
Stok :
<?php echo $d['stok']; ?>
</p>

<a
href="keranjang.php?id=<?php echo $d['id_game'];?>"
class="btn btn-success w-100">

🛒 Beli

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>