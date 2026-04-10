<?php
$conn = mysqli_connect("localhost", "root", "", "biodata_siswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>