<?php
require_once "abstract.php";

class Debit extends Pembayaran {
    private $bank;
    private $total_bayar;

    public function __construct($nama, $saldo, $nim, $bank) {
        parent::__construct($nama, $saldo, $nim);
        $this->bank = $bank;
    }

    public function Jenis() {
        return "Pembayaran Kartu Debit";
    }

    public function Biaya_Transaksi($biaya) {
        return $biaya * 0.02; // pajak 2%
    }

    public function hitungBayar($belanja) {
        $this->total_bayar = $this->total($belanja);
        return $this->total_bayar;
    }

    public function Sisa_saldo() {
        $this->saldo -= $this->total_bayar;
        return $this->saldo;
    }

    public function nota() {
        return "Pin Yang Dimasukkan Benar, Pembayar Sukses";
    }
}
?>
