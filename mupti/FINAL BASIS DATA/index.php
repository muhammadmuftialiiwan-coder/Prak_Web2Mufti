<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Data Penumpang</title>

<!-- =======================
     CSS LANGSUNG DI INDEX
======================= -->
<style>
/* GLOBAL */
* {
    margin: 0; padding: 0; box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}
body {
    background: #f4f7fb;
    color: #333;
    padding: 20px;
}
/* CONTAINER */
.container {
    max-width: 950px;
    margin: 20px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
/* TITLE */
h2 {
    margin-bottom: 20px;
    font-size: 26px;
    color: #1d3557;
    font-weight: 600;
}
/* BUTTONS */
.btn {
    padding: 10px 18px;
    background: #1d3557;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
    font-size: 14px;
    display: inline-block;
    margin-bottom: 15px;
}
.btn:hover { background: #457b9d; }
.btn-danger { background: #e63946; }
.btn-danger:hover { background: #ff4b5c; }
.btn-warning { background: #f4a261; }
.btn-warning:hover { background: #e76f51; }
/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
table th {
    background: #1d3557;
    color: white;
    padding: 12px;
    font-size: 15px;
}
table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}
table tr:hover {
    background: #f1f1f1;
}
/* EMPTY BOX */
.empty-box {
    padding: 20px;
    background: #edf2f4;
    border-left: 5px solid #1d3557;
    margin-top: 15px;
    border-radius: 8px;
    color: #333;
}
</style>
</head>

<body>

<div class="container">
    <h2>Data Penumpang</h2>

    <a href="tambah.php" class="btn">+ Tambah Penumpang</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>

        <?php
        $hasil = mysqli_query($koneksi, "SELECT * FROM penumpang");
        if (mysqli_num_rows($hasil) > 0) {
            while($d = mysqli_fetch_array($hasil)){
        ?>
        <tr>
            <td><?= $d['id_penumpang'] ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['no_hp'] ?></td>
            <td><?= $d['email'] ?></td>
            <td><?= $d['alamat'] ?></td>
            <td>
                <a class="btn-warning btn" href="edit.php?id=<?= $d['id_penumpang'] ?>">Edit</a>
                <a class="btn-danger btn" 
                   onclick="return confirm('Yakin ingin menghapus?')" 
                   href="hapus.php?id=<?= $d['id_penumpang'] ?>">Hapus</a>
            </td>
        </tr>
        <?php 
            }
        } else {
        ?>
            <tr>
                <td colspan="6">
                    <div class="empty-box">Belum ada data penumpang.</div>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
