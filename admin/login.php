<?php
session_start();
include "../koneksi.php";

if(isset($_POST['login'])){

    $username=$_POST['username'];
    $password=$_POST['password'];

    $cek=mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");

    if(mysqli_num_rows($cek)>0){

        $data=mysqli_fetch_assoc($cek);

        if($password==$data['password']){

            $_SESSION['admin']=$data['id_admin'];
            $_SESSION['username']=$data['username'];

            header("Location:dashboard.php");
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

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#0f172a;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
width:420px;
border-radius:15px;
overflow:hidden;
}

.card-header{
background:#212529;
color:white;
text-align:center;
padding:20px;
}

.footer{
text-align:center;
font-size:13px;
margin-top:15px;
color:#777;
}

</style>

</head>

<body>

<div class="card shadow">

<div class="card-header">

<h2>🎮 Login Admin</h2>

</div>

<div class="card-body">

<form method="POST">

<label>Username</label>

<input
type="text"
name="username"
class="form-control mb-3"
required>

<label>Password</label>

<input
type="password"
name="password"
class="form-control mb-3"
required>

<button
name="login"
class="btn btn-primary w-100">

Login

</button>

<a
href="../index.php"
class="btn btn-secondary w-100 mt-2">

Kembali

</a>

</form>

<div class="footer">

Copyright © Bangbang Ramadhan 23552011177
<br>
Universitas Teknologi Bandung

</div>

</div>

</div>

</body>
</html>