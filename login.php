<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = mysqli_query($conn,
    "SELECT * FROM users
    WHERE username='$username'
    AND password='$password'
    ");

    $cek = mysqli_num_rows($data);

    if($cek > 0){

        $_SESSION['login'] = true;

        header("Location:index.php");

    }else{

        echo "<script>alert('Login gagal')</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Fotogram</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

body{
    background:#fafafa;
    font-family:'Poppins',sans-serif;
}

.login-box{
    width:350px;
    background:white;
    padding:40px;
    border:1px solid #ddd;
    margin:auto;
    margin-top:80px;
    text-align:center;
}

.logo{
    font-size:40px;
    color:#E1306C;
    font-weight:bold;
    margin-bottom:30px;
}

.btn-login{
    background:#E1306C;
    color:white;
    border:none;
}

.btn-login:hover{
    background:#c82361;
}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">
Fotogram
</div>

<form method="POST">

<input type="text"
name="username"
class="form-control"
placeholder="Username">

<br>

<input type="password"
name="password"
class="form-control"
placeholder="Password">

<br>

<button name="login"
class="btn btn-login w-100">
Login
</button>

</form>

</div>

</body>
</html>