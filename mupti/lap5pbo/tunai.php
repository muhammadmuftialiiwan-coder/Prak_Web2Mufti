<?php
require_once "abstract.php";

class Cash extends Pembayaran {
    private $jumlah_bayar;
    private $belanja;

    public function __construct($nama, $saldo, $nim, $belanja, $jumlah_bayar) {
        parent::__construct($nama, $saldo, $nim);
        $this->belanja = $belanja;
        $this->jumlah_bayar = $jumlah_bayar;
    }

    public function Jenis() {
        return "Pembayaran Tunai";
    }

    public function Biaya_Transaksi($biaya) {
        return 0; // tunai tidak ada biaya
    }

    public function Kembalian() {
        return $this->jumlah_bayar - $this->belanja;
    }

    public function nota() {
        $kembalian = $this->Kembalian();
        $output = "";

        if ($kembalian > 0) {
            $output .= "Kembalian Uang Rp : " . $this->formatUang($kembalian) . "\n";
            $output .= "Pembayar Berhasil, Cetak Struk!!!";
        } 
        else if ($kembalian == 0) {
            $output .= "Uang pas tidak ada kembalian\n";
            $output .= "Pembayar Berhasil, Cetak Struk!!!";
        } 
        else {
            $output .= "Uang anda kurang Rp " . $this->formatUang(abs($kembalian)) . "\n";
            $output .= "Pembayar Gagal!!!";
        }

        return $output;
    }

    public function Sisa_saldo() {
        if ($this->Kembalian() >= 0) {
            $this->saldo -= $this->belanja;
        }
        return $this->saldo;
    }

    public function getBelanja() { return $this->belanja; }
    public function getBayar() { return $this->jumlah_bayar; }
}
?>
