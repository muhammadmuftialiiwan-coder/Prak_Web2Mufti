<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Barang Toko</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Dashboard Barang Toko</h2>

    <div style="display:flex; gap:10px; margin-bottom:15px;">
        <a href="tambah.php">
            <button>Tambah Barang</button>
        </a>

        <!-- Tombol Pesan Banyak Barang -->
        <a href="pesan.php">
            <button>Pesan Barang</button>
        </a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $data = mysqli_query($conn, "SELECT * FROM barang");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $d['id']; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= number_format($d['harga']); ?></td>
            <td><?= $d['stok']; ?></td>
            <td>
                <a class="edit btn" href="edit.php?id=<?= $d['id']; ?>">Edit</a>
                <a class="btn" href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
