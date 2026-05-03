<?php
require_once "interface.php";

abstract class Pembayaran implements Transaksi, Struk {
    protected $nama_pemilik;
    protected $saldo;
    protected $nim;

    public function __construct($nama, $saldo, $nim) {
        $this->nama_pemilik = $nama;
        $this->saldo = $saldo;
        $this->nim = $nim;
    }

    abstract public function Jenis();
    abstract public function Biaya_Transaksi($biaya);

    public function total($jumlah) {
        return $jumlah + $this->Biaya_Transaksi($jumlah);
    }

    public function verifikasi($id, $keterangan) {
        return "Dengan kode nota : ID $id, $keterangan";
    }

    protected function formatUang($nilai) {
        return number_format($nilai, 2, ',', '.');
    }
}
?>
