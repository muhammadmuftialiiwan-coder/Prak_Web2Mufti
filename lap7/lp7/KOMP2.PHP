<?php
// kompagre.php
// Versi komposisi untuk digunakan di index.php

class DetailRuang2 {
    private string $kapasitas;
    private string $jumlahmeja;
    private string $jumlahkursi;
    private string $luasruangan;
    private string $namaruang;
    private int $nomorlantai;

    public function __construct($kapasitas, $jumlahmeja, $jumlahkursi, $luasruangan, $namaruang, $nomorlantai) {
        $this->kapasitas = $kapasitas;
        $this->jumlahmeja = $jumlahmeja;
        $this->jumlahkursi = $jumlahkursi;
        $this->luasruangan = $luasruangan;
        $this->namaruang = $namaruang;
        $this->nomorlantai = $nomorlantai;
    }

    public function getKapasitas() { return $this->kapasitas; }
    public function getJumlahMeja() { return $this->jumlahmeja; }
    public function getJumlahKursi() { return $this->jumlahkursi; }
    public function getLuasRuangan() { return $this->luasruangan; }
    public function getNamaRuang() { return $this->namaruang; }
    public function getNomorLantai() { return $this->nomorlantai; }
}

class JenisRuang2 {
    private array $ruangan = [];

    public function __construct(array $data) {
        foreach ($data as $d) {
            $this->ruangan[] = new DetailRuang2(
                $d['kapasitas'],
                $d['jumlahmeja'],
                $d['jumlahkursi'],
                $d['luasruangan'],
                $d['namaruang'],
                $d['nomorlantai']
            );
        }
    }

    public function getRuangan() {
        return $this->ruangan;
    }
}
