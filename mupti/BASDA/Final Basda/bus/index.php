<?php
include "../koneksi.php";
include "../navbar.php";
$data = mysqli_query($koneksi, "SELECT * FROM bus");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bus</title>

    <link rel="stylesheet" href="bus.css">
</head>
<body>

<div class="container">

<h2>Data Bus</h2>

<a href="tambah.php" class="btn-tambah"> Tambah Bus</a><br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Bus</th>
        <th>Kelas</th>
        <th>Kapasitas</th>
        <th>Aksi</th>
    </tr>

    <?php while($d = mysqli_fetch_array($data)) { ?>
    <tr>
        <td><?= $d['id_bus'] ?></td>
        <td><?= $d['nama_bus'] ?></td>
        <td><?= $d['kelas'] ?></td>
        <td><?= $d['kapasitas'] ?></td>
        <td class="aksi">
            <a class="edit" href="edit.php?id=<?= $d['id_bus'] ?>">Edit</a>
            <a class="hapus" href="hapus.php?id=<?= $d['id_bus'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</div>

</body>
</html>
