<?php 
include "koneksi.php"; 

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id=$id");
$d = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h3>Edit Barang</h3>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $d['id']; ?>">

        <label>Nama Barang</label>
        <input type="text" name="nama" value="<?= $d['nama']; ?>" required>

        <label>Harga</label>
        <input type="number" name="harga" value="<?= $d['harga']; ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $d['stok']; ?>" required>

        <button type="submit" name="update">Update</button>
    </form>

    <a href="index.php">Kembali</a>
</div>

<?php
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, "UPDATE barang SET nama='$nama', harga='$harga', stok='$stok' WHERE id=$id");
    header("Location: index.php");
}
?>

</body>
</html>
