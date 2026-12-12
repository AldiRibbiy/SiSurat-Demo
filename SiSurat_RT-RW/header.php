<?php
require_once "config.php";
wajib_login();
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';
$currentPage = basename($_SERVER['PHP_SELF']);
$initial = strtoupper(substr(trim($_SESSION['nama'] ?? 'W'), 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SiSurat RT/RW — Manga Neo-Brutalist Edition</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="topbar">
  <a class="brand" href="index.php">
    <span class="brand-avatar"><?=e($initial)?></span>
    SiSurat <small>RT/RW</small>
  </a>

  <nav class="topnav-links" aria-label="Navigasi Utama">
    <a class="<?= in_array($currentPage, ['index.php', 'detail.php']) ? 'active' : '' ?>" href="index.php">Beranda</a>
    <?php if($isAdmin): ?>
      <a class="<?= $currentPage === 'warga.php' ? 'active' : '' ?>" href="warga.php">Data Warga</a>
    <?php else: ?>
      <a class="<?= $currentPage === 'ajukan.php' ? 'active' : '' ?>" href="ajukan.php">+ Ajukan</a>
      <a class="<?= $currentPage === 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php">Riwayat</a>
      <a class="<?= $currentPage === 'profil.php' ? 'active' : '' ?>" href="profil.php">Akun</a>
    <?php endif; ?>
  </nav>

  <div class="userbox">
    <span class="role-badge"><?= $isAdmin ? 'ADMIN RT/RW' : 'WARGA' ?></span>
    <a class="logout-btn" href="logout.php">Keluar</a>
  </div>
</header>

<main class="main-container">
