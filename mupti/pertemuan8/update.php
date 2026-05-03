<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama'];
$umur   = $_POST['umur'];
$alamat = $_POST['alamat'];

$query = "UPDATE siswa SET nama='$nama', umur='$umur', alamat='$alamat' WHERE id='$id'";
mysqli_query($con, $query);

header("Location: index.php");
exit();
?>
