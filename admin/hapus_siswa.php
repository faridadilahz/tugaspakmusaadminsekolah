<?php
include '../koneksi.php';

$nis = $_GET['nis'];
mysqli_query($conn, "DELETE FROM siswa WHERE nis='$nis'");

echo "<script>
alert('Data berhasil dihapus');
window.location='siswa.php';
</script>";
?>