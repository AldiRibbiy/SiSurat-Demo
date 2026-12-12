<?php
require "config.php"; warga_saja();
function status_badge($st) {
    $cls = 'status-' . strtolower(preg_replace('/[^a-zA-Z]/', '', $st));
    return '<span class="status ' . e($cls) . '">' . e($st) . '</span>';
}
$uid=(int)$_SESSION['user_id'];
$stmt=$conn->prepare("SELECT * FROM pengajuan WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i",$uid); $stmt->execute(); $rows=$stmt->get_result();
include "header.php";
?>
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
  <h1>RIWAYAT PENGAJUAN</h1>
  <a class="btn" href="ajukan.php">+ Ajukan Surat Baru</a>
</div>

<?php if(isset($_GET['berhasil'])): ?>
  <div class="success">Pengajuan surat berhasil dikirim!</div>
<?php endif; ?>

<?php if(!$rows->num_rows): ?>
  <div class="manga-card center" style="padding:36px 20px;">
    <p class="muted" style="font-weight:700;">Belum ada riwayat pengajuan surat.</p>
  </div>
<?php else: ?>
  <div class="letter-list">
    <?php while($r=$rows->fetch_assoc()): ?>
      <article class="letter-card">
        <div>
          <div class="letter-card-head">
            <span class="id-tag">#<?=str_pad((string)$r['id'], 4, '0', STR_PAD_LEFT)?></span>
            <?=status_badge($r['status'])?>
          </div>
          <div class="letter-title"><?=e($r['jenis_surat'])?></div>
          <p class="letter-desc"><?=e($r['keperluan'])?></p>
        </div>
        <div class="letter-footer">
          <span class="muted" style="font-size:0.78rem;font-weight:700;"><?=e(rupiah_tanggal($r['created_at']))?></span>
          <div style="display:flex;gap:8px;">
            <a class="btn light btn-sm" href="detail.php?id=<?=$r['id']?>">Detail</a>
            <?php if($r['status']==='Disetujui'): ?>
              <a class="btn btn-sm" target="_blank" href="cetak.php?id=<?=$r['id']?>">Cetak PDF</a>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endwhile; ?>
  </div>
<?php endif; ?>
<?php include "footer.php"; ?>
