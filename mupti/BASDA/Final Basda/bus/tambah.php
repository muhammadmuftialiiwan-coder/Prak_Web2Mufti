<?php
include "../koneksi.php";

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO bus VALUES('', '$_POST[nama_bus]', 
    '$_POST[kelas]', '$_POST[kapasitas]')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="bus.css">
</head>
<body>

<h2>Tambah Bus</h2>

<div class="form-box">
<form method="post">
    <label>Nama Bus</label>
    <input type="text" name="nama_bus">

    <label>Kelas</label>
    <input type="text" name="kelas">

    <label>Kapasitas</label>
    <input type="number" name="kapasitas">

    <button name="simpan" class="btn-primary">Simpan</button>
</form>
</div>

</body>
</html>
