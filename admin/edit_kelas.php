<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kelas WHERE idkelas='$id'");
$row = mysqli_fetch_assoc($data);

$siswa = mysqli_query($conn, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kelas</title>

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

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #007bff;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn:hover {
            background: #218838;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>

<body>

<div class="form-box">
    <h2>Edit Kelas</h2>

    <form method="POST">
        <label>Nama Kelas</label>
        <input type="text" name="kelas" value="<?= $row['namakelas']; ?>" required>

        <label>Pilih Siswa</label>
        <select name="nis">
            <?php while($s = mysqli_fetch_assoc($siswa)) { ?>
                <option value="<?= $s['nis']; ?>" <?= $s['nis']==$row['nis']?'selected':'' ?>>
                    <?= $s['namasiswa']; ?>
                </option>
            <?php } ?>
        </select>

        <button class="btn" name="update">Update</button>
    </form>

    <a href="kelas.php" class="back">← Kembali</a>
</div>

<?php
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE kelas SET
        namakelas='$_POST[kelas]',
        nis='$_POST[nis]'
        WHERE idkelas='$id'
    ");

    echo "<script>alert('Data berhasil diupdate');window.location='kelas.php';</script>";
}
?>

</body>
</html>