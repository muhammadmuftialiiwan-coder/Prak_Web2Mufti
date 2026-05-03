<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="pemesanan.css">
</head>
<body>

<div class="form-container">
<h2>Tambah Pemesanan</h2>

<form method="post">

    <label>Penumpang</label>
    <select name="id_penumpang">
        <?php
        $p = mysqli_query($koneksi, "SELECT * FROM penumpang");
        while ($row = mysqli_fetch_array($p)) {
            echo "<option value='$row[id_penumpang]'>$row[nama]</option>";
        }
        ?>
    </select>

    <label>Jadwal</label>
    <select name="id_jadwal">
        <?php
        $j = mysqli_query($koneksi, "SELECT * FROM jadwal");
        while ($row = mysqli_fetch_array($j)) {
            echo "<option value='$row[id_jadwal]'>$row[keberangkatan] → $row[tujuan]</option>";
        }
        ?>
    </select>

    <label>Tanggal Pesan</label>
    <input type="date" name="tanggal_pesan">

    <button class="btn-primary" name="simpan">Simpan</button>
</form>
</div>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO pemesanan VALUES(
        '',
        '$_POST[id_penumpang]',
        '$_POST[id_jadwal]',
        '$_POST[tanggal_pesan]'
    )");

    echo "<script>alert('Berhasil!'); window.location='index.php';</script>";
}
?>

</body>
</html>
