<?php
include "../koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM jadwal WHERE id_jadwal='$id'");
$d = mysqli_fetch_array($data);
$bus = mysqli_query($koneksi, "SELECT * FROM bus");

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE jadwal SET
        id_bus='$_POST[id_bus]',
        keberangkatan='$_POST[keberangkatan]',
        tujuan='$_POST[tujuan]',
        jam='$_POST[jam]'
        WHERE id_jadwal='$id'
    ");
    header("Location: index.php");
}
?>
<link rel="stylesheet" href="jadwal.css">

<div class="form-container">
<h2>Edit Jadwal</h2>

<form method="post">

    <label>Bus</label>
    <select name="id_bus">
        <?php while($b = mysqli_fetch_array($bus)) { ?>
            <option value="<?= $b['id_bus'] ?>" <?= $b['id_bus']==$d['id_bus'] ? "selected" : "" ?>>
                <?= $b['nama_bus'] ?>
            </option>
        <?php } ?>
    </select>

    <label>Keberangkatan</label>
    <input type="text" name="keberangkatan" value="<?= $d['keberangkatan'] ?>">

    <label>Tujuan</label>
    <input type="text" name="tujuan" value="<?= $d['tujuan'] ?>">

    <label>Jam</label>
    <input type="time" name="jam" value="<?= $d['jam'] ?>">

    <button class="btn-primary" name="update">Update</button>

</form>
</div>
