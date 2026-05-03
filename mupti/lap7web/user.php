<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang - User</title>

<style>
    body {
        font-family: Arial;
        background: #fff8e1;
        padding: 20px;
    }

    h2 {
        color: #b8860b;
        text-align: center;
        margin-bottom: 25px;
    }

    .container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        padding: 10px;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(218,165,32,0.25);
        border-top: 5px solid #d4a017;
        transition: 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .nama {
        font-size: 20px;
        font-weight: bold;
        color: #b8860b;
        margin-bottom: 8px;
    }

    .harga {
        font-size: 18px;
        color: #8b6b00;
        margin-bottom: 5px;
    }

    .stok {
        font-size: 16px;
        color: #444;
        margin-bottom: 10px;
    }

    .btn-kembali {
        display:block;
        width:150px;
        margin:25px auto;
        text-align:center;
        padding:10px;
        background:#b8860b;
        color:white;
        text-decoration:none;
        border-radius:8px;
        font-weight:bold;
    }

    .btn-kembali:hover {
        background:#946d07;
    }
</style>
</head>

<body>

<h2>Daftar Barang Toko</h2>

<div class="container">

<?php
$data = mysqli_query($conn, "SELECT * FROM barang");
while ($b = mysqli_fetch_assoc($data)) {
?>

    <div class="card">
        <div class="nama"><?= $b['nama']; ?></div>
        <div class="harga">Harga: Rp <?= number_format($b['harga']); ?></div>
        <div class="stok">Stok: <?= $b['stok']; ?></div>
    </div>

<?php } ?>

</div>

<a href="index.php" class="btn-kembali">Kembali ke Admin</a>

</body>
</html>
