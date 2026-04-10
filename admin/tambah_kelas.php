<?php
include '../koneksi.php';

$siswa = mysqli_query($conn, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kelas</title>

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
<h2>Tambah Kelas</h2>

<form method="POST">
    <input type="text" name="kelas" placeholder="Nama Kelas" required>

    <select name="nis">
        <?php while($s = mysqli_fetch_assoc($siswa)) { ?>
            <option value="<?= $s['nis']; ?>">
                <?= $s['namasiswa']; ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit" name="simpan">Simpan</button>
</form>
</div>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO kelas (namakelas, nis)
    VALUES ('$_POST[kelas]', '$_POST[nis]')");

    echo "<script>alert('Berhasil ditambah');window.location='kelas.php';</script>";
}
?>

</body>
</html>