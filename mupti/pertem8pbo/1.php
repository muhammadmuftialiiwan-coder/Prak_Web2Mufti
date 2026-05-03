<?php

// ================= KOMPOSISI =================

// Deklarasi class Buku
class Buku {
    public $judul, $penerbit; // Properti publik: judul dan penerbit

    // Constructor untuk mengisi judul dan penerbit saat objek dibuat
    public function __construct($judul, $penerbit)
    {
        $this->judul = $judul;      // simpan judul ke properti
        $this->penerbit = $penerbit; // simpan penerbit ke properti
    }
}

// Deklarasi class Perpustakaan
class Perpustakaan {
    public $daftarbuku = []; // Array untuk menampung daftar buku

    // Method untuk menambahkan buku ke daftar
    public function tambahbuku(Buku $bukubaca){
        $this->daftarbuku[] = $bukubaca; // masukkan objek Buku ke array
    }
}

// Membuat objek Buku
$buku1 = new Buku("PBO", "Habib");   // Buku pertama
$buku2 = new Buku("Web 1", "Ririn"); // Buku kedua

// Membuat objek Perpustakaan
$perpustakaan = new Perpustakaan();

// Menambahkan buku ke perpustakaan
$perpustakaan->tambahbuku($buku1);
$perpustakaan->tambahbuku($buku2);

// Menampilkan data buku pertama secara manual
echo "Judul: ". $perpustakaan->daftarbuku[0]->judul .
     " | Penerbit: ". $perpustakaan->daftarbuku[0]->penerbit . "<br>";

// Menampilkan data buku kedua secara manual
echo "Judul: ". $perpustakaan->daftarbuku[1]->judul .
     " | Penerbit: ". $perpustakaan->daftarbuku[1]->penerbit . "<br><br>";

// Membuat tabel untuk menampilkan semua buku
$no=1; // nomor urut
echo "<table border='10'>
    <tr>
        <th>Nomor</th>
        <th>Judul</th>
        <th>Penerbit</th>
    </tr>";

// Looping semua buku di perpustakaan
foreach($perpustakaan->daftarbuku as $loop){
    echo "<tr>
        <td>$no</td>               // tampilkan nomor urut
        <td>$loop->judul</td>      // tampilkan judul buku
        <td>$loop->penerbit</td>   // tampilkan penerbit buku
    </tr>";
    $no++; // increment nomor
}
echo "</table>";


// ================= AGREGASI =================

// Deklarasi class Novel
class Novel {
    public $judul, $penerbit; // Properti publik

    // Constructor untuk mengisi judul dan penerbit
    public function __construct($judul, $penerbit){ 
        $this->judul=$judul;
        $this->penerbit=$penerbit;    
    }
}

// Deklarasi class Perpus (agregasi)
class Perpus {
    public $daftar = []; // Array untuk menampung novel

    // Method untuk menambahkan novel ke daftar
    public function addBuku(Novel $d){
        $this->daftar[] = $d; // masukkan objek Novel ke array
    }
}

// Membuat objek Novel
$b1 = new Novel("Laskar Pelangi", "Hajime"); // Novel pertama
$b2 = new Novel("Hujan", "Tere Liye");       // Novel kedua

// Membuat objek Perpus
$addbook = new Perpus();

// Menambahkan novel ke Perpus
$addbook->addBuku($b1);
$addbook->addBuku($b2);

// Menampilkan novel pertama
echo "Novel: ". $addbook->daftar[0]->judul .
     " | Penerbit: ". $addbook->daftar[0]->penerbit . "<br>";

// Menampilkan novel kedua
echo "Novel: ". $addbook->daftar[1]->judul .
     " | Penerbit: ". $addbook->daftar[1]->penerbit . "<br>";

?>