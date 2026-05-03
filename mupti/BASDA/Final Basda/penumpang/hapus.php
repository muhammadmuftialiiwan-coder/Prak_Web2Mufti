<?php
include "../koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM penumpang WHERE id_penumpang='$id'");

header("Location: index.php");
?>
