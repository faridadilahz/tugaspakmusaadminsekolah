<?php
include '../koneksi.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM kelas WHERE idkelas='$id'");

echo "<script>window.location='kelas.php';</script>";
?>