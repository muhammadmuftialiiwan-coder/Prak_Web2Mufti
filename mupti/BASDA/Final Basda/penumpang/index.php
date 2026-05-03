<?php
include "../koneksi.php";
include "../navbar.php";


$data = mysqli_query($koneksi, "SELECT * FROM penumpang");
?>
<link rel="stylesheet" href="penumpang.css">

<div class="container">
    <h2>Data Penumpang</h2>
    <a class="btn-tambah" href="tambah.php">Tambah Penumpang</a>
    <br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $d['id_penumpang']; ?></td>
                <td><?= $d['nama']; ?></td>
                <td><?= $d['no_hp']; ?></td>
                <td><?= $d['alamat']; ?></td>
                <td class="aksi">
                    <a class="edit" href="edit.php?id=<?= $d['id_penumpang']; ?>">Edit</a> 
                    <a class="hapus" href="hapus.php?id=<?= $d['id_penumpang']; ?>" onclick="return confirm('Hapus data?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
