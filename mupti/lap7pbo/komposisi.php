<?php
class Pengelola {
    private $pengelola = [];

    public function setPengelola($kelola) {
        $this->pengelola[] = $kelola;
    }

    public function getPengelola() {
        return $this->pengelola;
    }
}

class Gedung {
    private $namagedung;
    private $alamatpengelola;
    private $namapengelola;
    private $nomorhp;
    private $pengelola;

    public function __construct($nama, $alamat, $namaPengelola, $hp) {
        $this->namagedung = $nama;
        $this->alamatpengelola = $alamat;
        $this->namapengelola = $namaPengelola;
        $this->nomorhp = $hp;
        $this->pengelola = new Pengelola();
        $this->pengelola->setPengelola($namaPengelola);
    }

    public function getNama() { return $this->namagedung; }
    public function getAlamat() { return $this->alamatpengelola; }
    public function getPengelola() { return $this->namapengelola; }
    public function getHp() { return $this->nomorhp; }
}
?>
