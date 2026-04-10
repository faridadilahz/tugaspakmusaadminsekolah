<?php
include '../koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM siswa");

session_start();
if($_SESSION['level'] != "1"){
    header("location:../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        h2 {
            text-align: center;
        }

        .btn {
            padding: 10px 15px;
            background: #007bff;
            color: white;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        .hapus {
            color: red;
        }

        .edit {
            color: green;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            width: 300px;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }
    </style>
</head>

<body>

<h2>Data Siswa</h2>

<button class="btn" onclick="openModal()">+ Tambah Data</button>

<br><br>

<table>
<tr>
    <th>NIS</th>
    <th>Nama</th>
    <th>JK</th>
    <th>Alamat</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nis']; ?></td>
    <td><?= $row['namasiswa']; ?></td>
    <td><?= $row['jk']; ?></td>
    <td><?= $row['alamat']; ?></td>
    <td><?= $row['tanggallahir']; ?></td>
    <td>
        <a href="edit_siswa.php?nis=<?= $row['nis']; ?>" class="edit">Edit</a> |
        <a href="hapus_siswa.php?nis=<?= $row['nis']; ?>" class="hapus" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-box">
        <h3>Tambah Siswa</h3>

        <form method="POST">
            <input type="number" name="nis" placeholder="NIS" required>
            <input type="text" name="nama" placeholder="Nama" required>

            <select name="jk">
                <option>Laki-laki</option>
                <option>Perempuan</option>
            </select>

            <input type="text" name="alamat" placeholder="Alamat">
            <input type="date" name="tgl">

            <button type="submit" name="simpan" class="btn">Simpan</button>
            <button type="button" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
function openModal(){
    document.getElementById("modal").style.display = "flex";
}
function closeModal(){
    document.getElementById("modal").style.display = "none";
}
</script>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO siswa VALUES(
        '$_POST[nis]',
        '$_POST[nama]',
        '$_POST[jk]',
        '$_POST[alamat]',
        '$_POST[tgl]'
    )");

    echo "<script>window.location='siswa.php';</script>";
}
?>

</body>
</html>