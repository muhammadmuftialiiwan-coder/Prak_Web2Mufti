<?php
include "../koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pemesanan WHERE id_pemesanan='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="pemesanan.css">
</head>
<body>

<div class="form-container">
<h2>Edit Pemesanan</h2>

<form method="post">

    <label>Penumpang</label>
    <select name="id_penumpang">
        <?php
        $p = mysqli_query($koneksi, "SELECT * FROM penumpang");
        while ($row = mysqli_fetch_array($p)) {
            $sel = $row['id_penumpang'] == $d['id_penumpang'] ? "selected" : "";
            echo "<option value='$row[id_penumpang]' $sel>$row[nama]</option>";
        }
        ?>
    </select>

    <label>Jadwal</label>
    <select name="id_jadwal">
        <?php
        $j = mysqli_query($koneksi, "SELECT * FROM jadwal");
        while ($row = mysqli_fetch_array($j)) {
            $sel = $row['id_jadwal'] == $d['id_jadwal'] ? "selected" : "";
            echo "<option value='$row[id_jadwal]' $sel>$row[keberangkatan] → $row[tujuan]</option>";
        }
        ?>
    </select>

    <label>Tanggal Pesan</label>
    <input type="date" name="tanggal_pesan" value="<?= $d['tanggal_pesan'] ?>">

    <button class="btn-primary" name="update">Update</button>

</form>
</div>

<?php
if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE pemesanan SET
        id_penumpang='$_POST[id_penumpang]',
        id_jadwal='$_POST[id_jadwal]',
        tanggal_pesan='$_POST[tanggal_pesan]'
        WHERE id_pemesanan='$id'
    ");

    echo "<script>alert('Update berhasil!'); window.location='index.php';</script>";
}
?>

</body>
</html>
