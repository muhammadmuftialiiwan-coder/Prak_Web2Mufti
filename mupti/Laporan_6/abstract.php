<?php
abstract class Toko {
    protected $nama_barang;
    protected $jumlah_stok;
    protected $harga;
    protected $nama_admin;

    public function __construct($nama_admin, $nama_barang, $jumlah_stok, $harga) {
        $this->nama_admin = $nama_admin;
        $this->nama_barang = $nama_barang;
        $this->jumlah_stok = $jumlah_stok;
        $this->harga = $harga;
    }

    public function Header() {
        echo "<div class='card-header'> Data Barang <b>{$this->nama_barang}</b></div>";
    }

    abstract protected function hitungtotal();
    abstract public function infobarang($lokasi, $tanggal, $jenis_kategori);
}
?>
