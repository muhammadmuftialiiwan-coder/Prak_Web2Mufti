<?php
// Dynamic Polimorfisme
class Shape {
    public function luas() {
        return 0;
    }
    public function keliling() {
        return 0;
    }
}

class Persegi extends Shape {
    private $sisi;
    public function __construct($s) {
        $this->sisi = $s;
    }
    public function luas() {
        return $this->sisi * $this->sisi;
    }
    public function keliling() {
        return 4 * $this->sisi;
    }
}

class Lingkaran extends Shape {
    private $radius;
    public function __construct($r) {
        $this->radius = $r;
    }
    public function luas() {
        return pi() * $this->radius * $this->radius;
    }

    }


// Membuat objek
$square = new Persegi(5);
$circle = new Lingkaran(10);

// Pemanggilan method
echo "Luas Lingkaran: " . $circle->luas() . "<br>"
    . "Keliling Lingkaran: " . $circle->keliling() . "<br><br>";

echo "Luas Persegi: " . $square->luas() . "<br>"
    . "Keliling Persegi: " . $square->keliling() . "<br>";
?>
