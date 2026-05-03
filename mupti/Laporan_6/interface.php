<?php
interface Info {
    public function kode_produk($kode);
    public function kategori($jenis_kategori);
}

interface Utama {
    public function Tampilkan_lokasi($lokasi);
    public function Tanggal_masuk($tanggal);
 }
?>
