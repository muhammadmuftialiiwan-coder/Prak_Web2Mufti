<?php
include "../koneksi.php";
include "../navbar.php";

$data = mysqli_query($koneksi,
"SELECT pemesanan.*, penumpang.nama, jadwal.keberangkatan, jadwal.tujuan 
 FROM pemesanan
 JOIN penumpang ON pemesanan.id_penumpang = penumpang.id_penumpang
 JOIN jadwal ON pemesanan.id_jadwal = jadwal.id_jadwal");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="pemesanan.css">
</head>
<body>

<div class="container">
<h2>Data Pemesanan</h2>

<a href="tambah.php" class="btn-tambah">Tambah Pemesanan</a>
<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Penumpang</th>
    <th>Keberangkatan</th>
    <th>Tujuan</th>
    <th>Tanggal Pesan</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)) { ?>
<tr>
    <td><?= $d['id_pemesanan'] ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['keberangkatan'] ?></td>
    <td><?= $d['tujuan'] ?></td>
    <td><?= $d['tanggal_pesan'] ?></td>
    <td class="aksi">
        <a class="edit" href="edit.php?id=<?= $d['id_pemesanan'] ?>">Edit</a>
        <a class="hapus" href="hapus.php?id=<?= $d['id_pemesanan'] ?>" onclick="return confirm('Hapus?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>
