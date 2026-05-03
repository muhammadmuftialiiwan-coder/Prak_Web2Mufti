<?php
class Pegawai {
    public static function __callStatic($perintah, $argumen) {
        $nama = $argumen[0] ?? null;
        $jabatan = $argumen[1] ?? null;
        $gaji = $argumen[2] ?? null;
        $lamaKerja = $argumen[3] ?? null;
        $status = $argumen[4] ?? null;

        if ($nama === null || $jabatan === null || $gaji === null) {
            echo "Info tidak valid!!!\n";
        } else {
            echo "Nama: $nama, Jabatan: $jabatan, Gaji: $gaji, Lama Kerja: $lamaKerja, Status: $status\n";
        }
    }
}

// Pemanggilan
Pegawai::info("Rani", "Manager", "Rp10.000.000", "5 Tahun", "Tetap");
Pegawai::info(null, "Staff", "Rp5.000.000");
?>
