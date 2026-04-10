<?php
include '../koneksi.php';

$data = mysqli_query($conn, "
    SELECT kelas.idkelas, kelas.namakelas, siswa.namasiswa 
    FROM kelas
    JOIN siswa ON kelas.nis = siswa.nis
");

session_start();
if($_SESSION['level'] != "2"){
    header("location:../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas</title>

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
            text-decoration: none;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: #007bff;
            color: white;
        }

        .edit {
            color: green;
        }

        .hapus {
            color: red;
        }
    </style>
</head>

<body>

<h2>Data Kelas</h2>

<a href="tambah_kelas.php" class="btn">+ Tambah Data</a>

<table>
<tr>
    <th>No</th>
    <th>Nama Siswa</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['namasiswa']; ?></td>
    <td><?= $row['namakelas']; ?></td>
    <td>
        <a href="edit_kelas.php?id=<?= $row['idkelas']; ?>" class="edit">Edit</a> |
        <a href="hapus_kelas.php?id=<?= $row['idkelas']; ?>" class="hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>