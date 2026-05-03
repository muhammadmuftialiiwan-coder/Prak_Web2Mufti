<?php
require 'komposisi.php';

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

$jenis = new JenisRuang($data);
$ruangan = $jenis->getRuangan();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Ruangan</title>
    <style>
        body { font-family: Arial; background: #f7f7e6; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #f1eecf; }
        .container { width: 95%; margin: auto; background: #faf7df; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2 style="text-align:center;">Data Ruangan</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kapasitas</th>
            <th>Jumlah Meja</th>
            <th>Jumlah Kursi</th>
            <th>Ruangan</th>
            <th>Luas Ruangan</th>
            <th>Lantai</th>
        </tr>

        <?php $no = 1; foreach($ruangan as $r): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $r->getKapasitas() ?></td>
            <td><?= $r->getJumlahMeja() ?></td>
            <td><?= $r->getJumlahKursi() ?></td>
            <td><?= $r->getLuasRuangan() ?></td>
            <td><?= $r->getNamaRuang() ?></td>
            <td><?= $r->getNomorLantai() ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
