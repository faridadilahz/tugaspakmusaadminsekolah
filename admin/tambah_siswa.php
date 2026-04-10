<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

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

        h2 {
            text-align: center;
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
            background: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            margin-top: 10px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="form-box">
<h2>Tambah Siswa</h2>

<form method="POST">
    <input type="number" name="nis" placeholder="NIS" required>
    <input type="text" name="nama" placeholder="Nama" required>

    <select name="jk">
        <option>Laki-laki</option>
        <option>Perempuan</option>
    </select>

    <input type="text" name="alamat" placeholder="Alamat" required>
    <input type="date" name="tgl" required>

    <button type="submit" name="simpan">Simpan</button>
</form>
</div>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO siswa VALUES(
        '$_POST[nis]',
        '$_POST[nama]',
        '$_POST[jk]',
        '$_POST[alamat]',
        '$_POST[tgl]'
    )");

    echo "<script>alert('Berhasil ditambah');window.location='siswa.php';</script>";
}
?>

</body>
</html>