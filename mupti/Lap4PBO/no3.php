<?php
class Laptop {
    public function ON() { echo "Laptop menyala<br>"; }
    public function OFF() { echo "Laptop mati<br>"; }
}

class Komputer {
    public function ON() { echo "Komputer menyala<br>"; }
    public function OFF() { echo "Komputer mati<br>"; }
}

class Handphone {
    public function ON() { echo "Handphone menyala<br>"; }
    public function OFF() { echo "Handphone mati<br>"; }
}

class Device {
    public function power($device) {
        $device->ON();
        $device->OFF();
    }
}

$dev = new Device();
$dev->power(new Laptop());
$dev->power(new Komputer());
$dev->power(new Handphone());
?>
