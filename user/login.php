<?php
session_start();
include "../koneksi.php";

if(isset($_POST['login'])){

    $username=$_POST['username'];
    $password=$_POST['password'];

    $cek=mysqli_query($conn,"SELECT * FROM user WHERE username='$username'");

    if(mysqli_num_rows($cek)>0){

        $data=mysqli_fetch_assoc($cek);

        if(password_verify($password,$data['password'])){

            $_SESSION['user']=$data['id_user'];
            $_SESSION['nama']=$data['nama'];

            header("Location:home.php");
            exit;

        }else{

            echo "<script>alert('Password Salah');</script>";

        }

    }else{

        echo "<script>alert('Username Tidak Ditemukan');</script>";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Login User</h3>

</div>

<div class="card-body">

<form method="POST">

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
name="login"
class="btn btn-primary w-100">

Login

</button>

<a
href="register.php"
class="btn btn-success w-100 mt-2">

Register

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>