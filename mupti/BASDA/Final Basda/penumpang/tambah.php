<?php
include "../koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "INSERT INTO penumpang VALUES('', '$nama', '$no_hp', '$alamat')");
    echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
}
?>
<link rel="stylesheet" href="penumpang.css">

<div class="form-container">
    <h2>Tambah Penumpang</h2>
    <form method="post">
        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>No HP</label>
        <input type="text" name="no_hp" required>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>
