<?php
interface Kendaraan {
    public function mesin();
    public function jalan($kecepatan, $jarak);
    public function bahan_bakar($jenis, $jumlah, $harga);
}

class KendaraanUmum implements Kendaraan {
    private $nama, $mesin;

    public function __construct($nama, $mesin) {
        $this->nama = $nama;
        $this->mesin = $mesin; 
    }

    public function mesin() {
        echo "$this->nama: Mesin $this->mesin<br>";
    }

    public function jalan($kecepatan, $jarak) {
        echo "$this->nama menempuh $jarak km dengan kecepatan $kecepatan km/jam<br>";
    }

    public function bahan_bakar($jenis, $jumlah, $harga) {
        echo "$this->nama pakai $jumlah liter $jenis seharga $harga<br><br>";
    }
}

$kendaraan = [
    new KendaraanUmum("Motor", "150cc"),
    new KendaraanUmum("Mobil", "2000cc"),
    new KendaraanUmum("Truk", "Diesel 5000cc"),
    new KendaraanUmum("Helikopter", "Turbin")
];

foreach ($kendaraan as $k) {
    $k->mesin();
    $k->jalan(100, 50);
    $k->bahan_bakar("Pertamax", 5, "Rp50.000");
}
?>
 