<?php
// komposisi_teater.php

class Teater {
    public string $nama;
    public string $genre;
    public string $studio;
    public int $jumlah_pemain;

    public function __construct($nama, $genre, $studio, $jumlah_pemain) {
        $this->nama = $nama;
        $this->genre = $genre;
        $this->studio = $studio;
        $this->jumlah_pemain = $jumlah_pemain;
    }
}

class Penyelenggara {
    private array $daftar_teater = [];

    // KOMPOSISI: objek Teater dimiliki penuh oleh Penyelenggara
    public function add_teater($nama, $genre, $studio, $jumlah_pemain) {
        $this->daftar_teater[] = new Teater($nama, $genre, $studio, $jumlah_pemain);
    }

    public function get_teater() {
        return $this->daftar_teater;
    }
}
