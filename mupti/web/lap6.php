<?php
function rp($n){ return "Rp " . number_format($n,0,',','.'); }

$services = [
    ['Konsultan Bisnis & Manajemen','Strategi, SOP, branding, pelatihan.',8000000],
    ['Digital Marketing','Sosmed, iklan digital, SEO & website.',5000000],
    ['IT Solution','Aplikasi, sistem manajemen, cybersecurity.',10000000]
];

$qty = [0,0,0];
$client = $_POST["client"] ?? "";
$address = $_POST["address"] ?? "";

if ($_SERVER['REQUEST_METHOD']==='POST'){
    for($i=0;$i<3;$i++) $qty[$i] = max(0,(int)($_POST["qty$i"]??0));
}

$subtotal=0; $line=[]; $totalItems=0;
for($i=0;$i<3;$i++){
    $line[$i] = $services[$i][2] * $qty[$i];
    $subtotal += $line[$i];
    $totalItems += $qty[$i];
}

$dPercent = min(max(0,($totalItems-1)*5),30);
$dAmount = $subtotal * $dPercent/100;
$grand = $subtotal - $dAmount;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jasa Mufti</title>

<style>
body{
    font-family: 'Segoe UI', sans-serif;
    background:#fff8e1;
    padding:30px;
}
.sheet{
    width:800px;margin:auto;background:#fff;
    padding:25px;border-radius:12px;
    border:2px solid #e0b13c;
    box-shadow:0 0 15px rgba(224,177,60,0.4);
}
h1{
    color:#d4a017;text-align:center;margin-bottom:15px;
}
table{
    width:100%;border-collapse:collapse;margin-top:10px;
}
th,td{
    border:1px solid #d4a017;padding:10px;
}
th{
    background:#ffeb99;font-weight:bold;color:#7a5a00;
}
input,textarea{
    width:100%;padding:7px;margin-top:5px;
    border:1px solid #d4a017;border-radius:6px;
}
input[type=number]{width:70px;}
.right{text-align:right;}
.btn{
    padding:8px 14px;border:none;border-radius:6px;
    cursor:pointer;color:#fff;background:#d4a017;
}
</style>

</head>
<body>

<div class="sheet">
<h1>Invoice Jasa Design / IT Mufti</h1>

<form method="post">

<label>Nama Client:</label>
<input type="text" name="client" value="<?= htmlspecialchars($client) ?>">

<label>Alamat Client:</label>
<textarea name="address" rows="3"><?= htmlspecialchars($address) ?></textarea>

<table>
<thead>
<tr>
    <th>Jasa</th>
    <th>Deskripsi</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Total</th>
</tr>
</thead>
<tbody>
<?php for($i=0;$i<3;$i++): ?>
<tr>
    <td><?= $services[$i][0] ?></td>
    <td><?= $services[$i][1] ?></td>
    <td class="right"><input type="number" name="qty<?= $i ?>" value="<?= $qty[$i] ?>"></td>
    <td class="right"><?= rp($services[$i][2]) ?></td>
    <td class="right"><?= rp($line[$i]) ?></td>
</tr>
<?php endfor; ?>
</tbody>
</table>

<br>
<button class="btn" type="submit">Hitung</button>

</form>

<br>

<table>
<tr><td>Subtotal</td><td class="right"><?= rp($subtotal) ?></td></tr>
<tr><td>Diskon (<?= $dPercent ?>%)</td><td class="right">- <?= rp($dAmount) ?></td></tr>
<tr><th>Total Akhir</th><th class="right"><?= rp($grand) ?></th></tr>
</table>

</div>

</body>
</html>
