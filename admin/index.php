<?php include '../koneksi.php';
session_start();
if($_SESSION['level'] != "3"){
    header("location:../login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: #f4f6f9;
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .card i {
            font-size: 40px;
            color: #007bff;
            margin-bottom: 15px;
        }

        .card h3 {
            margin: 10px 0 5px;
        }

        .card p {
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Panel</h2>

    <div class="menu">
        <a href="siswa.php" class="card">
            <i class="bi bi-people-fill"></i>
            <h3>Data Siswa</h3>
            <p>Kelola data siswa</p>
        </a>

        <a href="kelas.php" class="card">
            <i class="bi bi-diagram-3-fill"></i>
            <h3>Data Kelas</h3>
            <p>Kelola data kelas</p>
        </a>

        <a href="akun.php" class="card">
            <i class="bi bi-person-circle"></i>
            <h3>Data Akun</h3>
            <p>Kelola akun pengguna</p>
        </a>
    </div>
</div>

</body>
</html>