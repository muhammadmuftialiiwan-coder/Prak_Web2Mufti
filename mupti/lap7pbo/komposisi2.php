<?php
include "agregasi.php";

// ======== KOMPOSISI BARU (untuk komposisi2) ========

class DetailRuangKomposisi {
    private $kapasitas;
    private $jumlahmeja;
    private $jumlahkursi;
    private $namaRuang;
    private $luasruangan;
    private $nomorlantai;

    public function __construct($kap, $meja, $kursi, $ruang, $luas, $lantai) {
        $this->kapasitas = $kap;
        $this->jumlahmeja = $meja;
        $this->jumlahkursi = $kursi;
        $this->namaRuang = $ruang;
        $this->luasruangan = $luas;
        $this->nomorlantai = $lantai;
    }

    public function getData() {
        return [
            $this->kapasitas,
            $this->jumlahmeja,
            $this->jumlahkursi,
            $this->namaRuang,
            $this->luasruangan,
            $this->nomorlantai
        ];
    }
}

class RuangKomposisi {
    private $detailruang = [];

    public function setDetailRuang(DetailRuangKomposisi $d) {
        $this->detailruang[] = $d;
    }

    public function getDetailRuang() {
        return $this->detailruang;
    }
}

// =====================
// AMBIL DATA DARI AGREGASI
// =====================

$agregasi2 = new JenisRuang();

$agregasi2->tambahdetail(new DetailRuang("Maks 30", "6 Meja", "30 Kursi", "R.401", "45 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 35", "7 Meja", "35 Kursi", "R.402", "50 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 40", "8 Meja", "40 Kursi", "R.403", "55 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 25", "5 Meja", "25 Kursi", "R.404", "40 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 20", "4 Meja", "20 Kursi", "R.405", "35 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 25", "5 Meja", "25 Kursi", "R.406", "38 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 50", "9 Meja", "50 Kursi", "R.407", "65 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 60", "12 Meja", "60 Kursi", "R. Jurusan TI", "80 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 55", "10 Meja", "55 Kursi", "R. Jurusan SI", "75 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 100", "15 Meja", "100 Kursi", "R. Seminar", "120 Meter", 4));
$agregasi2->tambahdetail(new DetailRuang("Maks 20", "3 Meja", "20 Kursi", "R. Arsip Skripsi", "30 Meter", 4));

// ================================
// KONVERSI Agregasi → Komposisi2
// ================================

$komposisi2 = new RuangKomposisi();

foreach ($agregasi2->getRuangan() as $r) {
    $d = $r->getData();
    $komposisi2->setDetailRuang(
        new DetailRuangKomposisi(...$d)
    );
}
?>
