<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GameStore</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    padding:0;
    background:#111827;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial,Helvetica,sans-serif;
}

.card{
    width:430px;
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 0 25px rgba(0,0,0,.4);
}

.header{
    background:#212529;
    color:white;
    padding:30px;
    text-align:center;
}

.header h1{
    margin:0;
    font-weight:bold;
}

.body-card{
    padding:35px;
    background:white;
}

.btn{
    padding:13px;
    font-size:18px;
    font-weight:bold;
    margin-bottom:15px;
}

.footer{
    text-align:center;
    color:#777;
    font-size:14px;
    margin-top:20px;
}

</style>

</head>

<body>

<div class="card">

<div class="header">

<h1>🎮 GameStore</h1>

<p>Silakan Login atau Register</p>

</div>

<div class="body-card">

<a href="user/login.php" class="btn btn-primary w-100">
Login User
</a>

<a href="user/register.php" class="btn btn-success w-100">
Register User
</a>

<div class="footer">

Copyright © 2026<br>

Bangbang Ramadhan 23552011177<br>

Universitas Teknologi Bandung

</div>

</div>

</div>

</body>
</html>