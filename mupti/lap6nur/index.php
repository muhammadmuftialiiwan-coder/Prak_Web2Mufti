<?php
require_once 'makanan.php';
require_once 'produk.php';

$m1 = new Makanan("Indomie", 20, 50000, "nur017", "maret-02", "Makanan Berat");
$m1->infobarang("Gudang C - Rak 19", "02 maret 2025", "Makanan Berat");

$m2 = new Makanan("Sarden Kaleng", 0, 39600, "nur017", "maret-02", "Kebutuhan Rumah Tangga");
$m2->infobarang("Gudang C - Rak 19", "02 maret 2025", "Kebutuhan Rumah Tangga");

$paket1 = new Paket_promo("Paket Individu", 0, 299900, "nur017", "maret-02", ["Baju", "Celana", "Sepatu"]);
$paket1->infobarang("Gudang C - Rak 19", "02 maret 2025", "Formal");

$paket2 = new Paket_promo("Paket Keluarga", 10, 349900, "nur017", "maret-02", ["Baju Ayah", "Baju Ibu", "Baju Anak (Laki-laki & Perempuan)"]);
$paket2->infobarang("Gudang C - Rak 19", "02 maret 2025", "Daily");
?>