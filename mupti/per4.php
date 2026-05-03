<?php

// ==============================
// CLASS ORANG
// ==============================
class orang { // class induk (parent class)
    protected $nama; // properti untuk menyimpan nama
    protected $umur; // properti untuk menyimpan umur

    // constructor otomatis dipanggil saat objek dibuat
    public function __construct($n, $u) {
        $this->nama = $n; // inisialisasi nilai properti nama
        $this->umur = $u; // inisialisasi nilai properti umur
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

// ==============================
// OBJEK DARI CLASS ORANG
// ==============================
$org = new orang("Mufti", 21); // membuat objek baru dari class orang
echo "Nama Saya " . $org->getnama() . " Dengan umur " . $org->getumur() . "<br>"; 
// menampilkan data nama dan umur dari objek $org


// ==============================
// CLASS MAHASISWA (PEWARIS CLASS ORANG)
// ==============================
class mahasiswa extends orang { // class mahasiswa mewarisi class orang
    protected $id; // properti tambahan untuk NIM

    // constructor di class mahasiswa dengan tambahan parameter NIM
    public function __construct($n, $u, $nim) {
        parent::__construct($n, $u); // memanggil constructor milik class orang
        $this->id = $nim; // inisialisasi properti id dengan nilai nim
    }

    // method untuk mengambil nilai nim
    public function getnim() {
        return $this->id; // mengembalikan nilai nim
    }

    // method untuk menimpa (override) getnama dari class orang
    public function getnama() {
        return $this->nama . " Dengan NIM " . $this->id; 
        // menampilkan nama dan NIM sekaligus
    }
} // ✅ Menutup class mahasiswa di sini


// ==============================
// OBJEK DARI CLASS MAHASISWA
// ==============================
$mhs = new mahasiswa("Mufti", 21, "60200124162"); // membuat objek baru dari class mahasiswa
echo "Nama Saya " . $mhs->getnama() . " Dengan umur " . $mhs->getumur(); 
// menampilkan nama, NIM, dan umur dari objek $mhs

?>
