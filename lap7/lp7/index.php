<?php
require_once 'komposisi.php';
require_once  'agregasi.php';
require_once  'komp2.php'; 



$dataFakultas = [
    ["Fakultas Syariah dan Hukum","nur_017","Perumahan Mega Resky Residence","0882-0229-58735"],
    ["Fakultas Ushuluddin dan Filsafat","mufti_162","Perumahan Somba Opu Blok C6","0853-4295-0425"],
    ["Fakultas Dakwah dan Komunikasi","Nurul Imi_036","Kost Putri Alfaiz","0813-5660-8943"],
    ["Fakultas Adab dan Humaniora","Farhan Umar_036","Perumahan Somba Opu Blok C1","0812-4180-9367"],
    ["Fakultas Tarbiyah dan Keguruan","Erwin Tridjaya Pamungkas_107","Depan Kantor Lurah Samata","0895-3294-39261"],
    ["Fakultas Sains dan Teknologi","Nanda_048","Jl. Kapasa Baru","0852-4009-0012"],
    ["Fakultas Kedokteran dan Ilmu Kesehatan","Akbar Faisal_132","Jl. Poros polbangtan gowa","0822-7110-3214"],
    ["Fakultas Ekonomi dan Bisnis Islam","Rina Apriana_157","Kost Asputri Nur Aisyah","0813-9347-2258"],
    ["Pascasarjana","Fauzaan Mujahid_165","Binasarana Residence2 Moncongloe Maros","0877-4553-6642"]
];

$gedungList = [];
foreach ($dataFakultas as $item) {
    $gedungList[] = new Gedung($item[0], $item[2], [$item[1]], $item[3]);
}




$jenisRuang = new JenisRuang();

$ruangSamples = [
    ["Maks 30", "6 Meja", "30 Kursi", "R.401", "45 Meter", "4"],
    ["Maks 35", "7 Meja", "35 Kursi", "R.402", "50 Meter", "4 "],
    ["Maks 40", "8 Meja", "40 Kursi", "R.403", "55 Meter", "4 "],
    ["Maks 25", "5 Meja", "25 Kursi", "R.404", "40 Meter", "4 "],
    ["Maks 20", "4 Meja", "20 Kursi", "R.405", "35 Meter", "4 "],
    ["Maks 25", "5 Meja", "25 Kursi", "R.406", "38 Meter", "4 "],
    ["Maks 60", "12 Meja", "60 Kursi", "R. Jurusan TI", "80 Meter", "4 "],
    ["Maks 55", "10 Meja", "55 Kursi", "R. Jurusan SI", "75 Meter", "4 "],
    ["Maks 150", "15 Meja", "100 Kursi", "R. Seminar", "120 Meter", "2 "],
    ["Maks 20", "3 Meja", "20 Kursi", "R. Arsip Skripsi", "30 Meter", "1 "],
    ["Maks 20", "5 Meja", "20 Kursi", "Perpustakaan", "30 Meter", "1 "]
];

foreach ($ruangSamples as $r) {
    [$kap, $jm, $jk, $luas, $nama, $lantai] = $r;
    $detail = new DetailRuang($kap, $jm, $jk, $luas, $nama, intval($lantai));
    $jenisRuang->tambahdetail($detail);
}




$data = [
    ['kapasitas'=>'Maks 30','jumlahmeja'=>'6 Meja','jumlahkursi'=>'30 Kursi','luasruangan'=>'45 Meter','namaruang'=>'R.401','nomorlantai'=>4],
    ['kapasitas'=>'Maks 35','jumlahmeja'=>'7 Meja','jumlahkursi'=>'35 Kursi','luasruangan'=>'50 Meter','namaruang'=>'R.402','nomorlantai'=>4],
    ['kapasitas'=>'Maks 40','jumlahmeja'=>'8 Meja','jumlahkursi'=>'40 Kursi','luasruangan'=>'55 Meter','namaruang'=>'R.403','nomorlantai'=>4],
    ['kapasitas'=>'Maks 25','jumlahmeja'=>'5 Meja','jumlahkursi'=>'25 Kursi','luasruangan'=>'40 Meter','namaruang'=>'R.404','nomorlantai'=>4],
    ['kapasitas'=>'Maks 20','jumlahmeja'=>'4 Meja','jumlahkursi'=>'20 Kursi','luasruangan'=>'35 Meter','namaruang'=>'R.405','nomorlantai'=>4],
    ['kapasitas'=>'Maks 25','jumlahmeja'=>'5 Meja','jumlahkursi'=>'25 Kursi','luasruangan'=>'38 Meter','namaruang'=>'R.406','nomorlantai'=>4],
    ['kapasitas'=>'Maks 60','jumlahmeja'=>'12 Meja','jumlahkursi'=>'60 Kursi','luasruangan'=>'80 Meter','namaruang'=>'R. Jurusan TI','nomorlantai'=>4],
    ['kapasitas'=>'Maks 55','jumlahmeja'=>'10 Meja','jumlahkursi'=>'55 Kursi','luasruangan'=>'75 Meter','namaruang'=>'R. Jurusan SI','nomorlantai'=>4],
    ['kapasitas'=>'Maks 150','jumlahmeja'=>'15 Meja','jumlahkursi'=>'100 Kursi','luasruangan'=>'120 Meter','namaruang'=>'R. Seminar','nomorlantai'=>2],
    ['kapasitas'=>'Maks 20','jumlahmeja'=>'3 Meja','jumlahkursi'=>'20 Kursi','luasruangan'=>'30 Meter','namaruang'=>'R. Arsip Skripsi','nomorlantai'=>1],
    ['kapasitas'=>'Maks 20','jumlahmeja'=>'5 Meja','jumlahkursi'=>'20 Kursi','luasruangan'=>'30 Meter','namaruang'=>'Perpustakaan','nomorlantai'=>1],
];

$jenis = new JenisRuang2($data);
$ruangan3 = $jenis->getRuangan();




function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>3 Tabel</title>

<style>
body { font-family: Trebuchet MS, Arial; background:#dde6ea; padding:20px; }

.wrapper { width:95%; margin:auto; background:#fff; padding:25px; border-radius:12px; }

h2 { text-align:center; margin-top:40px; }

table { width:100%; border-collapse:collapse; margin-top:15px; }
th, td { border:1px solid #bbb; padding:10px; text-align:center; }
th { background:#eee; }
</style>
</head>

<body>

<div class="wrapper">


<h2>TABEL 1 - KOMPOSISI</h2>
<table>
<tr>
    <th>No</th><th>Nama Gedung</th><th>Pengelola</th><th>Alamat</th><th>Nomor HP</th>
</tr>
<?php foreach($gedungList as $i => $g): ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= e($g->getNamaGedung()) ?></td>
    <td><?= e(implode(", ", $g->getNamaPengelola())) ?></td>
    <td><?= e($g->getAlamatPengelola()) ?></td>
    <td><?= e($g->getNomorHP()) ?></td>
</tr>
<?php endforeach; ?>
</table>



<h2>TABEL 2 - AGGREGASI</h2>
<table>
<tr>
    <th>No</th><th>Kapasitas</th><th>Meja</th><th>Kursi</th><th>Ruangan</th><th>Luas</th><th>Lantai</th>
</tr>
<?php $no=1; foreach($jenisRuang->getRuangan() as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= e($r->getKapasitas()) ?></td>
    <td><?= e($r->getJumlahMeja()) ?></td>
    <td><?= e($r->getJumlahKursi()) ?></td>
    <td><?= e($r->getNamaRuang()) ?></td>
    <td><?= e($r->getLuasRuangan()) ?></td>
    <td><?= e($r->getNomorLantai()) ?></td>
</tr>
<?php endforeach; ?>
</table>



<h2>TABEL 3 - KOMPOSISI </h2>
<table>
<tr>
    <th>No</th><th>Kapasitas</th><th>Meja</th><th>Kursi</th><th>Ruangan</th><th>Luas</th><th>Lantai</th>
</tr>
<?php $no=1; foreach($ruangan3 as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= e($r->getKapasitas()) ?></td>
    <td><?= e($r->getJumlahMeja()) ?></td>
    <td><?= e($r->getJumlahKursi()) ?></td>
    <td><?= e($r->getNamaRuang()) ?></td>
    <td><?= e($r->getLuasRuangan()) ?></td>
    <td><?= e($r->getNomorLantai()) ?></td>
</tr>
<?php endforeach; ?>
</table>

</div>
</body>
</html>
