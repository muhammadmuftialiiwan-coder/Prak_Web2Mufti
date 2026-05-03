<?php
require_once "komposisi.php";
require_once "agregasi.php";

// ===========================
// DATA PENGELOLA (Komposisi)
// ===========================
$pengelola = [
    ["Affan_047", "jln. Ahmad Razak", "0857-5123-7431"],
    ["M.Taufik.wh_049", "Perumahan Somba Opu Blok C6", "0821-5154-0937"],
    ["Nurul Ilmi_036", "Jl. Sultan Alauddin", "0813-5660-8943"],
    ["Farhan Umar_036", "Perumahan Somba Opu Blok C1 ", "0812-4180-9367"],
    ["Erwin Tridjaya Pamungkas_107", "Depan Kantor Lurah Samata", "0895-3294-39261"],
    ["Nur Rahma Karyadi_017", "Perumahan MegaRezky Residence", "0882-0229-58735"],
    ["Muhammad Akbar Faisal_132", "Jl. Poros", "0822-7110-2314"],
    ["Rina Apriana_157", "Kost Aspuri Nur Aisyah", "0813-9347-2258"],
    ["Fauzaan Mujahid_165", "Binasarana Residence2 Mncongloe Maros", "0877-4553-6642"]
];

$fakultas = [
    "Fakultas Syariah dan Hukum",
    "Fakultas Ushuluddin dan Filsafat",
    "Fakultas Dakwah dan Komunikasi",
    "Fakultas Adab dan Humaniora",
    "Fakultas Tarbiyah dan Keguruan",
    "Fakultas Sains dan Teknologi",
    "Fakultas Kedokteran dan Ilmu Kesehatan",
    "Fakultas Ekonomi dan Bisnis Islam",
    "Pascasarjana"
];

// KOMPOSISI (Gedung)
$komposisi = [];
$no = 1;
foreach ($fakultas as $f) {
    $komposisi[] = new Gedung(
        $f,
        $pengelola[$no-1][1],
        $pengelola[$no-1][0],
        $pengelola[$no-1][2]
    );
    $no++;
}

// ===========================
// DATA AGREGASI
// ===========================
$agregasi = new JenisRuang();

$agregasi->tambahdetail(new DetailRuang("Maks 30", "6 Meja", "30 Kursi", "R.401", "45 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 35", "7 Meja", "35 Kursi", "R.402", "50 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 40", "8 Meja", "40 Kursi", "R.403", "55 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 25", "5 Meja", "25 Kursi", "R.404", "40 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 20", "4 Meja", "20 Kursi", "R.405", "35 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 25", "5 Meja", "25 Kursi", "R.406", "38 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 50", "9 Meja", "50 Kursi", "R.407", "65 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 60", "12 Meja", "60 Kursi", "R. Jurusan TI", "80 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 55", "10 Meja", "55 Kursi", "R. Jurusan SI", "75 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 100", "15 Meja", "100 Kursi", "R. Seminar", "120 Meter", 4));
$agregasi->tambahdetail(new DetailRuang("Maks 20", "3 Meja", "20 Kursi", "R. Arsip Skripsi", "30 Meter", 4));
?>

<!DOCTYPE html>
<html>
<head>
<style>
body { background:#edf4ff; font-family:Arial; }
.table {
    width:85%; margin:auto; background:white;
    border-collapse:collapse;
}
.table th, .table td {
    border:1px solid #777; padding:10px; text-align:center;
}
.titlebox { text-align:center; margin:30px; }
.header {
    background:#fff3b0; padding:12px 25px;
    font-size:20px; font-weight:bold;
    border-radius:8px; display:inline-block;
}
</style>
</head>

<body>

<!-- ======================= -->
<!-- TABEL 1: Komposisi -->
<!-- ======================= -->
<div class="titlebox"><span class="header">Ini Adalah Komposisi</span></div>

<table class="table">
<tr>
    <th>No</th><th>Nama Gedung</th><th>Nama Pengelola</th>
    <th>Alamat</th><th>Nomor HP</th>
</tr>

<?php
$no = 1;
foreach ($komposisi as $k) {
    echo "
    <tr>
        <td>$no</td>
        <td>".$k->getNama()."</td>
        <td>".$k->getPengelola()."</td>
        <td>".$k->getAlamat()."</td>
        <td>".$k->getHp()."</td>
    </tr>";
    $no++;
}
?>
</table>

<br><br>

<!-- ======================= -->
<!-- TABEL 2: Agregasi -->
<!-- ======================= -->
<div class="titlebox"><span class="header">Ini Adalah Agregasi</span></div>

<table class="table">
<tr>
    <th>No</th><th>Kapasitas</th><th>Jumlah Meja</th>
    <th>Jumlah Kursi</th><th>Ruangan</th><th>Luas</th><th>Lantai</th>
</tr>

<?php
$no2 = 1;
foreach ($agregasi->getRuangan() as $r) {
    $d = $r->getData();
    echo "
    <tr>
        <td>$no2</td>
        <td>$d[0]</td>
        <td>$d[1]</td>
        <td>$d[2]</td>
        <td>$d[3]</td>
        <td>$d[4]</td>
        <td>$d[5]</td>
    </tr>";
    $no2++;
}
?>
</table>

<br><br>

<!-- ======================= -->
<!-- TABEL 3: Komposisi2 (Dari Agregasi) -->
<!-- ======================= -->
<div class="titlebox"><span class="header">Ini Adalah Komposisi 2 (Data Dari Agregasi)</span></div>

<table class="table">
<tr>
    <th>No</th><th>Kapasitas</th><th>Jumlah Meja</th>
    <th>Jumlah Kursi</th><th>Ruangan</th><th>Luas</th><th>Lantai</th>
</tr>

<?php
$no3 = 1;
foreach ($agregasi->getRuangan() as $r) {
    $d = $r->getData();
    echo "
    <tr>
        <td>$no3</td>
        <td>$d[0]</td>
        <td>$d[1]</td>
        <td>$d[2]</td>
        <td>$d[3]</td>
        <td>$d[4]</td>
        <td>$d[5]</td>
    </tr>";
    $no3++;
}
?>
</table>

</body>
</html>
