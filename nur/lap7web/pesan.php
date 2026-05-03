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
    font-family: Arial, sans-serif;
    padding: 20px; 
    background: #ffe6f2; /* Pink pastel lembut */
}

.box {
    width: 750px; 
    margin:auto; 
    background:white;
    padding:25px; 
    border-radius:15px; 
    box-shadow:0 0 15px rgba(255,105,180,0.25);
    border-top: 6px solid #ff66b2; /* Pink utama */
}


h2 {
    color:#cc2e7e;
    margin-bottom: 12px;
}


table { 
    width:100%; 
    border-collapse: collapse; 
    margin-top:15px; 
    border-radius: 8px;
    overflow: hidden;
}

th {
    background:#ff66b2; 
    color:white; 
    padding:12px;
    border:1px solid #ff4da6;
    font-weight: bold;
}

td { 
    border:1px solid #ffcce6; 
    padding:12px; 
    text-align:center; 
    background:#fff7fb; 
    color:#b03060;
}


tr:hover td {
    background: #ffe0f0;
    transition: 0.2s;
}


input[type=number]{
    width:90px; 
    padding:7px; 
    border:1px solid #ffb3d9;
    border-radius:6px;
    background:#fff0f7;
    color:#cc2e7e;
}

input[type=number]:focus{
    border-color:#ff66b2;
    box-shadow:0 0 6px rgba(255,102,178,0.5);
    outline:none;
}

.total-box{
    margin-top:25px; 
    font-size:22px;
    padding:18px; 
    background:#ffd6e8; 
    border-left:6px solid #ff66b2;
    border-radius:10px;
    color:#b02c72;
    font-weight:bold;
}


.btn-kembali{
    margin-top:20px; 
    display:inline-block; 
    padding:12px 25px; 
    background:#ff66b2;
    color:white;
    text-decoration:none; 
    border-radius:8px;
    font-weight:bold;
    box-shadow:0 3px 6px rgba(255,105,180,0.4);
}

.btn-kembali:hover{
    background:#cc2e7e;
    box-shadow:0 4px 8px rgba(204,46,126,0.5);
}


a.btn {
    padding: 7px 12px;
    background: #d9368b; 
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    box-shadow:0 2px 4px rgba(217,54,139,0.4);
}

a.btn:hover {
    background: #b02c72;
}


a.edit {
    padding: 7px 12px;
    background: #ff85c2; 
    color: white;
    border-radius: 6px;
    text-decoration:none;
    font-weight: bold;
}

a.edit:hover {
    background: #e673ad;
}


a.btn-pesan {
    padding: 7px 12px;
    background: #ff99cc; 
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    box-shadow:0 2px 5px rgba(255,153,204,0.4);
}

a.btn-pesan:hover {
    background: #e673ad;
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
