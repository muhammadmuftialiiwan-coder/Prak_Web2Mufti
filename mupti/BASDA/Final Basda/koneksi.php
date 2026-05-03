<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_tiket_bus");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
