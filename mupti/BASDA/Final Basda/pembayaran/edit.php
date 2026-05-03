<?php
include "../koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_pembayaran='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="pembayaran.css">
</head>
<body>

<div class="form-container">

<h2>Edit Pembayaran</h2>

<form method="post">

    <label>Total</label>
    <input type="number" name="total" value="<?= $d['total'] ?>">

    <label>Metode</label>
    <input type="text" name="metode" value="<?= $d['metode'] ?>">

    <label>Status</label>
    <input type="text" name="status" value="<?= $d['status'] ?>">

    <button class="btn-primary" name="update">Update</button>
</form>

</div>

<?php
if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE pembayaran SET
        total='$_POST[total]',
        metode='$_POST[metode]',
        status='$_POST[status]'
        WHERE id_pembayaran='$id'
    ");

    echo "<script>alert('Update berhasil!'); window.location='index.php';</script>";
}
?>

</body>
</html>
