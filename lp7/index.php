<?php
// index.php
require_once __DIR__ . '/komposisi.php';
require_once __DIR__ . '/agregasi.php';
require_once __DIR__ . '/kompagre.php';
// Buat data Komposisi (9 baris: 8 fakultas + Pascasarjana)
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
    // $item[0] = nama fakultas
    // $item[1] = nama pengelola
    // $item[2] = alamat
    // $item[3] = nomor hp

    $gedungList[] = new Gedung(
        $item[0],   // nama gedung / fakultas
        $item[2],   // alamat
        [$item[1]], // pengelola dalam bentuk array
        $item[3]    // nomor HP
    );
}


// Buat data Aggregasi (11 baris)
$jenisRuang = new JenisRuang();

// Masukkan 11 contoh ruang (boleh disesuaikan)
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

// Fungsi bantu untuk escape
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Komposisi & Aggregasi - Praktikum</title>
<style>
    body {
        font-family: "Trebuchet MS", Arial, sans-serif;
        background:#cfe3ea;
        margin:30px;
    }
    .card-besar {
        width: 90%;
        margin: 20px auto;
        background: #f7f7f2;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    .judul {
        text-align: center;
        margin: -60px auto 20px;
    }
    .judul .box {
        display:inline-block;
        background:#fff8e0;
        padding:14px 30px;
        border-radius:8px;
        font-style:italic;
        font-weight:700;
        box-shadow: 0 4px 6px rgba(0,0,0,0.12);
    }

    table.tabel {
        width:100%;
        border-collapse: collapse;
        margin-top:20px;
    }
    table.tabel th, table.tabel td {
        border:2px solid #b5b5a8;
        padding:10px;
        text-align:left;
    }
    table.tabel th {
        background:#ddd;
        text-align:center;
        font-weight:700;
    }
    table.tabel td.center {
        text-align:center;
    }
    .inner {
        background:#fffce8;
        padding:14px;
        border-radius:8px;
        border:1px solid #d6d0b9;
    }
    .section {
        margin:40px auto;
        width:90%;
        padding:30px;
        background: #eef5f8;
        border-radius:12px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);
    }
</style>
</head>
<body>

<div class="card-besar">
    <div class="judul">
        <div class="box">Ini Adalah Komposisi</div>
    </div>

    <div class="inner">
        <table class="tabel">
            <thead>
                <tr>
                    <th style="width:4%;">No</th>
                    <th>Nama Gedung</th>
                    <th>Nama Pengelola</th>
                    <th>Alamat</th>
                    <th style="width:14%;">Nomor Terkait</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gedungList as $idx => $g): ?>
                    <tr>
                        <td class="center"><?php echo $idx+1; ?></td>
                        <td><?php echo e($g->getNamaGedung()); ?></td>
                        <td>
                            <?php
                                // gabungkan nama pengelola (array)
                                echo e(implode(", ", $g->getNamaPengelola()));
                            ?>
                        </td>
                        <td><?php echo e($g->getAlamatPengelola()); ?></td>
                        <td class="center"><?php echo e($g->getNomorHP()); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="section">
    <div class="judul">
        <div class="box">Ini Adalah Aggregasi</div>
    </div>

    <div class="inner">
        <table class="tabel">
            <thead>
                <tr>
                    <th style="width:4%;">No</th>
                    <th>Kapasitas</th>
                    <th>Jumlah Meja</th>
                    <th>Jumlah Kursi</th>
                    <th>Ruangan</th>
                    <th>Luas Ruangan</th>
                    <th>Lantai</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $ruangs = $jenisRuang->getRuangan();
                    foreach ($ruangs as $i => $r):
                ?>
                <tr>
                    <td class="center"><?php echo $i+1; ?></td>
                    <td><?php echo e($r->getKapasitas()); ?></td>
                    <td><?php echo e($r->getJumlahMeja()); ?></td>
                    <td><?php echo e($r->getJumlahKursi()); ?></td>
                    <td><?php echo e($r->getNamaRuang()); ?></td>
                    <td class="center"><?php echo e($r->getLuasRuangan()); ?></td>
                    <td class="center"><?php echo e($r->getNomorLantai()); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

<div class="section">
    <div class="judul">
        <div class="box">Perbandingan Komposisi & Aggregasi</div>
    </div>

    <div class="inner">
        <table class="tabel">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tipe Hubungan</th>
                    <th>Keterangan</th>
                    <th>Contoh di Praktikum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kompagre as $idx => $kp): ?>
                <tr>
                    <td class="center"><?php echo $idx+1; ?></td>
                    <td><?php echo e($kp[0]); ?></td>
                    <td><?php echo e($kp[1]); ?></td>
                    <td><?php echo e($kp[2]); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>