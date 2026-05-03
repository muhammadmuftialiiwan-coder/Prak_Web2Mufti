<?php
include "../koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM penumpang WHERE id_penumpang='$id'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE penumpang SET
        nama='$_POST[nama]',
        no_hp='$_POST[no_hp]',
        alamat='$_POST[alamat]'
        WHERE id_penumpang='$id'
    ");

    echo "<script>alert('Data berhasil diupdate'); window.location='index.php';</script>";
}
?>
<link rel="stylesheet" href="penumpang.css">

<div class="form-container">
    <h2>Edit Penumpang</h2>
    <form method="post">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $d['nama']; ?>" required>

        <label>No HP</label>
        <input type="text" name="no_hp" value="<?= $d['no_hp']; ?>" required>

        <label>Alamat</label>
        <textarea name="alamat" required><?= $d['alamat']; ?></textarea>

        <button name="update">Update</button>
    </form>
</div>
