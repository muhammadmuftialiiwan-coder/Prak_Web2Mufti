<?php
include "../koneksi.php";
include "../navbar.php";

$data = mysqli_query($koneksi,
    "SELECT jadwal.*, bus.nama_bus 
     FROM jadwal 
     JOIN bus ON jadwal.id_bus = bus.id_bus");
?>
<link rel="stylesheet" href="jadwal.css">

<div class="container">
<h2>Data Jadwal</h2>

<a href="tambah.php" class="btn-tambah">Tambah Jadwal</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Bus</th>
        <th>Keberangkatan</th>
        <th>Tujuan</th>
        <th>Jam</th>
        <th>Aksi</th>
    </tr>

    <?php while($d = mysqli_fetch_array($data)) { ?>
    <tr>
        <td><?= $d['id_jadwal'] ?></td>
        <td><?= $d['nama_bus'] ?></td>
        <td><?= $d['keberangkatan'] ?></td>
        <td><?= $d['tujuan'] ?></td>
        <td><?= $d['jam'] ?></td>
        <td class="aksi">
            <a class="edit" href="edit.php?id=<?= $d['id_jadwal'] ?>">Edit</a>
            <a class="hapus" href="hapus.php?id=<?= $d['id_jadwal'] ?>" onclick="return confirm('Hapus?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
</div>
