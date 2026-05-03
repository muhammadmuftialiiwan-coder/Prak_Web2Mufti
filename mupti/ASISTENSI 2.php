<?php
// kelas induk
class sport {
    public $nama;
    public $umur;

    public function __construct($nama, $umur) {
        $this->nama = $nama;
        $this->umur = $umur;
}
// method yang di overide oleh subclass
public function infoOlahraga() {
    return "Nama Atlet: {$this->nama}, Umur: {$this->umur}";
}
}
// subclass 1 badminton
class badminton extends sport {
    public $nama_lapangan;

    public function __construct($nama, $umur, $nama_lapangan) {
        parent ::__construct($nama, $umur);
        $this->nama_lapangan = $nama_lapangan;
    }

    // overide method dari kelas induk
    public function infoOlahraga() {
        return "Badminton di mainkan oleh: {$this->nama}, Umur: {$this->umur}, Di lapangan: {$this->nama_lapangan}";
    }
}

// subclass 2 tennis
class Tennis extends sport {
    public $nama_lapangan;

    public function __construct($nama, $umur, $nama_lapangan){
        parent ::__construct($nama, $umur);
        $this->nama_lapangan = $nama_lapangan;
        
    }
    // overide method dari kelas induk
    public function infoOlahraga(){
        return "Tennis di mainkan oleh: {$this->nama}, Umur: {$this->umur}, Di lapangan: {$this->nama_lapangan}";
    }
}
// class 3 bola
class Bola extends sport {
    public $nama_lapangan;

    public function __construct($nama, $umur, $nama_lapangan){
        parent ::__construct($nama, $umur);
        $this->nama_lapangan = $nama_lapangan;
    }
}
// subclass dari bola : sepak bola
class Sepak_Bola extends Bola {
    public $jenis_lapangan;

    public function __construct($nama, $umur, $nama_lapangan, $jenis_lapangan){
        parent ::__construct($nama, $umur, $nama_lapangan);
        $this->jenis_lapangan = $jenis_lapangan;
    }
    // method baru (tidak overide)
    public function jenisPermainan() {
        return "sepak bola di mainkan di lapangan : {$this->jenis_lapangan}";
    }
}
// subclass dari bola : futsal
class Futsal extends Bola {
    public $jenis_lapangan;

    public function __construct($nama, $umur, $nama_lapangan, $jenis_lapangan){
        parent ::__construct($nama, $umur, $nama_lapangan);
        $this->jenis_lapangan = $jenis_lapangan;
    }
    // method baru (tidak overide)
    public function jenisPermainan() {
        return "futsal di mainkan di lapangan : {$this->jenis_lapangan}";

    }
}

// output
$badminton = new badminton("Nur", 20, "Gor A");
echo $badminton->infoOlahraga(). "<br>";

$tennis = new Tennis("Mufti", 21, "Gor B");
echo $tennis->infoOlahraga(). "<br>";

$bola = new Bola ("bayu", 22, "Gor C");
echo $bola->infoOlahraga(). "<br>";

$sepak_bola = new Sepak_Bola ("Rian", 23, "LapA","Rumput");
echo $sepak_bola->jenisPermainan(). "<br>";

$futsal = new Futsal ("Dani", 24, "LapB", "Karet");
echo $futsal->jenisPermainan(). "<br>";
?> 