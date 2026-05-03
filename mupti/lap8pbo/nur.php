<?php

/* ============================================================
   BAGIAN 1 — CODE pertama (versi panjang tapi disingkat)
   ============================================================ */

class ValidasiError extends Exception {}

function prosesInput($d) {
    if (!is_numeric($d[0]) || $d[0] <= 0) throw new ValidasiError("Jumlah SKS harus berupa angka dan lebih dari 0!");
    if (!is_numeric($d[1])) throw new ValidasiError("Semester harus berupa angka!");
    if (trim($d[2]) == "") throw new ValidasiError("Nama Mata Kuliah tidak boleh kosong!");
    if (trim($d[3]) == "") throw new ValidasiError("Nama Dosen Pengampu tidak boleh kosong!");
    if ($d[4] === "" || $d[4] === "-") throw new ValidasiError("Nilai harus berupa angka!");
    if (!is_numeric($d[4])) throw new ValidasiError("Nilai harus berupa angka!");
    if ($d[4] < 0 || $d[4] > 100) throw new ValidasiError("Nilai berada di luar rentang 0-100!");
    return "OK";
}

$log1 = [];
$hasil1 = [];
$nilai_valid1 = [];

$data1 = [
    [3,3,"PBO","Kak Muyassar",90],
    ["",5,"Deep Learning","Bu Darma",90],
    [2,5,"WEB 1","Kak Hasrul",80],
    ["",2,"Elektronika","Pak Antamil",85],
    [3,"","Basis Data","Bu Uni","-"],
    [3,5,"Cloud Computing","Pak Afif",""],
    [3,4,"Text Mining","",98],
    ["",3,"","Bu Darma",78],
    [3,5,"Data Warehouse","Kak Hasrul",90],
    [3,4,"Jaringan Komputer","Pak Dayat",90],
];

foreach ($data1 as $d) {
    try {
        $status = prosesInput($d);
        $nilai_valid1[] = $d[4];
        $log1[] = "✔ Data berhasil ditambahkan ($d[2])";
    } catch (ValidasiError $e) {
        $status = $e->getMessage();
        $log1[] = "❌ Error ($d[2]): ".$status;
    }
    $hasil1[] = [$d[0],$d[1],$d[2],$d[4],$d[3],$status];
}

try {
    if (count($nilai_valid1) < 2) throw new Exception("Minimal 2 data nilai valid untuk menghitung rata-rata!");
    $rata1 = number_format(array_sum($nilai_valid1)/count($nilai_valid1), 2);
} catch (Exception $e) {
    $rata1 = "⚠ ".$e->getMessage();
}


/* ============================================================
   BAGIAN 2 — CODE KEDUA (versi objek Mhs)
   ============================================================ */

class Mhs {
    public $sks,$smt,$matkul,$nilai,$dosen,$status;
    public function __construct($sks,$smt,$matkul,$nilai,$dosen,&$log){

        if (!is_numeric($nilai)) {
            $this->status="Nilai harus berupa angka!";
            $log[]="❌ Error ($matkul): Nilai harus berupa angka!";
            $nilai="-";
        } elseif ($nilai < 0 || $nilai > 100) {
            $this->status="Nilai berada di luar rentang 0-100!";
            $log[]="❌ Error ($matkul): Nilai berada di luar rentang 0-100!";
            $nilai="-";
        } else {
            $this->status="OK";
            $log[]="✔ Data berhasil ditambahkan ($matkul)";
        }

        $this->sks=$sks; 
        $this->smt=$smt; 
        $this->matkul=$matkul; 
        $this->nilai=$nilai; 
        $this->dosen=$dosen;
    }
}

$log2=[];
$data2=[
    new Mhs(3,3,"PBO",90,"Kak Muyassar",$log2),
    new Mhs(3,3,"Basis Data",200,"Bu Uni",$log2),
    new Mhs(3,5,"Cloud Computing","aaa","Pak Afif",$log2),
];

$valid2 = array_filter(array_column($data2,"nilai"), "is_numeric");
$avgError2 = count($valid2) < 2 ? 
    "⚠ Kesalahan Perhitungan: Minimal 2 data nilai valid untuk menghitung rata-rata!" 
    : "";
$avg2 = $avgError2 ? "-" : number_format(array_sum($valid2)/count($valid2), 2);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Output Gabungan</title>

<style>
    body { font-family: Arial; }
    h2 { border-bottom:1px solid #bbb; padding-bottom:4px; margin-top:35px; }
    table { border-collapse:collapse; width:90%; margin-top:10px; }
    th { background:#dce6f9; padding:7px; border:1px solid #333; }
    td { padding:7px; border:1px solid #333; text-align:center; }
    .ok{color:green;font-weight:bold;}
    .err{color:red;font-weight:bold;}
</style>

</head>
<body>




<!-- ============================================================
     OUTPUT BAGIAN 1
============================================================ -->

<h2>📘 Proses Input Data Mahasiswa</h2>

<table>
<tr>
    <th>No</th><th>SKS</th><th>Semester</th><th>Matkul</th>
    <th>Nilai</th><th>Nama Dosen</th><th>Status</th>
</tr>

<?php $no=1; foreach($hasil1 as $h): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $h[0] ?></td>
    <td><?= $h[1] ?></td>
    <td><?= $h[2] ?></td>
    <td><?= $h[3] ?></td>
    <td><?= $h[4] ?></td>
    <td class="<?= $h[5]=='OK'?'ok':'err' ?>"><?= $h[5] ?></td>
</tr>
<?php endforeach; ?>
</table>

<h2>📙 Perhitungan Rata-rata Nilai</h2>
<p><b><?= $rata1 ?></b></p>

<h2>📝 Log Aktivitas</h2>
<ul>
<?php foreach($log1 as $l) echo "<li>$l</li>"; ?>
</ul>




<!-- ============================================================
     OUTPUT BAGIAN 2
============================================================ -->

<h2>📕 Data Mahasiswa</h2>

<table>
<tr>
    <th>No</th><th>SKS</th><th>Semester</th><th>Matkul</th>
    <th>Nilai</th><th>Dosen</th><th>Status</th>
</tr>

<?php $no=1; foreach($data2 as $d): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d->sks ?></td>
    <td><?= $d->smt ?></td>
    <td><?= $d->matkul ?></td>
    <td><?= $d->nilai ?></td>
    <td><?= $d->dosen ?></td>
    <td class="<?= $d->status=='OK'?'ok':'err' ?>"><?= $d->status ?></td>
</tr>
<?php endforeach; ?>
</table>

<h2>📗 Perhitungan Rata-rata Nilai</h2>

<?= $avgError2 ? 
    "<p class='err'><b>$avgError2</b></p>" :
    "<p class='ok'><b>Rata-rata Nilai: $avg2</b></p>";
?>

<h2>📘 Log Aktivitas</h2>
<ul>
<?php foreach($log2 as $l) echo "<li>$l</li>"; ?>
</ul>

<p><b>✔ Proses aplikasi selesai.</b></p>

</body>
</html>
