<?php
class Pasport {
    // Atribut dijadikan private
    private $nama;
    private $harga;
    private $warna;

    // Konstruktor untuk inisialisasi data
    public function __construct($nama, $harga, $warna) {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->warna = $warna;
    }
    public function getNama() {
        return $this->nama;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function getWarna() {
        return $this->warna;
    }


    private function tujuanNegara() {
        if ($this->warna == "hijau") {
            return "Arab";
        } elseif ($this->warna == "merah") {
            return "Amerika";  
        } elseif ($this->warna == "biru") {
            return "Rusia";
        } else {
            return "Tidak diketahui";
        }
    }


    public function tampilkanInfo() {
        echo "{$this->getNama()} membeli pasport dengan harga {$this->getHarga()} 
        dengan kategori warna {$this->getWarna()} ke " . $this->tujuanNegara() . ".";
    }
}

// Membuat objek
$pasport1 = new Pasport("Mufti", "500000", "hijau");
$pasport2 = new Pasport("Nur", "750000", "merah");
$pasport3 = new Pasport("Rahma", "900000", "biru");

// Menampilkan output
$pasport1->tampilkanInfo();
echo "<br>";
$pasport2->tampilkanInfo();
echo "<br>";
$pasport3->tampilkanInfo();
?>
