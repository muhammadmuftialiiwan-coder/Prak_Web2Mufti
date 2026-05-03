<?php
include "koneksi.php";

$data = mysqli_query($con, "SELECT * FROM siswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data</title>
</head>
<body>

<?php 
$no = 1;
while ($d = mysqli_fetch_array($data)) :
?>
    <?= $no++; ?>.  
    Nama: <?= $d['nama']; ?><br>
    Umur: <?= $d['umur']; ?><br>
    Alamat: <?= $d['alamat']; ?><br>
    <br>
<?php endwhile; ?>

</body>
</html>


