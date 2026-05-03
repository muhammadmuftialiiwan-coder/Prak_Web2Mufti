<?php
include "../koneksi.php";
include "../navbar.php";

// QUERY JOIN PEMBAYARAN + PEMESANAN + PENUMPANG
$data = mysqli_query($koneksi,
"SELECT pembayaran.*, penumpang.nama, pemesanan.id_pemesanan 
 FROM pembayaran
 JOIN pemesanan ON pembayaran.id_pemesanan = pemesanan.id_pemesanan
 JOIN penumpang ON pemesanan.id_penumpang = penumpang.id_penumpang");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Pembayaran</title>
    <link rel="stylesheet" href="pembayaran.css">
</head>
<body>

<div class="container">

    <h2>Data Pembayaran</h2>

    <a href="nambah.php" class="btn-tambah">Tambah Pembayaran</a><br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Penumpang</th>
            <th>Total</th>
            <th>Metode</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?= $d['id_pembayaran'] ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['total'] ?></td>
            <td><?= $d['metode'] ?></td>
            <td><?= $d['status'] ?></td>
            <td class="aksi">
                <a class="edit" href="edit.php?id=<?= $d['id_pembayaran'] ?>">Edit</a>
                <a class="hapus" href="hapus.php?id=<?= $d['id_pembayaran'] ?>" onclick="return confirm('Hapus Data Ini?')">Delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
