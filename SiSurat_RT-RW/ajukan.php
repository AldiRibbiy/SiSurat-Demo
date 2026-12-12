<?php
require "config.php"; warga_saja();
$pesan="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $jenis=trim($_POST['jenis_surat']??''); $keperluan=trim($_POST['keperluan']??''); $fileName=null;
    if($jenis==='' || $keperluan===''){ $pesan="Jenis surat dan keperluan wajib diisi."; }
    else {
        if(isset($_FILES['persyaratan']) && $_FILES['persyaratan']['error']!==UPLOAD_ERR_NO_FILE){
            $f=$_FILES['persyaratan']; $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
            $allowed=['pdf','jpg','jpeg','png'];
            if($f['error']!==UPLOAD_ERR_OK || $f['size']>2*1024*1024 || !in_array($ext,$allowed,true)){
                $pesan="File harus PDF/JPG/PNG dan maksimal 2 MB.";
            } else {
                if(!is_dir("uploads")) mkdir("uploads",0755,true);
                $fileName=bin2hex(random_bytes(12)).".".$ext;
                if(!move_uploaded_file($f['tmp_name'],"uploads/".$fileName)) $pesan="Gagal mengunggah file.";
            }
        }
        if($pesan===""){
            $uid=(int)$_SESSION['user_id'];
            $stmt=$conn->prepare("INSERT INTO pengajuan(user_id,jenis_surat,keperluan,file_persyaratan) VALUES(?,?,?,?)");
            $stmt->bind_param("isss",$uid,$jenis,$keperluan,$fileName);
            if($stmt->execute()){ header("Location: riwayat.php?berhasil=1"); exit; } else $pesan="Pengajuan gagal disimpan.";
        }
    }
}
include "header.php";
?>
<div style="display:flex;align-items:center;gap:14px;">
  <h1>AJUKAN SURAT</h1>
  <span class="katakana-sfx" style="font-size:1.25rem;">バシッ!</span>
</div>
<p class="muted" style="font-weight:700;">Isi detail keperluan pengajuan surat pengantar RT/RW.</p>
<?php if($pesan): ?><div class="alert"><?=e($pesan)?></div><?php endif; ?>
<form class="manga-card form-grid" method="post" enctype="multipart/form-data">
  <label>Jenis Surat Pengantar
    <select name="jenis_surat" required>
      <option value="">-- Pilih jenis surat --</option>
      <option>Surat Pengantar</option>
      <option>Surat Keterangan Domisili</option>
      <option>Surat Keterangan Usaha</option>
      <option>Surat Keterangan Tidak Mampu</option>
    </select>
  </label>
  <label>Keperluan Pengajuan
    <textarea name="keperluan" rows="4" placeholder="Jelaskan tujuan pembuatan surat..." required></textarea>
  </label>
  <label>Upload Dokumen Persyaratan (PDF / JPG / PNG, Maks. 2 MB)
    <input type="file" name="persyaratan" accept=".pdf,.jpg,.jpeg,.png">
  </label>
  <div class="action-row">
    <button class="btn">Kirim Pengajuan</button>
    <a class="btn light" href="index.php">Batal</a>
  </div>
</form>
<?php include "footer.php"; ?>
