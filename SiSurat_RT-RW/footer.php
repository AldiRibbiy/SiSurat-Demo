</main>

<!-- Bottom Manga Navigation Bar (Matching Screenshot) -->
<nav class="manga-bottom-bar" aria-label="Navigasi Bawah">
  <a class="bottom-nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    <span>Beranda</span>
  </a>

  <?php if($isAdmin): ?>
    <a class="bottom-nav-item <?= $currentPage === 'warga.php' ? 'active' : '' ?>" href="warga.php">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      <span>Warga</span>
    </a>

    <a class="bottom-nav-center" href="index.php#daftar-surat">
      <span class="bottom-center-circle">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
      </span>
      <span>Verifikasi</span>
    </a>

    <a class="bottom-nav-item" href="index.php?status=Menunggu">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      <span>Antrean</span>
    </a>

    <a class="bottom-nav-item" href="logout.php">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      <span>Keluar</span>
    </a>
  <?php else: ?>
    <a class="bottom-nav-item <?= $currentPage === 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
      <span>Berkas</span>
    </a>

    <a class="bottom-nav-center" href="ajukan.php">
      <span class="bottom-center-circle">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </span>
      <span>Ajukan</span>
    </a>

    <a class="bottom-nav-item <?= $currentPage === 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      <span>Riwayat</span>
    </a>

    <a class="bottom-nav-item <?= $currentPage === 'profil.php' ? 'active' : '' ?>" href="profil.php">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Akun</span>
    </a>
  <?php endif; ?>
</nav>

</body>
</html>
