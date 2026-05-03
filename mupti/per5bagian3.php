<?php

// statik polimorfisme 
class InfoHewan {
    public static function __callStatic($jenis, $argumen)
    {
        $nama = $argumen[0] ?? 'masukkan nama';
        $umur = $argumen[1] ?? 'masukkan umur';

        if ($jenis == "anjing") {
            echo "Anjing saya bernama " . $nama . ", umurnya " . $umur . " tahun.<br>";
        } elseif ($jenis == "kucing") {
            echo "Kucing saya bernama " . $nama . ", dia berumur " . $umur . " tahun. Dia suka mengeong.<br>";
        } else {
            echo "Jenis hewan tidak diketahui.<br>";
        }
    }
}

// Contoh pemanggilan
InfoHewan::anjing("Buddy", 3);
InfoHewan::kucing("Mimi", 2);
InfoHewan::anjing(null);
InfoHewan::ular("Sly", 1);

?> 