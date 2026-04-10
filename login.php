<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM akun 
        WHERE username='$user' AND password='$pass'");

    $cek = mysqli_num_rows($data);

    if($cek > 0){
        $row = mysqli_fetch_assoc($data);

        $_SESSION['nama'] = $row['nama'];
        $_SESSION['level'] = $row['level'];

        if($row['level'] == "1"){
            header("location:admin/siswa.php");
        }elseif($row['level'] == "2"){
            header("location:admin/kelas.php");
        }elseif($row['level'] == "3"){
            header("location:admin/index.php");
        }
    }else{
        echo "<script>alert('Login gagal');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box {
    background:white;
    padding:30px;
    border-radius:15px;
    width:300px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

input {
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

button {
    width:100%;
    padding:10px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:8px;
}

h2 {
    text-align:center;
}
</style>

</head>
<body>

<div class="box">
<h2>Login</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>
</form>
</div>

</body>
</html>