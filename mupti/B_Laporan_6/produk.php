<?php
require_once "interface.php";
require_once "abstract.php";

class Paket_promo extends Toko implements Info, Utama {
    private $kode_diskon;
    private $jenis_barang;
    private $kategori_val;
    private $lokasi_val;
    private $tanggal_val;

    public function __construct($nama_admin, $nama_barang, $jumlah_stok, $harga, $list_barang) {
        parent::__construct($nama_admin, $nama_barang, $jumlah_stok, $harga);
        $this->jenis_barang = $list_barang;
    }

    public function kode_produk($kode) { $this->kode_diskon = $kode; }
    public function kategori($jenis_kategori) { $this->kategori_val = $jenis_kategori; }
    public function Tampilkan_lokasi($lokasi) { $this->lokasi_val = $lokasi; }
    public function Tanggal_masuk($tanggal) { $this->tanggal_val = $tanggal; }

    protected function hitungtotal() {
        return $this->harga * $this->jumlah_stok;
    }

    public function infobarang($lokasi, $tanggal, $jenis_kategori) {
        $this->Tampilkan_lokasi($lokasi);
        $this->Tanggal_masuk($tanggal);
        $this->kategori($jenis_kategori);

        $total = number_format($this->hitungtotal(), 0, ',', '.');
        $harga = number_format($this->harga, 0, ',', '.');
        $list_items = implode(", ", $this->jenis_barang);

        echo "<div class='card-body'><table>";
        echo "<tr><td>Nama Admin</td><td>{$this->nama_admin}</td></tr>";
        echo "<tr><td>Paket Promo</td><td>{$this->nama_barang}</td></tr>";
        echo "<tr><td>Barang Diperoleh</td><td>{$list_items}</td></tr>";
        echo "<tr><td>Kategori</td><td>{$this->kategori_val}</td></tr>";
        echo "<tr><td>Kode Diskon</td><td>{$this->kode_diskon}</td></tr>";
        echo "<tr><td>Stok</td><td>{$this->jumlah_stok}</td></tr>";
        echo "<tr><td>Harga Promo</td><td>Rp {$harga}</td></tr>";
        echo "<tr><td>Total Harga</td><td>Rp {$total}</td></tr>";
        echo "<tr><td>Lokasi</td><td>{$this->lokasi_val}</td></tr>";
        echo "<tr><td>Tanggal Masuk</td><td>{$this->tanggal_val}</td></tr>";
        echo "</table></div>";
    }

    public function __destruct() {
        if ($this->jumlah_stok <= 0) {
            echo "<div class='alert'>Stok paket promo <b>{$this->nama_barang}</b> habis. Promo dihentikan.</div>";
        }
    }
}
?>
