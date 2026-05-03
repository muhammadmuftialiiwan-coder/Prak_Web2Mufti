<?php
include "koneksi.php";

$id = $_GET['id'];

mysqli_query($con, "DELETE FROM siswa WHERE id='$id'");

header("Location: index.php");
exit();
?>
