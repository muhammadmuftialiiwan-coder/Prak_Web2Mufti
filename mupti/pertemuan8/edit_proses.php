<?php
include 'koneksi.php';

$id = $_POST['id'];       
$nama = $_POST['nama'];
$umur = $_POST['umur'];   

$query = "UPDATE siswa SET nama='$nama', umur='$umur' WHERE id=$id";

mysqli_query($conn, $query);

header("Location: index.php");
exit;
?>