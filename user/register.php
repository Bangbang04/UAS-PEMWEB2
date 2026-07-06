<?php
include "../koneksi.php";

if(isset($_POST['register'])){

    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if($password != $konfirmasi){

        echo "<script>alert('Konfirmasi password tidak sama!');</script>";

    }else{

        $cek = mysqli_query($conn,"SELECT * FROM user WHERE username='$username'");

        if(mysqli_num_rows($cek)>0){

            echo "<script>alert('Username sudah digunakan');</script>";

        }else{

            $hash = password_hash($password,PASSWORD_DEFAULT);

            mysqli_query($conn,"INSERT INTO user
            (nama,email,username,password)
            VALUES
            ('$nama','$email','$username','$hash')");

            echo "<script>
            alert('Registrasi berhasil');
            window.location='login.php';
            </script>";

        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Register User</h3>

</div>

<div class="card-body">

<form method="POST">

<input type="text" name="nama" class="form-control mb-3" placeholder="Nama Lengkap" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<input type="password" name="konfirmasi" class="form-control mb-3" placeholder="Konfirmasi Password" required>

<button name="register" class="btn btn-success w-100">

Daftar

</button>

<a href="login.php" class="btn btn-secondary w-100 mt-2">

Sudah punya akun?

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>