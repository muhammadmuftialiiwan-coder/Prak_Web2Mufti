<?php
require_once 'interface.php';
require_once 'abstract.php';
require_once 'tampilan.html';

class Makanan extends Toko implements Info, Utama {
    private $kodeunik;
    private $jenis_barang;

    public function __construct($nama_barang, $jumlah_stok, $harga, $nama_admin, $kodeunik, $jenis_barang) {
        parent::__construct($nama_barang, $jumlah_stok, $harga, $nama_admin);
        $this->kodeunik = $kodeunik;
        $this->jenis_barang = $jenis_barang;
    }

    public function kode_produk($kode) { 
        return $this->kodeunik = $kode; 
    }

    public function kategori($jenis_kategori) { 
        return $this->jenis_barang = $jenis_kategori; 
    }

    public function tampilkan_lokasi($lokasi) { 
        return $lokasi; 
    }

    public function tanggal_masuk($tanggal) { 
        return $tanggal; 
    }

    public function hitungtotal() { 
        return $this->harga * $this->jumlah_stok; 
    }

    public function infobarang($lokasi, $tanggal, $jenis_kategori) {
        $total = $this->hitungtotal();

        echo "<div class='card-besar'>";
        echo "
        <div class='card'>
            <table class='tabel'>
                <tr><td colspan='2' class='judul'>Data Barang <b>{$this->nama_barang}</b></td></tr>
                <tr><td>Nama Penerima</td><td>{$this->nama_admin}</td></tr>
                <tr><td>Nama Produk</td><td>{$this->nama_barang}</td></tr>
                <tr><td>Kategori</td><td>{$jenis_kategori}</td></tr>
                <tr><td>Kode Barang</td><td>{$this->kodeunik}</td></tr>
                <tr><td>Stok</td><td>{$this->jumlah_stok}</td></tr>
                <tr><td>Harga</td><td>Rp. " . number_format($this->harga,0,',','.') . "</td></tr>
                <tr><td>Total Harga</td><td>Rp. " . number_format($total,0,',','.') . "</td></tr>
                <tr><td>Lokasi penyimpanan</td><td>{$lokasi}</td></tr>
                <tr><td>Tanggal Masuk Gudang</td><td>{$tanggal}</td></tr>
            </table>
        </div>
        ";

        if ($this->jumlah_stok == 0) {
            echo "
            <div class='alert'>
                Stok habis! Menghentikan penjualan <b>{$this->nama_barang}</b> dari sistem.
            </div>
            ";
        }

        echo "</div>";
    }
}
?>