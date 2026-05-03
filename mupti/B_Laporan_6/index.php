<?php
require_once "makanan.php";
require_once "produk.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Inventaris Gudang</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0d0d0d, #1a1a1a);
    padding: 30px;
    display: flex;
    flex-direction: column;
    align-items: center;
    color: white;
}

/* Card */
.card {
    width: 550px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(12px);
    border-radius: 18px;
    padding: 20px;
    margin-bottom: 35px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    border: 1px solid rgba(255,215,0,0.25);
}

/* Header */
.card-header {
    font-size: 22px;
    font-weight: bold;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(255,215,0,0.4);
    color: #FFD700;
    text-shadow: 0 0 10px rgba(255,215,0,0.6);
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    color: white;
}

td {
    border: 1px solid rgba(255,215,0,0.25);
    padding: 10px;
    font-size: 15px;
    background: rgba(255,255,255,0.03);
}

td:first-child {
    font-weight: bold;
    width: 40%;
    color: #FFF2B5;
}

tr:hover td {
    background: rgba(255,215,0,0.18);
}

/* Alert */
.alert {
    margin-top: 15px;
    padding: 12px;
    background: rgba(255, 180, 0, 0.15);
    border-left: 5px solid #FFB800;
    border-radius: 8px;
    font-size: 14px;
    color: #ffe6b3;
    box-shadow: 0 2px 6px rgba(0,0,0,0.35);
}

</style>
</head>

<body>

<?php
$namaAdmin  = "Muhammad Mufti Ali Iwan162";
$kodeBarang = "Agu-16";
$lokasi     = "Gudang C Rak 21";
$tglMasuk   = "16 Agustus 2025";

// 1. MAKANAN — INDOMIE
echo "<div class='card'>";
$m1 = new Makanan($namaAdmin, "Mie Instan", 20, 5000);
$m1->kode_produk($kodeBarang);
$m1->Header();
$m1->infobarang($lokasi, $tglMasuk, "Makanan Berat");
echo "</div>";

// 2. MAKANAN — BERAS
echo "<div class='card'>";
$m2 = new Makanan($namaAdmin, "Minyak Goreng", 0, 36000);
$m2->kode_produk($kodeBarang);
$m2->Header();
$m2->infobarang($lokasi, $tglMasuk, "Kebutuhan Rumah Tangga");
unset($m2);
echo "</div>";

// 3. PAKET PROMO INDIVIDU
echo "<div class='card'>";
$p1 = new Paket_promo($namaAdmin, "Paket Individu", 0, 499999, ["Baju", "Celana", "Jaket"]);
$p1->kode_produk($kodeBarang);
$p1->Header();
$p1->infobarang($lokasi, $tglMasuk, "Formal");
unset($p1);
echo "</div>";

// 4. PAKET PROMO KELUARGA
echo "<div class='card'>";
$p2 = new Paket_promo($namaAdmin, "Paket Keluarga", 10, 999999, ["Baju Ayah", "Baju Ibu", "Baju Anak"]);
$p2->kode_produk($kodeBarang);
$p2->Header();
$p2->infobarang($lokasi, $tglMasuk, "Daily");
echo "</div>";
?>

</body>
</html>
