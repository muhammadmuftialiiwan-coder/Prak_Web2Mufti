<?php include 'koneksi.php';
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM penumpang WHERE id_penumpang='$id'");
$data = mysqli_fetch_array($q);
?>

<form method="post">
    Nama: <input value="<?= $data['nama'] ?>" type="text" name="nama"><br>
    No HP: <input value="<?= $data['no_hp'] ?>" type="text" name="no_hp"><br>
    Email: <input value="<?= $data['email'] ?>" type="text" name="email"><br>
    Alamat: <textarea name="alamat"><?= $data['alamat'] ?></textarea><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($koneksi, "UPDATE penumpang SET
        nama='$_POST[nama]',
        no_hp='$_POST[no_hp]',
        email='$_POST[email]',
        alamat='$_POST[alamat]'
    WHERE id_penumpang='$id'");
    header("location:index.php");
}
?>
