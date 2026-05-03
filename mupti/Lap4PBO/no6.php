<?php
class Profesi {
    public static function deskripsi($info) {
        echo $info . "<br>";
    }

    public static function gaji($nominal) {
        echo "Gaji: Rp" . number_format($nominal, 0, ',', '.') . "<br>";
    }

    public static function jam_kerja($jam) {
        echo "Jam Kerja: $jam jam/hari<br><br>";
    }
}

class Polisi extends Profesi {
    public static function info($nama, $jabatan, $gaji, $jam) {
        self::deskripsi("Polisi: $nama ($jabatan)");
        self::gaji($gaji);
        self::jam_kerja($jam);
    }
}

class Dokter extends Profesi {
    public static function info($rs, $spesialis, $gaji, $jam) {
        self::deskripsi("Dokter $spesialis di $rs");
        self::gaji($gaji);
        self::jam_kerja($jam);
    }
}

class Guru extends Profesi {
    public static function info($sekolah, $mapel, $gaji, $jam) {
        self::deskripsi("Guru $mapel di $sekolah");
        self::gaji($gaji);
        self::jam_kerja($jam);
    }
}

// Output program
echo "=================================<br>";
Polisi::info("Budi", "Kapolsek", 8000000, 8);

echo "=================================<br>";
Dokter::info("RS Harapan", "Anak", 15000000, 10);

echo "=================================<br>";
Guru::info("SMA 1 Jakarta", "Matematika", 6000000, 7);
echo "=================================<br>";
?>
