<?php
require "config.php"; warga_saja();
$uid=(int)$_SESSION['user_id']; $pesan="";
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nama=trim($_POST['nama']??''); $alamat=trim($_POST['alamat']??''); $hp=trim($_POST['no_hp']??'');
 if($nama==='') $pesan="Nama tidak boleh kosong.";
 else { $st=$conn->prepare("UPDATE users SET nama=?,alamat=?,no_hp=? WHERE id=?"); $st->bind_param("sssi",$nama,$alamat,$hp,$uid); $st->execute(); $_SESSION['nama']=$nama; $pesan="Profil berhasil diperbarui."; }
}
$st=$conn->prepare("SELECT nama,email,alamat,no_hp FROM users WHERE id=?"); $st->bind_param("i",$uid); $st->execute(); $u=$st->get_result()->fetch_assoc();
include "header.php";
?>
<h1>PROFIL SAYA</h1>
<?php if($pesan): ?><div class="success"><?=e($pesan)?></div><?php endif; ?>
<form class="manga-card form-grid" method="post">
  <label>Nama Lengkap
    <input name="nama" value="<?=e($u['nama'])?>" required>
  </label>
  <label>Email Terdaftar
    <input value="<?=e($u['email'])?>" disabled>
  </label>
  <label>Alamat Domisili RT/RW
    <textarea name="alamat" rows="3"><?=e($u['alamat'])?></textarea>
  </label>
  <label>Nomor HP / WhatsApp
    <input name="no_hp" value="<?=e($u['no_hp'])?>">
  </label>
  <button class="btn">Simpan Profil</button>
</form>
<?php include "footer.php"; ?>
