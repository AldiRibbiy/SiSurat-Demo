<?php
require "config.php"; admin_saja();
if(isset($_GET['hapus'])){
 $id=(int)$_GET['hapus'];
 if($id!==(int)$_SESSION['user_id']){ $st=$conn->prepare("DELETE FROM users WHERE id=? AND role='warga'"); $st->bind_param("i",$id); $st->execute(); }
 header("Location: warga.php"); exit;
}
$q=trim($_GET['q']??''); $like="%".$q."%";
$st=$conn->prepare("SELECT id,nama,email,alamat,no_hp,created_at FROM users WHERE role='warga' AND (nama LIKE ? OR email LIKE ?) ORDER BY nama");
$st->bind_param("ss",$like,$like); $st->execute(); $rows=$st->get_result();
include "header.php";
?>
<h1>MANAJEMEN DATA WARGA</h1>
<form class="filter" method="get">
  <input name="q" value="<?=e($q)?>" placeholder="Cari nama atau email warga...">
  <button class="btn">Cari</button>
  <?php if($q!==''): ?><a class="btn light" href="warga.php">Reset</a><?php endif; ?>
</form>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Alamat</th>
        <th>No. HP</th>
        <th>Tanggal Daftar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!$rows->num_rows): ?><tr><td colspan="6" class="center muted">Data warga tidak ditemukan.</td></tr><?php endif; ?>
      <?php while($u=$rows->fetch_assoc()): ?>
        <tr>
          <td><?=e($u['nama'])?></td>
          <td><?=e($u['email'])?></td>
          <td><?=e($u['alamat'] ?: '-')?></td>
          <td><?=e($u['no_hp'] ?: '-')?></td>
          <td><?=e(date('d-m-Y',strtotime($u['created_at'])))?></td>
          <td><a class="danger-link" onclick="return confirm('Hapus data warga ini? Semua pengajuan warga juga akan terhapus.')" href="warga.php?hapus=<?=$u['id']?>">Hapus</a></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include "footer.php"; ?>
