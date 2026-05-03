<?php

class Pengelola {
    private string $nama;
    private string $alamat;
    private string $nomorhp;

    public function __construct(string $nama, string $alamat, string $nomorhp) {
        $this->nama = $nama;
        $this->alamat = $alamat;
        $this->nomorhp = $nomorhp;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getAlamat(): string {
        return $this->alamat;
    }

    public function getNomorHP(): string {
        return $this->nomorhp;
    }
}

class Gedung {
    private string $namagedung;
    private Pengelola $pengelola;

    public function __construct(string $namagedung = '', string $alamatpengelola = '', string $namaPengelola = '', string $nomorhp = '') {
        $this->namagedung = $namagedung;
        
        $this->pengelola = new Pengelola($namaPengelola, $alamatpengelola, $nomorhp);
    }

    public function getNamaGedung(): string {
        return $this->namagedung;
    }

    public function getPengelola(): Pengelola {
        return $this->pengelola;
    }

    public function getAlamatPengelola(): string {
        return $this->pengelola->getAlamat();
    }

    public function getNamaPengelola(): string {
        return $this->pengelola->getNama();
    }

    public function getNomorHP(): string {
        return $this->pengelola->getNomorHP();
    }

    public function setNomorHP(string $hp): void {
        
        $this->pengelola = new Pengelola($this->pengelola->getNama(), $this->pengelola->getAlamat(), $hp);
    }
}

