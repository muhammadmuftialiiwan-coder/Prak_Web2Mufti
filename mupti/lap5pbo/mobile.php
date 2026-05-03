<?php
require_once "abstract.php";

class Ewallet extends Pembayaran {
    private $total_bayar;
    private $biaya = 500;

    public function Jenis() {
        return "Pembayaran E-Wallet";
    }

    public function Biaya_Transaksi($biaya) {
        return 500; // biaya tetap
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
        return "Verifikasi Wajah Berhasil, Transaksi Sukses";
    }
}
?>
