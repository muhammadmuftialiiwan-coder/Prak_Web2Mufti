<?php
interface Transaksi {
    public function total($jumlah);
    public function verifikasi($id, $keterangan);
}

interface Struk {
    public function nota();
}
?>
