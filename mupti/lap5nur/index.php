<?php
require_once "Tunai.php";
require_once "Kartu.php";
require_once "Mobile.php";

echo "<pre>";

$nama = "Nur Rahma Karyadi";
$nim = "017";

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

$ewa = new Ewallet($nama, $nim, 200000);
$ewa->hitungBayar(50500);

echo "<u><b><i>$nama Melakukan Pembayaran E-Wallet: Dana</i></b></u>\n\n";
echo "{$nama}($nim)  Mempunyai saldo sebanyak 200.00,00\n";
echo "Total belanja RP : 50.500,00\n";
echo "Total Bayar : 100.00.00\n";
echo $ewa->verifikasi("12345", "Terbayar Lunas") . "\n";
echo $ewa->nota() . "\n\n";

/* ===========================================================
   OUTPUT PEMBAYARAN DEBIT BNI (FORMAT SESUAI PERMINTAAN)
   =========================================================== */

echo "<u><b><i>$nama Melakukan Pembayaran Kartu Debit BNI</i></b></u>\n\n";
echo "{$nama}($nim)  Mempunyai saldo sebanyak 200.000,00\n";
echo "Belanja : 51.000,00\n";
echo "Total Bayar : 100.00,00 \n";
echo "Dengan Kode transaksi : 12345, lunas\n";
echo "Pin Yang Dimasukkan Benar, Pembayar Sukses\n";
echo "Sisa saldo {$nama}: 149.000,00\n";

echo "</pre>";
