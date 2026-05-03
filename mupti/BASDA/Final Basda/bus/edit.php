<?php
include "../koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM bus WHERE id_bus='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE bus SET 
        nama_bus='$_POST[nama_bus]',
        kelas='$_POST[kelas]',
        kapasitas='$_POST[kapasitas]'
        WHERE id_bus='$id'"
    );
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="bus.css">
</head>
<body>

<h2>Edit Bus</h2>

<div class="form-box">
<form method="post">
    <label>Nama Bus</label>
    <input type="text" name="nama_bus" value="<?= $d['nama_bus'] ?>">

    <label>Kelas</label>
    <input type="text" name="kelas" value="<?= $d['kelas'] ?>">

    <label>Kapasitas</label>
    <input type="number" name="kapasitas" value="<?= $d['kapasitas'] ?>">

    <button name="update" class="btn-primary">Update</button>
</form>
</div>

</body>
</html>
