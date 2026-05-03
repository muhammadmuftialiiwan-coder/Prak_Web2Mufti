<?php
require_once 'interface.php';
require_once 'abstract.php';
require_once 'tampilan.html';

class Paket_promo extends Toko implements Info, Utama {

    private $kode_diskon;
    private $list_barang;  
    private $kategori_val;

    public function __construct($nama_barang, $jumlah_stok, $harga, $nama_admin, $kode_diskon, $list_barang) 
    {
        parent::__construct($nama_barang, $jumlah_stok, $harga, $nama_admin);

        $this->kode_diskon = $kode_diskon;
        $this->list_barang = is_array($list_barang) ? $list_barang : [$list_barang];
    }

    // interface Utama
    public function kode_produk($kode) { 
        return $this->kode_diskon = $kode; 
    }

    // interface Info
    public function kategori($jenis_kategori) { 
        return $this->kategori_val = $jenis_kategori; 
    }

    public function tampilkan_lokasi($lokasi) { return $lokasi; }
    public function tanggal_masuk($tanggal) { return $tanggal; }

    public function hitungtotal() {
        return $this->harga * $this->jumlah_stok;
    }

    public function infobarang($lokasi, $tanggal, $jenis_kategori) {

        $total = $this->hitungtotal();
        $list_items = implode(", ", $this->list_barang);

        echo "<div class='card-besar'>";

        echo "
        <div class='card'>
            <table class='tabel'>
                <tr><td colspan='2' class='judul'>Data Barang <b>{$this->nama_barang}.</b></td></tr>
                <tr><td>Nama Admin</td><td>{$this->nama_admin}</td></tr>
                <tr><td>Paket Promo</td><td>{$this->nama_barang}</td></tr>
                <tr><td>Barang yang Diperoleh</td><td>{$list_items}</td></tr>
                <tr><td>Kategori</td><td>{$jenis_kategori}</td></tr>
                <tr><td>Kode Promo</td><td>{$this->kode_diskon}</td></tr>
                <tr><td>Stok</td><td>{$this->jumlah_stok}</td></tr>
                <tr><td>Harga Promo</td><td>Rp. " . number_format($this->harga,0,',','.') . "</td></tr>
                <tr><td>Total Harga</td><td>Rp. " . number_format($total,0,',','.') . "</td></tr>
                <tr><td>Lokasi Penyimpanan</td><td>{$lokasi}</td></tr>
                <tr><td>Tanggal Masuk Gudang</td><td>{$tanggal}</td></tr>
            </table>
        </div>
        ";

        if ($this->jumlah_stok == 0) {
            echo "
            <div class='alert'>
                Stok habis! Menghentikan paket promo <b>{$this->nama_barang}</b> dari sistem.
            </div>
            ";
        }

        echo "</div>";
    }
}
?>