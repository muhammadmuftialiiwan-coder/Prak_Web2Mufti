<?php
class orang { // class induk bernama 'orang'
    protected $nama; // properti untuk menyimpan nama
    protected $umur; // properti untuk menyimpan umur

    // method constructor: otomatis dijalankan saat objek dibuat
    public function __construct($n, $u) { // menerima parameter nama ($n) dan umur ($u)
        $this->nama = $n; // inisialisasi properti nama
        $this->umur = $u; // inisialisasi properti umur
    }

    // method untuk mengambil nilai nama
    public function getnama() {
        return $this->nama; // mengembalikan nilai nama
    }

    // method untuk mengambil nilai umur
    public function getumur() {
        return $this->umur; // mengembalikan nilai umur
    }
}

// =====================================
// OBJEK DARI CLASS ORANG
// =====================================
$org = new orang("Mufti", 21); // membuat objek baru dari class orang
echo "Nama Saya " . $org->getnama() . " Dengan umur " . $org->getumur() . "<br>"; 
// menampilkan nama dan umur dari objek $org


// =====================================
// CLASS MAHASISWA (CLASS TURUNAN DARI ORANG)
// =====================================
class mahasiswa extends orang { // class mahasiswa mewarisi (extends) class orang
    protected $id; // properti tambahan untuk menyimpan NIM

    // constructor class mahasiswa dengan tambahan parameter NIM
    public function __construct($n, $u, $nim) { // menerima parameter nama ($n), umur ($u), dan NIM ($nim)
        parent::__construct($n, $u); // memanggil constructor dari class orang (class induk)
        $this->id = $nim; // inisialisasi properti id dengan nilai NIM
    } 

    // method untuk mengambil nilai NIM
    public function getnim() {
        return $this->id; // mengembalikan nilai NIM
    }

    // method ini menimpa (override) getnama() dari class orang
    public function getnama() {
        // menampilkan nama dan sekaligus NIM
        return $this->nama . " Dengan NIM " . $this->id;
    }
} // penutup class mahasiswa


// =====================================
// OBJEK DARI CLASS MAHASISWA
// =====================================
$mhs = new mahasiswa("Mufti", 21, "60200124162"); // membuat objek baru dari class mahasiswa

// menampilkan nama, NIM, dan umur dari objek $mhs
echo "Nama Saya " . $mhs->getnama() . ", Umur " . $mhs->getumur();

?>
