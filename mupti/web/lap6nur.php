<?php
function rp($n){ return "Rp ".number_format($n,0,',','.'); }

$svc=[
 ["UI/UX Design","Pembuatan desain interface aplikasi & website yang modern.",3500000],
 ["Website Development","Pembuatan website company profile, toko online, dan sistem.",8500000],
 ["Maintenance & Support","Perawatan website/apps, update, dan perbaikan rutin.",2500000]
];

$qty=[0,0,0]; $client=""; $addr="";
if($_POST){
  $client=$_POST["client"]??""; 
  $addr=$_POST["address"]??"";
  for($i=0;$i<3;$i++) $qty[$i]=max(0,(int)($_POST["qty$i"]??0));
}

$sub=0; $totItem=0; $line=[];
for($i=0;$i<3;$i++){
  $line[$i]=$svc[$i][2]*$qty[$i];
  $sub+=$line[$i];
  $totItem+=$qty[$i];
}
$discP=min(max(0,($totItem-1)*5),30);
$disc=$sub*($discP/100);
$grand=$sub-$disc;
?>
<!DOCTYPE html><html><head><meta charset="UTF-8">
<title>Invoice Pink</title>
<style>
body{font-family:Arial;background:#ffd9ec;padding:20px}
.box{width:750px;margin:auto;background:#fff;padding:20px;border:3px solid #ff7cbc;border-radius:10px}
h2{text-align:center;color:#ff2d8f}
table{width:100%;border-collapse:collapse;margin-top:10px}
th,td{border:1px solid #ff7cbc;padding:8px}
th{background:#ffc5e3}
input,textarea{width:100%;padding:6px;border:2px solid #ff7cbc;border-radius:6px;background:#ffe6f3}
input[type=number]{width:70px}
.btn{padding:8px 12px;background:#ff2d8f;color:#fff;border:0;border-radius:6px;cursor:pointer;margin-top:10px}
.right{text-align:right}
</style></head>
<body>
<div class="box">

<h2>Invoice Jasa — Pink Edition</h2>

<form method="post">
  Nama Client:<input name="client" value="<?=htmlspecialchars($client)?>">
  <br><br>
  Alamat:<textarea name="address" rows="2"><?=htmlspecialchars($addr)?></textarea>

  <table>
    <tr><th>Jasa</th><th>Deskripsi</th><th>Qty</th><th>Harga</th><th>Total</th></tr>
    <?php for($i=0;$i<3;$i++): ?>
    <tr>
      <td><?=$svc[$i][0]?></td>
      <td><?=$svc[$i][1]?></td>
      <td class="right"><input type="number" name="qty<?=$i?>" min="0" value="<?=$qty[$i]?>"></td>
      <td class="right"><?=rp($svc[$i][2])?></td>
      <td class="right"><?=rp($line[$i])?></td>
    </tr>
    <?php endfor; ?>
  </table>

  <button class="btn">Hitung</button>
</form>

<br>

<table>
  <tr><td>Subtotal</td><td class="right"><?=rp($sub)?></td></tr>
  <tr><td>Diskon (<?=$discP?>%)</td><td class="right">- <?=rp($disc)?></td></tr>
  <tr><th>Total Akhir</th><th class="right"><?=rp($grand)?></th></tr>
</table>

</div>
</body></html>
