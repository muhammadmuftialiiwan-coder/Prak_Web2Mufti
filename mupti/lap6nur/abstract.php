<?php
abstract class Toko {

    protected $nama_barang;
    protected $jumlah_stok;
    protected $harga;
    protected $nama_admin;

    public function __construct($nama_barang, $jumlah_stok, $harga, $nama_admin)
    {
        $this->nama_barang = $nama_barang;
        $this->jumlah_stok = $jumlah_stok;
        $this->harga = $harga;
        $this->nama_admin = $nama_admin;
    }

    public function Header() {
        echo "<div class='card-header'>Data Barang <b>{$this->nama_barang}</b></div>";
    }

    public function hitungtotal() {
        return $this->harga * $this->jumlah_stok;
    }

    abstract public function infobarang($lokasi, $tanggal, $jenis_kategori);
}

?>