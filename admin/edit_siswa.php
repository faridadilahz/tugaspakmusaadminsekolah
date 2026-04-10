<?php
include '../koneksi.php';

$nis = $_GET['nis'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="form-box">
<h2>Edit Siswa</h2>

<form method="POST">
    <input type="number" name="nis" value="<?= $row['nis']; ?>" readonly>
    <input type="text" name="nama" value="<?= $row['namasiswa']; ?>">

    <select name="jk">
        <option <?= $row['jk']=="Laki-laki"?"selected":"" ?>>Laki-laki</option>
        <option <?= $row['jk']=="Perempuan"?"selected":"" ?>>Perempuan</option>
    </select>

    <input type="text" name="alamat" value="<?= $row['alamat']; ?>">
    <input type="date" name="tgl" value="<?= $row['tanggallahir']; ?>">

    <button type="submit" name="update">Update</button>
</form>
</div>

<?php
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE siswa SET
        namasiswa='$_POST[nama]',
        jk='$_POST[jk]',
        alamat='$_POST[alamat]',
        tanggallahir='$_POST[tgl]'
        WHERE nis='$_POST[nis]'
    ");

    echo "<script>alert('Data berhasil diupdate');window.location='siswa.php';</script>";
}
?>

</body>
</html>