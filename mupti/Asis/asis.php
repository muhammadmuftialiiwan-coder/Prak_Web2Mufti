<?php

interface Fasilitas {
    public function fasilitas();
}


abstract class Kamar implements Fasilitas {
    protected $durasi;

    public function __construct($durasi)
    {
        $this->durasi = $durasi;
    }

    // method abstract
    abstract public function hitung_total();

    // method biasa
    public function total()
    {
        return $this->hitung_total();
    }
}


class Regular extends Kamar {
    public function fasilitas()
    {
        return "Fasilitas: TV, AC, Kamar Mandi Dalam";
    }

    public function hitung_total()
    {
        return 300000 * $this->durasi;
    }
}


class VIP extends Kamar {
    public function fasilitas()
    {
        return "Fasilitas: TV, AC, Kamar Mandi Dalam, Mini Bar, Breakfast";
    }

    public function hitung_total()
    {
        $tarif_base = 500000 * $this->durasi;
        $tarif_tambahan = 50000; 
        return $tarif_base + $tarif_tambahan;
    }
}


$reg = new Regular(5);  
$vip = new VIP(5);       

echo $reg->fasilitas() . "<br>";
echo "Total Regular: Rp " . number_format($reg->total()) . "<br><br>";

echo $vip->fasilitas() . "<br>";
echo "Total VIP: Rp " . number_format($vip->total());
?>