<?php
// kompagre.php
// Versi komposisi untuk digunakan di index.php

class DetailRuang {
    private string $kapasitas;
    private string $jumlahmeja;
    private string $jumlahkursi;
    private string $luasruangan;
    private string $namaruang;
    private int $nomorlantai;

    public function __construct(string $kapasitas, string $jumlahmeja, string $jumlahkursi, string $luasruangan, string $namaruang, int $nomorlantai) {
        $this->kapasitas = $kapasitas;
        $this->jumlahmeja = $jumlahmeja;
        $this->jumlahkursi = $jumlahkursi;
        $this->luasruangan = $luasruangan;
        $this->namaruang = $namaruang;
        $this->nomorlantai = $nomorlantai;
    }

    public function getKapasitas(): string { return $this->kapasitas; }
    public function getJumlahMeja(): string { return $this->jumlahmeja; }
    public function getJumlahKursi(): string { return $this->jumlahkursi; }
    public function getLuasRuangan(): string { return $this->luasruangan; }
    public function getNamaRuang(): string { return $this->namaruang; }
    public function getNomorLantai(): int { return $this->nomorlantai; }
}

class JenisRuang {
    private array $ruangan = [];

    public function __construct(array $dataRuang = []) {
        // membuat DetailRuang di dalam konstruktor → komposisi
        foreach ($dataRuang as $item) {
            $this->ruangan[] = new DetailRuang(
                $item['kapasitas'],
                $item['jumlahmeja'],
                $item['jumlahkursi'],
                $item['luasruangan'],
                $item['namaruang'],
                $item['nomorlantai']
            );
        }
    }

    public function getRuangan(): array {
        return $this->ruangan;
    }
}
