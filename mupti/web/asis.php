<?php
function kelompokUsia($usia){
    if($usia >= 1 && $usia <= 7){
        return "Anak-anak";
    } elseif($usia >= 8 && $usia <= 18){
        return "Remaja";
    } elseif($usia >= 19 && $usia <= 30){
        return "Dewasa";
    } elseif($usia > 30){
        return "Orang Tua";
    } else {
        return "Usia tidak valid";
    }
}

// Contoh penggunaan:
$usia = 39;
echo "Kelompok usia untuk usia $usia tahun adalah: " . kelompokUsia($usia);
 ?>