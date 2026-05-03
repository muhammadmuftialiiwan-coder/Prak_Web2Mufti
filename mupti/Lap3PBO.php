<?php

// Class induk
class Animal {
    protected $name;
    protected $warna;

    // Konstruktor (untuk isi nilai otomatis)
    public function __construct($name, $warna) {
        $this->name = $name;
        $this->warna = $warna;
    }

    // Method untuk menampilkan info
    public function getInfo() {
        return "Nama: $this->name, Warna: $this->warna";
    }
}

// Class turunan (mewarisi dari Animal)
class Cat extends Animal {
    protected $ras;

    public function __construct($name, $warna, $ras) {
        parent::__construct($name, $warna); // panggil constructor dari Animal
        $this->ras = $ras;
    }

    // Tambahan method untuk suara kucing
    public function Meow() {
        return "$this->name berkata: Meow!";
    }

    // Override method
    public function getInfo() {
        return parent::getInfo() . ", Ras: $this->ras";
    }
}

// Membuat objek
$cat1 = new Cat("Kitty", "Putih", "Persia");

// Menampilkan hasil
echo $cat1->getInfo() . "<br>";
echo $cat1->Meow();
?>
