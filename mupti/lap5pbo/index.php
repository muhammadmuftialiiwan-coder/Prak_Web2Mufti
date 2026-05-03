<?php
require_once "Tunai.php";
require_once "Kartu.php";
require_once "Mobile.php";

echo "<pre>";

$nama = "Muhammad Mufti Ali Iwan";
$nim = "162";

// ===============================================
// CASH 1
// ===============================================
$p1 = new Cash($nama, 500000, $nim, 50000, 100000);

echo "<u><b><i>$nama Melakukan pembayaran Cash (tunai)</i></b></u>\n\n";
echo "{$nama}($nim) Membawa uang sebanyak " . number_format(500000,2,',','.') . "\n";
echo "Total belanja Rp : " . number_format($p1->getBelanja(),2,',','.') . "\n";
echo "Total Bayar Rp   : " . number_format($p1->getBayar(),2,',','.') . "\n";
echo $p1->verifikasi("12345", "lunas") . "\n";
echo $p1->nota() . "\n";
echo "Sisa uang {$nama} Saat ini adalah " . number_format($p1->Sisa_saldo(),2,',','.') . "\n\n";

// ===============================================
// CASH 2
// ===============================================
$p2 = new Cash($nama, 500000, $nim, 100000, 100000);

echo "<u><b><i>$nama Melakukan pembayaran Cash (tunai)</i></b></u>\n\n";
echo "{$nama}($nim) Membawa uang sebanyak 500.000,00\n";
echo "Total belanja Rp : " . number_format($p2->getBelanja(),2,',','.') . "\n";
echo "Total Bayar Rp   : " . number_format($p2->getBayar(),2,',','.') . "\n";
echo $p2->verifikasi("12345", "lunas") . "\n";
echo $p2->nota() . "\n";
echo "Sisa uang {$nama} Saat ini adalah " . number_format($p2->Sisa_saldo(),2,',','.') . "\n\n";

// ===============================================
// CASH 3
// ===============================================
$p3 = new Cash($nama, 500000, $nim, 150000, 100000);

echo "<u><b><i>$nama Melakukan pembayaran Cash (tunai)</i></b></u>\n\n";
echo "{$nama}($nim) Membawa uang sebanyak 500.000,00\n";
echo "Total belanja Rp : " . number_format($p3->getBelanja(),2,',','.') . "\n";
echo "Total Bayar Rp   : " . number_format($p3->getBayar(),2,',','.') . "\n";
echo $p3->verifikasi("12345", "lunas") . "\n";
echo $p3->nota() . "\n";
echo "Sisa uang {$nama} Saat ini adalah 350.000,00\n\n";


/* ===========================
   E–WALLET OUTPUT SESUAI CONTOH
   =========================== */

$ewa = new Ewallet($nama, 200000, $nim);
$ewa->hitungBayar(50500);

echo "<u><b><i>$nama Melakukan Pembayaran E-Wallet: Dana</i></b></u>\n\n";
echo "{$nama}($nim) Mempunyai saldo sebanyak " . number_format(200000,2,',','.') . "\n";
echo "Total belanja RP : " . number_format(50500,2,',','.') . "\n";
echo "Biaya Transaksi : " . number_format(500,2,',','.') . "\n";
echo "Total Bayar : " . number_format($ewa->hitungBayar(50500),2,',','.') . "\n";
echo $ewa->verifikasi("12345", "Terbayar Lunas") . "\n";
echo $ewa->nota() . "\n\n";

/* ===========================================================
   OUTPUT PEMBAYARAN DEBIT BNI (FORMAT SESUAI PERMINTAAN)
   =========================================================== */

echo "<u><b><i>$nama Melakukan Pembayaran Kartu Debit BNI</i></b></u>\n\n";

$debit = new Debit($nama, 200000, $nim, "BNI");
$total_bayar = $debit->hitungBayar(51000);

echo "{$nama}($nim) Mempunyai saldo sebanyak " . number_format(200000, 2, ',', '.') . "\n";
echo "Belanja : " . number_format(51000, 2, ',', '.') . "\n";
echo "Biaya Pajak (2%) : " . number_format(51000 * 0.02, 2, ',', '.') . "\n";
echo "Total Bayar : " . number_format($total_bayar, 2, ',', '.') . "\n";
echo $debit->verifikasi("12345", "Lunas") . "\n";
echo $debit->nota() . "\n";
echo "Sisa saldo {$nama}: " . number_format($debit->Sisa_saldo(), 2, ',', '.') . "\n\n";


echo "</pre>";

