<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h3>Tambah Barang</h3>

    <form action="" method="POST">
        <label>Nama Barang</label>
        <input type="text" name="nama" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Stok</label>
        <input type="number" name="stok" required>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <a href="index.php">Kembali</a>

</div>

<?php
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO barang(nama, harga, stok) VALUES ('$nama', '$harga', '$stok')");
    header("Location: index.php");
}
?>
</body>
</html>
