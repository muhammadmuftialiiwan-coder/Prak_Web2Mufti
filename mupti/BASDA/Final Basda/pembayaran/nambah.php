<?php
include "../koneksi.php";

if (isset($_POST['simpan'])) {

    $id_pemesanan = $_POST['id_pemesanan'];
    $total        = $_POST['total'];
    $metode       = $_POST['metode'];
    $status       = $_POST['status'];

    $query = "INSERT INTO pembayaran (id_pemesanan, total, metode, status)
              VALUES ('$id_pemesanan', '$total', '$metode', '$status')";

    mysqli_query($koneksi, $query);

    header("Location: index.php?pesan=sukses");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="pembayaran.css">
</head>
<body>

<div class="form-container">

<h2>Tambah Pembayaran</h2>

<form method="post" action="">

    <label>ID Pemesanan</label>
    <select name="id_pemesanan">
        <option value="">-- Pilih Pemesanan --</option>
        <?php
        $pemesanan = mysqli_query($koneksi, "SELECT * FROM pemesanan");
        while ($p = mysqli_fetch_array($pemesanan)) {
            echo "<option value='$p[id_pemesanan]'>
                    $p[id_pemesanan] - $p[nama_pemesan]
                  </option>";
        }
        ?>
    </select>

    <label>Total</label>
    <input type="number" name="total">

    <label>Metode</label>
    <input type="text" name="metode">

    <label>Status</label>
    <input type="text" name="status">

    <button class="btn-primary" name="simpan">Simpan</button>
</form>

</div>

</body>
</html>
