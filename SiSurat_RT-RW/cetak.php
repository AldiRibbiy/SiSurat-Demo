<?php
require "config.php"; wajib_login();
$id=(int)($_GET['id']??0);
if($_SESSION['role']==='admin'){
 $stmt=$conn->prepare("SELECT p.*,u.nama,u.alamat FROM pengajuan p JOIN users u ON p.user_id=u.id WHERE p.id=? AND p.status='Disetujui'"); $stmt->bind_param("i",$id);
}else{
 $uid=(int)$_SESSION['user_id']; $stmt=$conn->prepare("SELECT p.*,u.nama,u.alamat FROM pengajuan p JOIN users u ON p.user_id=u.id WHERE p.id=? AND p.user_id=? AND p.status='Disetujui'"); $stmt->bind_param("ii",$id,$uid);
}
$stmt->execute(); $r=$stmt->get_result()->fetch_assoc(); if(!$r) die("Surat belum disetujui atau tidak ditemukan.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Surat #<?=str_pad((string)$r['id'], 4, '0', STR_PAD_LEFT)?></title>
  <style>
    body{font-family:"Times New Roman",serif;color:#111;margin:40px auto;max-width:800px;line-height:1.6}
    .surat{text-align:center}.garis{border-bottom:3px double #111;margin:15px 0 30px}.isi{margin:35px 15px}.ttd{text-align:right;margin-top:70px}
    .print{text-align:center;margin:20px 0}
    .btn-print{font-weight:800;padding:10px 20px;background:#EF4444;color:#fff;border:2.5px solid #111;box-shadow:3px 3px 0 #111;cursor:pointer}
    @media print{.print{display:none}body{margin:15mm auto}}
  </style>
</head>
<body>
  <div class="print"><button class="btn-print" onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>
  <div class="surat">
    <b>PEMERINTAH KOTA ................................</b><br>
    <b>RT / RW ................................</b><br>
    Alamat: ........................................................
    <div class="garis"></div>
    <h3>SURAT KETERANGAN</h3>
    <p>Nomor: <?=str_pad((string)$r['id'], 3, '0', STR_PAD_LEFT)?>/RT-RW/<?=date('m')?>/<?=date('Y')?></p>
  </div>
  <div class="isi">
    <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
    <table>
      <tr><td width="150">Nama</td><td>: <?=e($r['nama'])?></td></tr>
      <tr><td>Alamat</td><td>: <?=e($r['alamat'] ?: '................................')?></td></tr>
    </table>
    <p>Telah mengajukan <b><?=e($r['jenis_surat'])?></b> dengan keperluan:</p>
    <p><?=nl2br(e($r['keperluan']))?></p>
    <p>Surat ini merupakan contoh format keluaran aplikasi dan perlu disesuaikan serta disahkan oleh pengurus RT/RW setempat.</p>
  </div>
  <div class="ttd">
    <p>........................, <?=date('d-m-Y')?></p>
    <p>Ketua RT/RW</p><br><br>
    <b>(................................)</b>
  </div>
</body>
</html>
