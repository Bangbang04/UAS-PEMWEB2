<?php
session_start();
include "../koneksi.php";

$data=mysqli_query($conn,"SELECT * FROM user");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Data User</h2>

<table class="table table-bordered">

<tr class="table-dark">

<th>No</th>

<th>Nama</th>

<th>Email</th>

<th>Username</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama']; ?></td>

<td><?= $d['email']; ?></td>

<td><?= $d['username']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>