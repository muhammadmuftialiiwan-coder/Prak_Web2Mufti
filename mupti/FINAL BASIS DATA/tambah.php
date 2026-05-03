<?php include 'koneksi.php'; ?>

<form method="post">
    Nama: <input type="text" name="nama"><br>
    No HP: <input type="text" name="no_hp"><br>
    Email: <input type="text" name="email"><br>
    Alamat: <textarea name="alamat"></textarea><br>
    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($koneksi, "INSERT INTO penumpang VALUES(
        '',
        '$_POST[nama]',
        '$_POST[no_hp]',
        '$_POST[email]',
        '$_POST[alamat]'
    )");
    header("location:index.php");
}
?>
