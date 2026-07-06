<?php
session_start();
include "../koneksi.php";

if(!isset($_SESSION['user'])){
    header("Location:login.php");
    exit;
}

$id = $_GET['id'];

if(isset($_POST['upload'])){

    $bank = $_POST['bank'];
    $nama = $_POST['nama'];

    $namaFile = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../assets/bukti/".$namaFile
    );

    mysqli_query($conn,"
    INSERT INTO pembayaran
    (id_transaksi,bank,nama_rekening,bukti,status)
    VALUES
    ('$id',
    '$bank',
    '$nama',
    '$namaFile',
    'Belum Diverifikasi')
    ");

    echo "<script>

    alert('Bukti pembayaran berhasil dikirim');

    window.location='riwayat.php';

    </script>";

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Upload Bukti</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Upload Bukti Pembayaran</h3>

</div>

<div class="card-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Bank</label>

<select
name="bank"
class="form-control">

<option>BCA</option>

<option>BRI</option>

<option>BNI</option>

<option>Mandiri</option>

</select>

</div>

<div class="mb-3">

<label>Nama Pengirim</label>

<input
type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Bukti Transfer</label>

<input
type="file"
name="bukti"
class="form-control"
required>

</div>

<button
name="upload"
class="btn btn-success">

Upload

</button>

</form>

</div>

</div>

</div>

</body>
</html>