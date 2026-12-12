<?php
require "config.php"; wajib_login();
function status_badge($st) {
    $cls = 'status-' . strtolower(preg_replace('/[^a-zA-Z]/', '', $st));
    return '<span class="status ' . e($cls) . '">' . e($st) . '</span>';
}
$id=(int)($_GET['id']??0);
if($_SESSION['role']==='admin'){
 $stmt=$conn->prepare("SELECT p.*,u.nama,u.email,u.alamat,u.no_hp FROM pengajuan p JOIN users u ON p.user_id=u.id WHERE p.id=?");
 $stmt->bind_param("i",$id);
}else{
 $stmt=$conn->prepare("SELECT p.*,u.nama,u.email,u.alamat,u.no_hp FROM pengajuan p JOIN users u ON p.user_id=u.id WHERE p.id=? AND p.user_id=?");
 $uid=(int)$_SESSION['user_id']; $stmt->bind_param("ii",$id,$uid);
}
$stmt->execute(); $r=$stmt->get_result()->fetch_assoc();
if(!$r){ http_response_code(404); die("Pengajuan tidak ditemukan."); }
$pesan="";
if($_SESSION['role']==='admin' && $_SERVER['REQUEST_METHOD']==='POST'){
 $status=$_POST['status']??'Menunggu'; $catatan=trim($_POST['catatan_admin']??'');
 if(!in_array($status,['Menunggu','Diproses','Disetujui','Ditolak'],true)) $pesan="Status tidak valid.";
 elseif($status==='Ditolak' && $catatan==='') $pesan="Catatan wajib diisi jika pengajuan ditolak.";
 else {
  $up=$conn->prepare("UPDATE pengajuan SET status=?,catatan_admin=? WHERE id=?"); $up->bind_param("ssi",$status,$catatan,$id); $up->execute();
  header("Location: detail.php?id=".$id."&updated=1"); exit;
 }
}
include "header.php";
?>
<h1>TRACKING #<?=str_pad((string)$r['id'], 4, '0', STR_PAD_LEFT)?></h1>
<?php if(isset($_GET['updated'])): ?><div class="success">Status pengajuan berhasil diperbarui.</div><?php endif; ?>
<?php if($pesan): ?><div class="alert"><?=e($pesan)?></div><?php endif; ?>

<div class="manga-card">
  <div class="detail-grid">
    <div><span class="muted">Nama Warga</span><b><?=e($r['nama'])?></b></div>
    <div><span class="muted">Jenis Surat</span><b><?=e($r['jenis_surat'])?></b></div>
    <div><span class="muted">Tanggal Pengajuan</span><b><?=e(rupiah_tanggal($r['created_at']))?></b></div>
    <div><span class="muted">Status Saat Ini</span><?=status_badge($r['status'])?></div>
  </div>
  <h3>KEPERLUAN</h3>
  <p style="font-weight:600;"><?=nl2br(e($r['keperluan']))?></p>

  <?php if($r['file_persyaratan']): ?>
    <div class="action-row">
      <a class="btn light" target="_blank" href="uploads/<?=e(rawurlencode($r['file_persyaratan']))?>">Lihat Dokumen Persyaratan</a>
    </div>
  <?php endif; ?>

  <?php if($r['catatan_admin']): ?>
    <div class="notice"><b>Catatan Pengurus RT/RW:</b><br><?=nl2br(e($r['catatan_admin']))?></div>
  <?php endif; ?>

  <div class="action-row">
    <?php if($r['status']==='Disetujui'): ?>
      <a class="btn" target="_blank" href="cetak.php?id=<?=$r['id']?>">Cetak Surat / Simpan PDF</a>
    <?php endif; ?>
    <a class="btn light" href="index.php">Kembali</a>
  </div>
</div>

<?php if($_SESSION['role']==='admin'): ?>
<h2>VERIFIKASI & PERBARUI STATUS</h2>
<form class="manga-card form-grid" method="post">
  <label>Status Pengajuan
    <select name="status">
      <?php foreach(['Menunggu','Diproses','Disetujui','Ditolak'] as $s): ?>
        <option <?=$r['status']===$s?'selected':''?>><?=$s?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Catatan Admin (Wajib diisi jika ditolak)
    <textarea name="catatan_admin" rows="3"><?=e($r['catatan_admin']??'')?></textarea>
  </label>
  <button class="btn">Simpan Status</button>
</form>
<?php endif; ?>
<?php include "footer.php"; ?>
