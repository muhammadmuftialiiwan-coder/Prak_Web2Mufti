<?php
// aggregasi.php
require_once __DIR__ . '/komposisi.php'; // optional if you want cross-use; safe to include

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
    // menampung array DetailRuang
    private array $ruangan = [];

    public function __construct(array $ruangan = []) {
        $this->ruangan = $ruangan;
    }

    public function tambahdetail(DetailRuang $detail): void {
        $this->ruangan[] = $detail;
    }

    public function getRuangan(): array {
        return $this->ruangan;
    }
}
