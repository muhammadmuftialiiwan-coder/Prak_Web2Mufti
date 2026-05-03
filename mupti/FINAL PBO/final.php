<?php
// membuat abstrak dan interface makanan online

interface AksiPengguna { // Mendefinisikan interface bernama AksiPengguna
    //method login tanpa parameter
    public function login(); // Deklarasi method login (harus diimplementasikan oleh class yang menggunakan interface ini)
    //pesan makanan dengan parameter menu, jumlah
    public function pesanMakanan($menu, $jumlah); // Deklarasi method pesanMakanan dengan parameter menu dan jumlah
}

//class abstrak bernama Apps dengan 2 properti protected namaUser dan nomorHp 
//harus memiliki sebuah method abstrak yang bernama cekRiwayatPesanan(tanggal, status)
abstract class Apps { //class abstrak
    protected $namaUser; //properti protected, hanya bisa diakses oleh class turunan
    protected $nomorHp; //properti protected

    abstract public function cekRiwayatPesanan($tanggal, $status); //method abstrak, wajib diimplementasikan oleh class turunan
}

//buat 2 subclass turunan class Apps: Pembeli dan Driver
//keduanya mengimplementasikan interface AksiPengguna dan override method abstrak dari Apps

class Pembeli extends Apps implements AksiPengguna { //class Pembeli turunan dari Apps dan implementasi interface AksiPengguna
    private $alamat; //properti khusus Pembeli

    public function __construct($namaUser, $nomorHp, $alamat) { //konstruktor dengan parameter
        $this->namaUser = $namaUser; //mengisi properti namaUser dari Apps
        $this->nomorHp = $nomorHp; //mengisi properti nomorHp dari Apps
        $this->alamat = $alamat; //mengisi properti alamat milik Pembeli
    }

    public function login() { //implementasi method login dari interface
        return "Pembeli " . $this->namaUser . " telah login."; //mengembalikan pesan login
    }

    public function pesanMakanan($menu, $jumlah) { //implementasi method pesanMakanan dari interface
        return "Pesanan: " . $jumlah . " x " . $menu . " untuk " . $this->namaUser . "."; //mengembalikan detail pesanan
    }

    public function cekRiwayatPesanan($tanggal, $status) { //override method abstrak dari Apps
        return "Riwayat pesanan untuk " . $this->namaUser . " pada tanggal " . $tanggal . " dengan status " . $status . "."; 
    }
}

//class Driver
class Driver extends Apps implements AksiPengguna { //class Driver turunan dari Apps dan implementasi interface AksiPengguna
    private $latMotor; //properti khusus Driver (lokasi motor)

    public function __construct($namaUser, $nomorHp, $latMotor) { //konstruktor dengan parameter
        $this->namaUser = $namaUser; //mengisi properti namaUser dari Apps
        $this->nomorHp = $nomorHp; //mengisi properti nomorHp dari Apps
        $this->latMotor = $latMotor; //mengisi properti latMotor milik Driver
    }

    public function login() { //implementasi method login dari interface
        return "Driver " . $this->namaUser . " telah login."; //mengembalikan pesan login
    }

    public function pesanMakanan($menu, $jumlah) { //implementasi method pesanMakanan dari interface
        return "Driver " . $this->namaUser . " siap mengantar " . $jumlah . " x " . $menu . "."; //mengembalikan detail pengantaran
    }

    public function cekRiwayatPesanan($tanggal, $status) { //override method abstrak dari Apps
        return "Riwayat pengantaran untuk " . $this->namaUser . " pada tanggal " . $tanggal . " dengan status " . $status . "."; 
    }
}

//pemanggilan objek dari dua subclass untuk menampilkan hasil semua method sebagai pembuktian penerapan abstraksi dan polimorfisme.      

$pembeli = new Pembeli("Andi", "08123456789", "Jl. Merdeka No.1"); //membuat objek Pembeli dengan data nama, nomor HP, dan alamat
echo $pembeli->login() . "<br>"; //memanggil method login milik Pembeli
echo $pembeli->pesanMakanan("Nasi Goreng", 2) . "<br>"; //memanggil method pesanMakanan milik Pembeli
echo $pembeli->cekRiwayatPesanan("2024-06-01", "Selesai") . "<br><br>"; //memanggil method cekRiwayatPesanan milik Pembeli

$driver = new Driver("Budi", "08987654321", "Lat: -6.200000, Long: 106.816666"); //membuat objek Driver dengan data nama, nomor HP, dan lokasi motor
echo $driver->login() . "<br>"; //memanggil method login milik Driver
echo $driver->pesanMakanan("Nasi Goreng", 2) . "<br>"; //memanggil method pesanMakanan milik Driver
echo $driver->cekRiwayatPesanan("2024-06-01", "Selesai") . "<br>"; //memanggil method cekRiwayatPesanan milik Driver