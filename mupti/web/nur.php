<?php

// Masukkan angka langsung di dalam PHP
$angka1 = 30;
$angka2 = 5;

// Pilih operator: +, -, *, /, %
$operator = "*"; 

$hasil = "";

switch ($operator) {
    case '+':
        $hasil = $angka1 + $angka2;
        break;
    case '-':
        $hasil = $angka1 - $angka2;
        break;
    case '*':
        $hasil = $angka1 * $angka2;
        break;
    case '/':
        if ($angka2 == 0) {
            $hasil = "Tidak bisa membagi dengan nol.";
        } else {
            $hasil = $angka1 / $angka2;
        }
        break;
    case '%':
        if ($angka2 == 0) {
            $hasil = "Modulus dengan nol tidak diperbolehkan.";
        } else {
            $hasil = $angka1 % $angka2;
        }
        break;
    default:
        $hasil = "Operator tidak valid.";
}

echo "Hasil: " . $hasil;

?>
