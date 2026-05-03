<?php 
class Guru {
    public $nama;
    public $mapel;
    public $kontak; 

    function __construct($nama, $mapel, $kontak) {
        $this->nama = $nama;
        $this->mapel = $mapel;
        $this->kontak  = $kontak;
    }
}

class Sekolah {
    private $guruList = [];

    function __construct() {
       
        $this->guruList[] = new Guru("Budi", "Matematika", "085712345678");
        $this->guruList[] = new Guru("Ani", "IPA", "081234567890");
        $this->guruList[] = new Guru("Dedi", "Bahasa Inggris", "082345678901");
    }

    function data() { 
        echo $this->guruList[0]->nama . " - " . $this->guruList[0]->mapel . " - " . $this->guruList[0]->kontak . PHP_EOL . "<br>" .
        $this->guruList[0]->nama . " - " . $this->guruList[0]->mapel . " - " . $this->guruList[0]->kontak . PHP_EOL . "<br>" .
        $this->guruList[0]->nama . " - " . $this->guruList[0]->mapel . " - " . $this->guruList[0]->kontak . PHP_EOL . "<br>" .
        $this->guruList[0]->nama . " - " . $this->guruList[0]->mapel . " - " . $this->guruList[0]->kontak . PHP_EOL . "<br>" .
        $this->guruList[0]->nama . " - " . $this->guruList[0]->mapel . " - " . $this->guruList[0]->kontak . PHP_EOL . "<br>" .
        $this->guruList[0]->nama . " - " . $this->guruList[0]->mapel . " - " . $this->guruList[0]->kontak . PHP_EOL . "<br>" .
        $this->guruList[2]->nama . " - " . $this->guruList[2]->mapel . " - " . $this->guruList[2]->kontak . PHP_EOL;
    }
}

$skl = new Sekolah();
$skl->data();
