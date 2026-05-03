<?php
// Mendefinisikan interface bernama Kerja
interface Kerja {
    // Method Tugas wajib diimplementasikan oleh kelas yang menggunakan interface ini
    public function Tugas();
}

// Membuat kelas abstrak bernama Pekerjaan
abstract class Pekerjaan {
    // Properti yang hanya bisa diakses oleh kelas ini dan turunannya
    protected $nama, $gaji;

    // Konstruktor untuk menginisialisasi nama dan gaji
    public function __construct($nama, $gaji) {
        $this->nama = $nama; // Menyimpan nama pekerja
        $this->gaji = $gaji; // Menyimpan gaji pekerja
    }

    // Method untuk mengambil nama pekerja
    public function getNama() {
        return $this->nama; // Mengembalikan nilai properti nama
    }

    // Method untuk mengambil gaji yang sudah diformat
    public function getGaji() {
        // Mengembalikan gaji dalam format ribuan (contoh: 15.000.000)
        return number_format($this->gaji, 0, ',', '.');
    }

    // Method abstrak yang harus diimplementasikan oleh kelas turunan
    abstract public function deskripsi();
}

// Kelas Dokter mewarisi Pekerjaan dan mengimplementasikan interface Kerja
class Dokter extends Pekerjaan implements Kerja {
    // Implementasi dari method deskripsi() yang wajib ada
    public function deskripsi() {
        return "Dokter Adalah Seseorang Yang Berprofesi Untuk Merawat Dan Menyembuhkan Pasien.";
    }

    // Implementasi dari method Tugas() dari interface Kerja
    public function Tugas() {
        return "Tugas Dokter Adalah Memeriksa, Mendiagnosa, Mengobati, Dan Mencegah Penyakit Pada Pasien.";
    }
}

// Kelas Guru juga mewarisi Pekerjaan dan mengimplementasikan Kerja
class Guru extends Pekerjaan implements Kerja {
    // Properti tambahan khusus untuk Guru
    private $jamKerja;

    // Konstruktor dengan 3 parameter: nama, gaji, dan jam kerja
    public function __construct($n, $g, $j) {
        // Memanggil konstruktor dari kelas induk (Pekerjaan)
        parent::__construct($n, $g);
        $this->jamKerja = $j; // Menyimpan jam kerja
    }

    // Method untuk mengambil jam kerja guru
    public function getJamKerja() {
        return $this->jamKerja . " Jam Perhari"; // Mengembalikan jam kerja dalam teks
    }

    // Implementasi deskripsi() dari kelas abstrak
    public function deskripsi() {
        return "Guru Adalah Seseorang Yang Berprofesi Untuk Mendidik Dan Mengajar Siswa.";
    }

    // Implementasi Tugas() dari interface Kerja
    public function Tugas() {
        return "Tugas Guru Adalah Menyampaikan Materi Pelajaran Kepada Siswa Dan Membimbing Mereka Dalam Proses Belajar.";
    }
}

// ======================= Bagian Objek dan Output =======================

// Membuat objek dokter dengan nama dan gaji
$dokter1 = new Dokter("dr. Andi", 15000000);

// Menampilkan informasi dokter menggunakan method dari kelas
echo "Nama Dokter Adalah " . $dokter1->getNama() . 
     " Dengan Gaji : " . $dokter1->getGaji() . "<br>" . 
     $dokter1->deskripsi() . "<br>" . 
     $dokter1->Tugas() . "<br>";

// Membuat objek guru dengan nama, gaji, dan jam kerja
$guru1 = new Guru("Budi", 8000000, 8);

// Menampilkan informasi guru menggunakan method dari kelas
echo "<br>Nama Guru Adalah " . $guru1->getNama() . 
     " Dengan Gaji : " . $guru1->getGaji() . 
     " Dan Jam Kerja : " . $guru1->getJamKerja() . "<br>" . 
     $guru1->deskripsi() . "<br>" . 
     $guru1->Tugas();
 