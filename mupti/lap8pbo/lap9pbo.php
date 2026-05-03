<?php

class SksException extends Exception {}
class SemesterException extends Exception {}
class MatkulException extends Exception {}
class DosenException extends Exception {}
class NilaiException extends Exception {}
class HitungException extends Exception {}

class DataMhs {

    private int|string $sks;
    private int|string $semester;
    private string $matkul;
    private int|string $nilai;
    private string $dosen;
    private string $status;

    public function __construct($sks,$semester,$matkul,$nilai,$dosen,$status){
        $this->sks      = $sks;
        $this->semester = $semester;
        $this->matkul   = $matkul;
        $this->nilai    = $nilai;
        $this->dosen    = $dosen;
        $this->status   = $status;
    }

    public function getAllData(){
        return [
            "sks"      => $this->sks,
            "semester" => $this->semester,
            "matkul"   => $this->matkul,
            "nilai"    => $this->nilai,
            "dosen"    => $this->dosen,
            "status"   => $this->status
        ];
    }

    public function getNilai(){
        return is_numeric($this->nilai) ? $this->nilai : null;
    }

    public function tampilkanDataTabel($no){
        $d=$this->getAllData();
        $color = $d["status"]=="OK" ? "green" : "red";
        echo "
        <tr>
            <td>$no</td>
            <td>{$d['sks']}</td>
            <td>{$d['semester']}</td>
            <td>{$d['matkul']}</td>
            <td>{$d['nilai']}</td>
            <td>{$d['dosen']}</td>
            <td style='color:$color;font-weight:bold'>{$d['status']}</td>
        </tr>";
    }
}


function tambahMhs($sks,$semester,$matkul,$nilai,$dosen,&$db,&$log){

    try {
        if (!is_numeric($sks) || $sks <= 0)
            throw new SksException("SKS harus berupa angka dan lebih dari 0");
        if (!is_numeric($semester) || $semester <= 0)
            throw new SemesterException("Semester harus berupa angka dan lebih dari 0");
        if (trim($matkul) == "")
            throw new MatkulException("Nama Mata Kuliah tidak boleh kosong");
        if (trim($dosen) == "")
            throw new DosenException("Nama Dosen Pengampu tidak boleh kosong");
        if ($nilai === "" || $nilai === "-")
            throw new NilaiException("Nilai harus berupa angka");
        if (!is_numeric($nilai))
            throw new NilaiException("Nilai harus berupa angka");
        if ($nilai < 0 || $nilai > 100)
            throw new NilaiException("Nilai berada di luar rentang 0–100");

        $status = "OK";
        $log[]  = "✔ Data berhasil ditambahkan ($matkul)";

    } catch (Exception $e) {
        $log[]  = "❌ Error ($matkul): ".$e->getMessage();
        $status = $e->getMessage();
        $nilai  = "-";
    }

    $db[] = new DataMhs($sks,$semester,$matkul,$nilai,$dosen,$status);
}


function hitungRataRataNilai($db){
    $nilaiValid = [];

    foreach($db as $d){
        $n = $d->getNilai();
        if ($n !== null) $nilaiValid[] = $n;
    }

    if (count($nilaiValid) < 2)
        throw new HitungException("Minimal 2 data nilai valid untuk menghitung rata-rata!");

    return number_format(array_sum($nilaiValid)/count($nilaiValid),2);
}


$dbMhs = [];
$logAktivitas = [];

$dataInput = [
    [3,3,"PBO",90,"Kak Muyassar"],
    ["",5,"Deep Learning",90,"Bu Darma"],
    [2,5,"Pemrograman Web",80,"Kak Hasrul"],
    ["",2,"Elektronika",85,"Pak Antamil"],
    [3,"","Basis Data","-","Bu Uni"],
    [3,5,"Cloud Computing","","Pak Afif"],
    [3,4,"Text Mining",98,""],
    ["",3,"","78","Bu Darma"],
    [3,5,"Data Warehouse",90,"Kak Hasrul"],
    [3,4,"Jaringan Komputer",90,"Pak Dayat"]
];

foreach($dataInput as $d){
    tambahMhs($d[0],$d[1],$d[2],$d[3],$d[4],$dbMhs,$logAktivitas);
}

try {
    $hasilRata = hitungRataRataNilai($dbMhs);
} catch (HitungException $e) {
    $hasilRata = "⚠ ".$e->getMessage();
}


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
<title>Output Final (Lengkap)</title>
<style>
    body{font-family:Arial}
    table{border-collapse:collapse;width:90%;margin-bottom:35px}
    th,td{border:1px solid #333;padding:7px;text-align:center}
    th{background:#e4edff}
    h2{margin-top:40px}
</style>
</head>

<body>


<h2>📘Data Mahasiswa</h2>

<table>
<tr>
    <th>No</th><th>SKS</th><th>Semester</th><th>Mata Kuliah</th>
    <th>Nilai</th><th>Dosen</th><th>Status</th>
</tr>

<?php
$no=1;
foreach($dbMhs as $d) $d->tampilkanDataTabel($no++);
?>
</table>

<h2>📙 Perhitungan Rata-rata Nilai</h2>
<p><b><?= $hasilRata ?></b></p>

<h2>📝 Log Aktivitas</h2>
<ul>
<?php foreach($logAktivitas as $l) echo "<li>$l</li>"; ?>
</ul>


<h2>📕Data Mahasiswa</h2>

<table>
<tr>
    <th>No</th><th>SKS</th><th>Semester</th><th>Matkul</th>
    <th>Nilai</th><th>Dosen</th><th>Status</th>
</tr>  <?php $no=1; foreach($data2 as $d): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d->sks ?></td>
    <td><?= $d->smt ?></td>    
    <td><?= $d->matkul ?></td>
    <td><?= $d->nilai ?></td>
    <td><?= $d->dosen ?></td>
    <td style="color:<?= $d->status=='OK'?'green':'red' ?>;font-weight:bold">
        <?= $d->status ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

<h2>📗 Perhitungan Rata-rata Nilai</h2>

<?= $avgError2 ? 
    "<p style='color:red'><b>$avgError2</b></p>" :
    "<p style='color:green'><b>Rata-rata Nilai: $avg2</b></p>";
?>

<h2>📘 Log Aktivitas</h2>
<ul>
<?php foreach($log2 as $l) echo "<li>$l</li>"; ?>
</ul>


<p><b>✔ Proses aplikasi selesai.</b></p>

</body>
</html>
