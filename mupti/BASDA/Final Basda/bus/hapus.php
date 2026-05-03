<?php
include "../koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM bus WHERE id_bus='$id'");
header("Location: index.php");
?>
