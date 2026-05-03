<?php
class DetailRuang {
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

class JenisRuang {
    private $ruangan = [];

    public function tambahdetail(DetailRuang $d) {
        $this->ruangan[] = $d;
    }

    public function getRuangan() {
        return $this->ruangan;
    }
}
?>
