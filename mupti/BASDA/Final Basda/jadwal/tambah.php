<?php
include "../koneksi.php";

$bus = mysqli_query($koneksi, "SELECT * FROM bus");

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO jadwal VALUES(
        '',
        '$_POST[id_bus]',
        '$_POST[keberangkatan]',
        '$_POST[tujuan]',
        '$_POST[jam]'
    )");

    header("Location: index.php");
}
?>
<link rel="stylesheet" href="jadwal.css">

<div class="form-container">
<h2>Tambah Jadwal</h2>

<form method="post">

    <label>Bus</label>
    <select name="id_bus">
        <?php while($b = mysqli_fetch_array($bus)) { ?>
            <option value="<?= $b['id_bus'] ?>"><?= $b['nama_bus'] ?></option>
        <?php } ?>
    </select>

    <label>Keberangkatan</label>
    <input type="text" name="keberangkatan">

    <label>Tujuan</label>
    <input type="text" name="tujuan">

    <label>Jam</label>
    <input type="time" name="jam">

    <button class="btn-primary" name="simpan">Simpan</button>

</form>
</div>
