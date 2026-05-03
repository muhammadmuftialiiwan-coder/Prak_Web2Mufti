<?php
class Password {
    // atribut public dan private
    public $pemilik;
    private $nomorPaspor;

    // konstruktor opsional
    public function __construct($pemilik = "", $nomorPaspor = "") {
        $this->pemilik = $pemilik;
        if ($nomorPaspor !== "") {
            $this->setNomorPaspor($nomorPaspor);
        }
    }

    // setter untuk nomor paspor (private atribut)
    public function setNomorPaspor($nomor) {
        // contoh validasi sederhana: hanya izinkan alfanumerik dan panjang 6-20
        if (preg_match('/^[A-Za-z0-9]{6,20}$/', $nomor)) {
            $this->nomorPaspor = $nomor;
            return true;
        } else {
            // bisa lempar exception atau kembalikan false jika tidak valid
            return false;
        }
    }

    // getter untuk nomor paspor
    public function getNomorPaspor() {
        // jika ingin merahasiakan sebagian, bisa di-masking di sini
        if ($this->nomorPaspor === null) {
            return null;
        }
        // contoh: tampilkan hanya 2 char pertama dan sisanya diganti '*'
        $len = strlen($this->nomorPaspor);
        if ($len <= 4) {
            return str_repeat('*', $len);
        }
        $visible = substr($this->nomorPaspor, 0, 2);
        $masked = str_repeat('*', $len - 2);
        return $visible . $masked;
    }

    // (opsional) setter/getter untuk pemilik juga
    public function setPemilik($nama) {
        $this->pemilik = $nama;
    }

    public function getPemilik() {
        return $this->pemilik;
    }
}

// Membuat dua objek
$akun1 = new Password("Ahmad", "A1234567");
$akun2 = new Password();
$akun2->setPemilik("Siti");
$set_ok = $akun2->setNomorPaspor("B7654321");

// Menampilkan contoh penggunaan
echo "Akun 1: Pemilik = " . $akun1->getPemilik() . PHP_EOL;
echo "Akun 1: Nomor Paspor (masked) = " . $akun1->getNomorPaspor() . PHP_EOL;

echo "Akun 2: Pemilik = " . $akun2->pemilik . PHP_EOL; // atribut public bisa diakses langsung
echo "Akun 2: Set nomor paspor berhasil? " . ($set_ok ? "Ya" : "Tidak") . PHP_EOL;
echo "Akun 2: Nomor Paspor (masked) = " . $akun2->getNomorPaspor() . PHP_EOL;
?>