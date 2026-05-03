<?php
include "koneksi.php";

// Ambil data dari form
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];

// Query insert
$sql = "INSERT INTO pelanggan (nama, alamat) VALUES ('$nama', '$alamat')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil ditambahkan.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
