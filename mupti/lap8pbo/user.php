<?php

class Mhs {
    public $sks,$smt,$matkul,$nilai,$dosen,$status;
    public function __construct($sks,$smt,$matkul,$nilai,$dosen,&$log){

        if (!is_numeric($nilai)) {
            $this->status = "Nilai harus berupa angka!";
            $log[] = "❌ Error ($matkul): Nilai harus berupa angka!";
            $nilai = "-";
        } elseif ($nilai < 0 || $nilai > 100) {
            $this->status = "Nilai berada di luar rentang 0-100!";
            $log[] = "❌ Error ($matkul): Nilai berada di luar rentang 0-100!";
            $nilai = "-";
        } else {
            $this->status = "OK";
            $log[] = "✔ Data berhasil ditambahkan ($matkul)";
        }

        $this->sks=$sks; 
        $this->smt=$smt; 
        $this->matkul=$matkul; 
        $this->nilai=$nilai; 
        $this->dosen=$dosen;
    }
}

$log=[];
$data=[
    new Mhs(3,3,"PBO",90,"Kak Muyassar",$log),
    new Mhs(3,3,"Basis Data",200,"Bu Uni",$log),
    new Mhs(3,5,"Cloud Computing","aaa","Pak Afif",$log),
];

// Hitung rata-rata
$valid = array_filter(array_column($data,"nilai"), "is_numeric");
$avgError = count($valid) < 2 ? "⚠ Kesalahan Perhitungan: Minimal 2 data nilai valid untuk menghitung rata-rata!" : "";
$avg = $avgError ? 0 : array_sum($valid)/count($valid);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Output</title>

<style>
    body { font-family: Arial; }
    h2 { border-bottom:1px solid #bbb; padding-bottom:5px; }
    table { border-collapse:collapse; width:70%; }
    th { background:#dce6f9; padding:8px; border:1px solid #000; }
    td { padding:7px; border:1px solid #000; text-align:center; }
    .ok{color:green;font-weight:bold;}
    .err{color:red;font-weight:bold;}
</style>

</head>
<body>

<h2>📘 Proses Input Data Mahasiswa</h2>

<h2>📕 Data Mahasiswa</h2>
<table>
<tr>
    <th>No</th><th>SKS</th><th>Semester</th><th>Matkul</th>
    <th>Nilai</th><th>Nama Dosen</th><th>Status</th>
</tr>

<?php $no=1; foreach($data as $d): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d->sks ?></td>
    <td><?= $d->smt ?></td>
    <td><?= $d->matkul ?></td>
    <td><?= $d->nilai ?></td>
    <td><?= $d->dosen ?></td>
    <td>
        <?= $d->status=="OK" 
            ? "<span class='ok'>OK</span>" 
            : "<span class='err'>".$d->status."</span>" ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h2>📙 Perhitungan Rata-Rata Nilai</h2>

<?php if ($avgError): ?>
    <p style="color:#d00; font-weight:bold;"><?= $avgError ?></p>
<?php else: ?>
    <p style="color:green; font-weight:bold;">❤ Rata-rata Nilai : <?= number_format($avg,2) ?></p>
<?php endif; ?>

<h2>📘 Log Aktivitas</h2>
<ul>
<?php foreach($log as $l): ?>
    <li><?= $l ?></li>
<?php endforeach ?>
</ul>

<p style="color:#d00; font-weight:bold;">✔ Proses aplikasi selesai.</p>

</body>
</html>
