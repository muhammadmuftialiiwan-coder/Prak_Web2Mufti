<?php

// =======================================================
// BAGIAN 1: INTERFACE
// =======================================================

interface Interface_Transaksi {
    public function total(float $jumlah): float;
    public function verifikasi(string $id, string $keterangan): string;
}

interface Interface_Struk {
    public function nota(): string;
}

// =======================================================
// BAGIAN 2: ABSTRACT CLASS
// =======================================================

abstract class Pembayaran implements Interface_Transaksi, Interface_Struk {
    protected string $nama_pemilik;
    protected float $saldo;
    protected string $nim;

    public function __construct(string $nama, float $saldo_awal, string $nim_akhir) {
        $this->nim = $nim_akhir;
        $this->nama_pemilik = $nama;
        $this->saldo = $saldo_awal;
    }

    public function Jenis(): string {
        return "Transaksi Pembayaran";
    }

    abstract public function Biaya_Transaksi(float $biaya): float;
    abstract public function nota(): string;
    abstract public function Sisa_saldo(): float;

    public function total(float $jumlah): float {
        $biaya = $this->Biaya_Transaksi($jumlah);
        return $jumlah + $biaya;
    }

    public function verifikasi(string $id, string $keterangan): string {
        return "Dengan kode transaksi : $id, $keterangan";
    }

    // Getter untuk property
    public function getSaldo(): float {
        return $this->saldo;
    }

    public function getSaldoFormatted(): string {
        return number_format($this->saldo, 2, ',', '.');
    }

    public function getNama(): string {
        return $this->nama_pemilik;
    }

    public function getNamaNim(): string {
        return $this->nama_pemilik . "(" . $this->nim . ")";
    }
}

// =======================================================
// BAGIAN 3: CASH
// =======================================================

class Cash extends Pembayaran {
    private float $jumlah_bayar;
    private float $belanja;
    private float $kembalian = 0;

    public function __construct(string $nama, float $saldo_awal, string $nim_akhir, float $belanja, float $jumlah_bayar) {
        parent::__construct($nama, $saldo_awal, $nim_akhir);
        $this->belanja = $belanja;
        $this->jumlah_bayar = $jumlah_bayar;
    }

    public function Biaya_Transaksi(float $biaya): float {
        return 0;
    }

    public function Kembalian(): float {
        return $this->jumlah_bayar - $this->belanja;
    }

    public function total(float $jumlah_belanja): float {
        return $jumlah_belanja;
    }

    public function Sisa_saldo(): float {
        $this->saldo -= $this->belanja;
        return $this->saldo;
    }

    public function nota(): string {
        $kembalian = $this->Kembalian();
        $output = "Pembayar Berhasil, Cetak Struk!!!";

        if ($kembalian > 0) {
            $status = "Kembalian Uang Rp : " . number_format($kembalian, 2, ',', '.');
        } elseif ($kembalian == 0) {
            $status = "Uang pas tidak ada kembalian";
        } else {
            $kurang = abs($kembalian);
            $status = "Uang anda kurang Rp " . number_format($kurang, 2, ',', '.');
            $output = "Pembayaran Gagal, Uang Kurang!";
        }

        return $status . "\n" . $output;
    }

    public function getBelanja(): float {
        return $this->belanja;
    }

    public function getBelanjaFormatted(): string {
        return number_format($this->belanja, 2, ',', '.');
    }

    public function getBayarFormatted(): string {
        return number_format($this->jumlah_bayar, 2, ',', '.');
    }
}

// =======================================================
// BAGIAN 4: KARTU DEBIT
// =======================================================

class KartuDebit extends Pembayaran {
    private string $bank;
    private float $total_bayar;
    private float $biaya_pajak = 0;

    public function __construct(string $nama, float $saldo_awal, string $nim_akhir, string $bank_name) {
        parent::__construct($nama, $saldo_awal, $nim_akhir);
        $this->bank = $bank_name;
    }

    public function Biaya_Transaksi(float $biaya): float {
        $this->biaya_pajak = $biaya * 0.02;
        return $this->biaya_pajak;
    }

    public function Sisa_saldo(): float {
        $biaya_awal = $this->total_bayar / 1.02;
        $total_final = $biaya_awal + $this->Biaya_Transaksi($biaya_awal);
        $this->saldo -= $total_final;
        return $this->saldo;
    }

    public function hitungBayar(float $belanja): float {
        $this->total_bayar = $this->total($belanja);
        return $this->total_bayar;
    }

    public function nota(): string {
        return "Pin Yang Dimasukkan Benar, Pembayar Sukses";
    }

    public function getTotalBayarFormatted(): string {
        return number_format($this->total_bayar, 2, ',', '.');
    }
}

// =======================================================
// BAGIAN 5: EWALLET
// =======================================================

class Ewallet extends Pembayaran {
    private float $total_bayar;
    private const BIAYA_FLAT = 500;

    public function Biaya_Transaksi(float $biaya): float {
        return self::BIAYA_FLAT;
    }

    public function Sisa_saldo(): float {
        $this->saldo -= $this->total_bayar;
        return $this->saldo;
    }

    public function hitungBayar(float $belanja): float {
        $this->total_bayar = $this->total($belanja);
        return $this->total_bayar;
    }

    public function nota(): string {
        return "Verifikasi Wajah Berhasil, Transaksi Sukses";
    }

    public function getBelanjaFormatted(): string {
        return number_format($this->total_bayar - self::BIAYA_FLAT, 2, ',', '.');
    }

    public function getTotalBayarFormatted(): string {
        return number_format($this->total_bayar, 2, ',', '.');
    }
}

// =======================================================
// BAGIAN 6: EKSEKUSI
// =======================================================

echo "<pre>";

$NAMA = "MuhammadMuftiAliIwan";
$NIM_AKHIR = "027";
$SALDO_AWAL = 500000.00;

// ---------------- CASH 1
$p1 = new Cash($NAMA, $SALDO_AWAL, $NIM_AKHIR, 50000, 100000);

echo "<u><b><i>$NAMA Melakukan Pembayaran Cash</i></b></u>\n\n";

echo $p1->getNamaNim() . " Membawa uang Rp " . number_format($SALDO_AWAL, 2, ',', '.') . "\n";
echo "Belanja : Rp " . $p1->getBelanjaFormatted() . "\n";
echo "Bayar   : Rp " . $p1->getBayarFormatted() . "\n";
echo $p1->verifikasi("ID12345", "lunas") . "\n";
echo $p1->nota() . "\n";
$p1->Sisa_saldo();
echo "Sisa saldo: Rp " . $p1->getSaldoFormatted() . "\n\n";

// ---------------- CASH 2
$p2 = new Cash($NAMA, $p1->getSaldo(), $NIM_AKHIR, 100000, 100000);

echo "<u><b><i>$NAMA Melakukan Pembayaran Cash</i></b></u>\n\n";

echo "Saldo awal: Rp " . number_format($p1->getSaldo(), 2, ',', '.') . "\n";
echo "Belanja : Rp " . $p2->getBelanjaFormatted() . "\n";
echo "Bayar   : Rp " . $p2->getBayarFormatted() . "\n";
echo $p2->nota() . "\n";
$p2->Sisa_saldo();
echo "Sisa saldo: Rp " . $p2->getSaldoFormatted() . "\n\n";

// ---------------- CASH 3
$p3 = new Cash($NAMA, 500000, $NIM_AKHIR, 150000, 100000);

echo "<u><b><i>$NAMA Melakukan Pembayaran Cash</i></b></u>\n\n";

echo "Saldo awal: Rp " . number_format(500000, 2, ',', '.') . "\n";
echo "Belanja : Rp " . $p3->getBelanjaFormatted() . "\n";
echo "Bayar   : Rp " . $p3->getBayarFormatted() . "\n";
echo $p3->nota() . "\n";
echo "Saldo tetap: Rp " . number_format(500000, 2, ',', '.') . "\n\n";

// ---------------- DEBIT
$debit = new KartuDebit($NAMA, 200000, $NIM_AKHIR, "BNI");
$debit->hitungBayar(51000);
$sisa = $debit->Sisa_saldo();

echo "<u><b><i>$NAMA Melakukan Pembayaran Kartu Debit BNI</i></b></u>\n\n";

echo "Belanja: 51000\n";
echo "Total Bayar: Rp " . $debit->getTotalBayarFormatted() . "\n";
echo $debit->nota() . "\n";
echo "Sisa saldo: Rp " . number_format($sisa, 2, ',', '.') . "\n\n";

// ---------------- EWALLET
$ewa = new Ewallet($NAMA, 200000, $NIM_AKHIR);
$ewa->hitungBayar(50500);
$sisa2 = $ewa->Sisa_saldo();

echo "<u><b><i>$NAMA Melakukan Pembayaran E-Wallet</i></b></u>\n\n";

echo "Belanja: Rp " . $ewa->getBelanjaFormatted() . "\n";
echo "Total Bayar: Rp " . $ewa->getTotalBayarFormatted() . "\n";
echo $ewa->nota() . "\n";
echo "Sisa saldo: Rp " . number_format($sisa2, 2, ',', '.') . "\n";

echo "</pre>";
