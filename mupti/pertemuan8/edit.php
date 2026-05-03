<?php
include "koneksi.php";

$id = $_GET['id'];

// Ambil data berdasarkan ID
$data = mysqli_query($con, "SELECT * FROM siswa WHERE id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
</head>
<body>

<h2>Edit Data Siswa</h2>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $d['id']; ?>">

    <label>Nama:</label>
    <input type="text" name="nama" value="<?= $d['nama']; ?>" required><br><br>

    <label>Alamat:</label>
    <input type="text" name="alamat" value="<?= $d['alamat']; ?>" required><br><br>

    <label>Umur:</label>
    <input type="number" name="umur" value="<?= $d['umur']; ?>" required><br><br>

    <input type="submit" value="Update">
</form>

</body>
</html>
