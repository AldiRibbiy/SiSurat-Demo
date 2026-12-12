<?php
require "config.php"; wajib_login();
function status_badge($st) {
    $cls = 'status-' . strtolower(preg_replace('/[^a-zA-Z]/', '', $st));
    return '<span class="status ' . e($cls) . '">' . e($st) . '</span>';
}
$isAdmin = $_SESSION['role'] === 'admin';
$uid = (int)$_SESSION['user_id'];

if ($isAdmin) {
    $total = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan")->fetch_assoc()['n'];
    $menunggu = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan WHERE status='Menunggu'")->fetch_assoc()['n'];
    $proses = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan WHERE status='Diproses'")->fetch_assoc()['n'];
    $setuju = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan WHERE status='Disetujui'")->fetch_assoc()['n'];

    $q = trim($_GET['q'] ?? '');
    $status = $_GET['status'] ?? '';
    $sql = "SELECT p.*,u.nama FROM pengajuan p JOIN users u ON p.user_id=u.id WHERE 1=1";
    $types = ""; $params = [];
    if ($q !== '') { $sql .= " AND (u.nama LIKE ? OR p.jenis_surat LIKE ? OR p.keperluan LIKE ?)"; $like="%$q%"; $types.="sss"; $params[]=$like; $params[]=$like; $params[]=$like; }
    if (in_array($status,['Menunggu','Diproses','Disetujui','Ditolak'],true)) { $sql.=" AND p.status=?"; $types.="s"; $params[]=$status; }
    $sql .= " ORDER BY p.created_at DESC";
    $stmt=$conn->prepare($sql); if($types) $stmt->bind_param($types,...$params); $stmt->execute(); $rows=$stmt->get_result();
} else {
    $total = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan WHERE user_id=$uid")->fetch_assoc()['n'];
    $menunggu = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan WHERE user_id=$uid AND status='Menunggu'")->fetch_assoc()['n'];
    $proses = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan WHERE user_id=$uid AND status='Diproses'")->fetch_assoc()['n'];
    $setuju = (int)$conn->query("SELECT COUNT(*) n FROM pengajuan WHERE user_id=$uid AND status='Disetujui'")->fetch_assoc()['n'];

    $stmt=$conn->prepare("SELECT * FROM pengajuan WHERE user_id=? ORDER BY created_at DESC");
    $stmt->bind_param("i",$uid); $stmt->execute(); $rows=$stmt->get_result();
}
$pctSetuju = $total > 0 ? round(($setuju / $total) * 100) : 0;
$pctMenunggu = $total > 0 ? round(($menunggu / $total) * 100) : 0;
$pctProses = $total > 0 ? round(($proses / $total) * 100) : 0;
include "header.php";
?>

<div style="margin-bottom:14px;">
  <span class="muted" style="font-weight:700;font-size:0.82rem;"><?=date('l, d F Y')?></span>
  <h1>HALO, <?=e(strtoupper($_SESSION['nama']))?></h1>
</div>

<!-- Manga Hero Card (Speed lines, Crimson-Shadow Hero Metric, Comic Speech Bubble) -->
<section class="manga-hero-card speed-lines">
  <div class="hero-top-row">
    <div>
      <div class="hero-kicker"><?= $isAdmin ? 'TOTAL PENGAJUAN MASUK' : 'TOTAL SURAT DIAJUKAN' ?></div>
      <div class="hero-number"><?=str_pad((string)$total, 2, '0', STR_PAD_LEFT)?> SURAT</div>
    </div>
    <div class="speech-bubble"><?= $menunggu > 0 ? $menunggu . ' ANTREAN!' : 'AMAN!' ?></div>
  </div>

  <div style="display:flex;justify-content:space-between;font-size:0.84rem;font-weight:700;">
    <span><?= $setuju ?> surat telah disetujui</span>
    <span>Tingkat Selesai: <?= $pctSetuju ?>%</span>
  </div>

  <div class="manga-progress-track">
    <div class="manga-progress-fill fill-crimson" style="width: <?= max($pctSetuju, $total > 0 ? 12 : 0) ?>%;"></div>
  </div>

  <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;">
    <span style="font-weight:700;font-size:0.88rem;">Status Portal RT/RW</span>
    <span class="manga-display" style="font-size:1.1rem;"><?= $isAdmin ? 'PANEL PENGURUS' : 'WARGA TERDAFTAR' ?></span>
  </div>
</section>

<!-- 4 Circular Quick Action Buttons Row (Matching Screenshot) -->
<section class="quick-actions-row">
  <?php if($isAdmin): ?>
    <a class="quick-action-item" href="index.php?status=Menunggu">
      <div class="manga-btn-circle">!</div>
      <span class="quick-action-label">ANTREAN</span>
    </a>
    <a class="quick-action-item" href="#daftar-surat">
      <div class="manga-btn-circle crimson">✓</div>
      <span class="quick-action-label">VERIFIKASI</span>
    </a>
    <a class="quick-action-item" href="warga.php">
      <div class="manga-btn-circle">👥</div>
      <span class="quick-action-label">WARGA</span>
      <span class="katakana-sfx" style="position:absolute;top:-10px;right:-14px;font-size:1.15rem;">ドン!</span>
    </a>
    <a class="quick-action-item" href="index.php?status=Disetujui">
      <div class="manga-btn-circle">📄</div>
      <span class="quick-action-label">SELESAI</span>
    </a>
  <?php else: ?>
    <a class="quick-action-item" href="ajukan.php">
      <div class="manga-btn-circle crimson">+</div>
      <span class="quick-action-label">AJUKAN</span>
    </a>
    <a class="quick-action-item" href="riwayat.php">
      <div class="manga-btn-circle">📋</div>
      <span class="quick-action-label">RIWAYAT</span>
    </a>
    <a class="quick-action-item" href="profil.php">
      <div class="manga-btn-circle">👤</div>
      <span class="quick-action-label">PROFIL</span>
      <span class="katakana-sfx" style="position:absolute;top:-10px;right:-14px;font-size:1.15rem;">ドン!</span>
    </a>
    <a class="quick-action-item" href="#daftar-surat">
      <div class="manga-btn-circle">🔍</div>
      <span class="quick-action-label">LACAK</span>
    </a>
  <?php endif; ?>
</section>

<!-- Section Header: Ringkasan Status (4 Screentone Progress Cards) -->
<div style="display:flex;justify-content:space-between;align-items:center;">
  <h2 style="margin:0;">RINGKASAN STATUS</h2>
  <span style="color:var(--pop-crimson);font-weight:800;font-size:0.86rem;">Real-time</span>
</div>

<section class="stats-stack" style="margin-top:12px;">
  <!-- Card 1: Solid Ink Fill -->
  <div class="kantong-card">
    <div class="kantong-icon">∑</div>
    <div class="kantong-body">
      <div class="kantong-top">
        <span class="kantong-title">Total Berkas</span>
        <span class="kantong-val"><?=$total?></span>
      </div>
      <div class="muted" style="font-size:0.8rem;">semua pengajuan tercatat</div>
      <div class="manga-progress-track" style="height:10px;margin:8px 0 0;">
        <div class="manga-progress-fill fill-ink" style="width: <?=$total > 0 ? 100 : 0?>%;"></div>
      </div>
    </div>
  </div>

  <!-- Card 2: Halftone Dots Screentone Fill -->
  <div class="kantong-card">
    <div class="kantong-icon halftone-dots">⏳</div>
    <div class="kantong-body">
      <div class="kantong-top">
        <span class="kantong-title">Menunggu</span>
        <span class="kantong-val"><?=$menunggu?></span>
      </div>
      <div class="muted" style="font-size:0.8rem;">dari <?=$total?> total pengajuan</div>
      <div class="manga-progress-track" style="height:10px;margin:8px 0 0;">
        <div class="manga-progress-fill fill-halftone" style="width: <?=$pctMenunggu?>%;"></div>
      </div>
    </div>
  </div>

  <!-- Card 3: Crimson Red Fill -->
  <div class="kantong-card">
    <div class="kantong-icon crimson">⚡</div>
    <div class="kantong-body">
      <div class="kantong-top">
        <span class="kantong-title">Diproses</span>
        <span class="kantong-val"><?=$proses?></span>
      </div>
      <div class="muted" style="font-size:0.8rem;">sedang diverifikasi RT/RW</div>
      <div class="manga-progress-track" style="height:10px;margin:8px 0 0;">
        <div class="manga-progress-fill fill-crimson" style="width: <?=$pctProses?>%;"></div>
      </div>
    </div>
  </div>

  <!-- Card 4: Diagonal Hatching Fill -->
  <div class="kantong-card">
    <div class="kantong-icon">✓</div>
    <div class="kantong-body">
      <div class="kantong-top">
        <span class="kantong-title">Disetujui</span>
        <span class="kantong-val"><?=$setuju?></span>
      </div>
      <div class="muted" style="font-size:0.8rem;">siap dicetak menjadi PDF</div>
      <div class="manga-progress-track" style="height:10px;margin:8px 0 0;">
        <div class="manga-progress-fill fill-striped" style="width: <?=$pctSetuju?>%;"></div>
      </div>
    </div>
  </div>
</section>

<!-- Daftar Pengajuan Surat -->
<div id="daftar-surat" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-top:26px;">
  <h2 style="margin:0;"><?= $isAdmin ? 'DAFTAR PENGAJUAN MASUK' : 'PENGAJUAN TERBARU ANDA' ?></h2>
  <?php if($isAdmin): ?>
  <form class="filter" method="get">
    <input name="q" placeholder="Cari nama / jenis surat..." value="<?=e($q)?>">
    <select name="status">
      <option value="">Semua status</option>
      <?php foreach(['Menunggu','Diproses','Disetujui','Ditolak'] as $s): ?>
        <option <?=$status===$s?'selected':''?>><?=$s?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-sm">Filter</button>
    <?php if($q!=='' || $status!==''): ?><a class="btn light btn-sm" href="index.php">Reset</a><?php endif; ?>
  </form>
  <?php endif; ?>
</div>

<?php if(!$rows->num_rows): ?>
  <div class="manga-card center" style="margin-top:14px;padding:36px 20px;">
    <p class="muted" style="font-weight:700;margin-bottom:14px;">Belum ada data pengajuan surat.</p>
    <?php if(!$isAdmin): ?>
      <a class="btn" href="ajukan.php">+ Ajukan Surat Pertama</a>
    <?php endif; ?>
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
          <div style="font-size:0.8rem;font-weight:700;">
            <?php if($isAdmin): ?><div>Warga: <?=e($r['nama'])?></div><?php endif; ?>
            <div class="muted" style="font-size:0.78rem;"><?=e(rupiah_tanggal($r['created_at']))?></div>
          </div>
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
