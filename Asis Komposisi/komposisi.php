<?php

class Gedung {
    private $namagedung;
    private $alamatpengelola;
    private $namapengelola;
    private $nomorhp;

    public function __construct($namagedung, $alamatpengelola, $namapengelola, $nomorhp) {
        $this->namagedung      = $namagedung;
        $this->alamatpengelola = $alamatpengelola;
        $this->namapengelola   = $namapengelola;
        $this->nomorhp         = $nomorhp;
    }

    public function getData() {
        return [
            "namagedung" => $this->namagedung,
            "alamat"     => $this->alamatpengelola,
            "pengelola"  => $this->namapengelola,
            "nohp"       => $this->nomorhp
        ];
    }
}

++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    public function getPengelola() {
        return $this->pengelola;
    }
}

?>