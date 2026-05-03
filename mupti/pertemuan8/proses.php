<?php
include "koneksi.php";

$nama   = $_POST['nama'];
$umur   = $_POST['usia']; 
$alamat = $_POST['alamat']; 

$query = "INSERT INTO siswa (nama, umur, alamat) 
          VALUES ('$nama', '$umur', '$alamat')";

mysqli_query($con, $query);

header("Location: index.php");
exit();
?>
