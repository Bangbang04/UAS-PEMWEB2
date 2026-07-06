<?php
include "../koneksi.php";

if(isset($_POST['register'])){

    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if($password != $konfirmasi){

        echo "<script>
        alert('Konfirmasi password tidak sama!');
        </script>";

    }else{

        $cek = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");

        if(mysqli_num_rows($cek)>0){

            echo "<script>
            alert('Username sudah digunakan!');
            </script>";

        }else{

            $password = password_hash($password,PASSWORD_DEFAULT);

            mysqli_query($conn,"
            INSERT INTO admin(username,password)
            VALUES('$username','$password')
            ");

            echo "<script>
            alert('Register Admin Berhasil');
            window.location='login.php';
            </script>";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Register Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#0f172a;
height:100vh;
display:flex;
justify-content:center;
align-items:center;

}

.card{

width:420px;
border-radius:20px;
overflow:hidden;
box-shadow:0 0 20px rgba(0,0,0,.4);

}

.header{

background:#212529;
color:white;
padding:25px;
text-align:center;

}

.footer{

text-align:center;
font-size:14px;
color:#777;
margin-top:20px;

}

</style>

</head>

<body>

<div class="card">

<div class="header">

<h2>🛠 Register Admin</h2>

<p>Buat akun administrator</p>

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

<label>Konfirmasi Password</label>

<input
type="password"
name="konfirmasi"
class="form-control mb-4"
required>

<button
type="submit"
name="register"
class="btn btn-success w-100">

Daftar Admin

</button>

<a href="login.php" class="btn btn-dark w-100 mt-3">

Kembali ke Login

</a>

<div class="footer">

Copyright © 2026<br>

Bangbang Ramadhan 23552011177<br>

Universitas Teknologi Bandung

</div>

</form>

</div>

</div>

</body>

</html>