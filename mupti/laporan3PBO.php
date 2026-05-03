<?php
// Superclass
class Vehicle {
    protected $brand;
    protected $year;

    public function __construct($brand, $year) {
        $this->brand = $brand;
        $this->year = $year;
    }

    public function getInfo() {
        return "Kendaraan merek {$this->brand}, tahun {$this->year}.";
    }
}

// Subclass Motorcycle
class Motorcycle extends Vehicle {
    protected $type;

    public function __construct($brand, $year, $type) {
        parent::__construct($brand, $year);
        $this->type = $type;
    }

    // Override
    public function getInfo() {
        return "Motor {$this->brand} tahun {$this->year}, tipe {$this->type}.";
    }
}

// Subclass Car
class Car extends Vehicle {
    protected $doors;

    public function __construct($brand, $year, $doors) {
        parent::__construct($brand, $year);
        $this->doors = $doors;
    }

    // Override
    public function getInfo() {
        return "Mobil {$this->brand} tahun {$this->year}, memiliki {$this->doors} pintu.";
    }
}

// Membuat dua objek
$motor = new Motorcycle("Yamaha", 2022, "Sport");
$mobil = new Car("Toyota", 2021, 4);

// Menampilkan hasil
echo $motor->getInfo() . "<br>";
echo $mobil->getInfo() . "<br>";
?>
