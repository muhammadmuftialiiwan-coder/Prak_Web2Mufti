<?php
// komposisi.php

class Pengelola {
    // menyimpan array pengelola (nama_nim)
    private array $pengelola = [];

    public function __construct(array $pengelola = []) {
        $this->pengelola = $pengelola;
    }

    public function setPengelola(array $pengelola): void {
        $this->pengelola = $pengelola;
    }

    public function addPengelola(string $nama): void {
        $this->pengelola[] = $nama;
    }

    public function getPengelola(): array {
        return $this->pengelola;
    }
}

class Gedung {
    private string $namagedung;
    private string $alamatpengelola;
    private array $namapengelola = [];
    private string $nomorhp;

    public function __construct(string $namagedung = '', string $alamatpengelola = '', array $namapengelola = [], string $nomorhp = '') {
        $this->namagedung = $namagedung;
        $this->alamatpengelola = $alamatpengelola;
        $this->namapengelola = $namapengelola;
        $this->nomorhp = $nomorhp;
    }

    // set pengelola menerima array (sesuai soal)
    public function setPengelola(array $kelola): void {
        $this->namapengelola = $kelola;
    }

    public function getNamaGedung(): string {
        return $this->namagedung;
    }

    public function getAlamatPengelola(): string {
        return $this->alamatpengelola;
    }

    public function getNamaPengelola(): array {
        return $this->namapengelola;
    }

    public function getNomorHP(): string {
        return $this->nomorhp;
    }

    public function setNomorHP(string $hp): void {
        $this->nomorhp = $hp;
    }
}
