<?php
include "../koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM jadwal WHERE id_jadwal='$id'");
header("Location: index.php");
?>
