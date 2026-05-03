<?php 
include "koneksi.php";

// Ambil semua barang
$barang = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesan Barang</title>
<style>
    body { 
        font-family: Arial; 
        padding: 20px; 
        background:#fff8e1; /* kuning lembut */
    }

    .box {
        width: 750px; 
        margin:auto; 
        background:white;
        padding:25px; 
        border-radius:12px; 
        box-shadow:0 0 10px rgba(218,165,32,0.25);
        border-top: 5px solid #d4a017; /* emas tua */
    }

    h2 {
        color:#b8860b; /* emas gelap */
        margin-bottom: 10px;
    }

    table { 
        width:100%; 
        border-collapse: collapse; 
        margin-top:15px; 
    }

    th {
        background:#d4a017; 
        color:white; 
        padding:12px;
        border:1px solid #c1960b;
    }

    td { 
        border:1px solid #f1e4b3; 
        padding:12px; 
        text-align:center; 
        background:#fffdf5;
    }

    input[type=number]{
        width:90px; 
        padding:6px; 
        border:1px solid #e1c778;
        border-radius:5px;
        background:#fffce8;
    }

    input[type=number]:focus{
        border-color:#d4a017;
        box-shadow:0 0 5px rgba(212,160,23,0.4);
        outline:none;
    }

    .total-box{
        margin-top:25px; 
        font-size:22px;
        padding:15px; 
        background:#fff3c4; /* kuning pastel */
        border-left:5px solid #d4a017;
        border-radius:8px;
        color:#8b6b00;
        font-weight:bold;
    }

    .btn-kembali{
        margin-top:20px; 
        display:inline-block; 
        padding:10px 22px; 
        background:#b8860b;
        color:white;
        text-decoration:none; 
        border-radius:6px;
        font-weight:bold;
        box-shadow:0 2px 5px rgba(0,0,0,0.2);
    }

    .btn-kembali:hover{
        background:#946d07;
    }
</style>


<script>
function hitung(barangId) {
    let harga  = document.getElementById("harga"+barangId).value;
    let jumlah = document.getElementById("jumlah"+barangId).value;
    let total  = harga * jumlah;

    document.getElementById("total"+barangId).innerText = 
        "Rp " + total.toLocaleString();

    hitungSemua();
}

function hitungSemua() {
    let totalAkhir = 0;
    let totalItems = document.getElementsByClassName("total-item");

    for (let i = 0; i < totalItems.length; i++) {
        let teks = totalItems[i].innerText.replace("Rp","").replace(/,/g,"").trim();
        if (teks !== "" && !isNaN(teks)) {
            totalAkhir += parseInt(teks);
        }
    }

    document.getElementById("totalKeseluruhan").innerText =
        "Total Keseluruhan: Rp " + totalAkhir.toLocaleString();
}
</script>

</head>

<body>

<div class="box">
    <h2>Form Pemesanan Barang</h2>

    <table>
        <tr>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>

        <?php while($b = mysqli_fetch_assoc($barang)) { ?>
        <tr>
            <td><?= $b['nama']; ?></td>

            <td>
                Rp <?= number_format($b['harga']); ?>
                <input type="hidden" id="harga<?= $b['id']; ?>" value="<?= $b['harga']; ?>">
            </td>

            <td>
                <input type="number" min="0" id="jumlah<?= $b['id']; ?>" onkeyup="hitung(<?= $b['id']; ?>)">
            </td>

            <td class="total-item" id="total<?= $b['id']; ?>">Rp 0</td>
        </tr>
        <?php } ?>

    </table>

    <div class="total-box" id="totalKeseluruhan">
        Total Keseluruhan: Rp 0
    </div>

    <a href="index.php" class="btn-kembali">Kembali</a>
</div>

</body>
</html>
