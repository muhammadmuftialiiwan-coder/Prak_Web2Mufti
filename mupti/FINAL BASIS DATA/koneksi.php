<?php
$koneksi = mysqli_connect("localhost", "root", "", "travel_bus");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
