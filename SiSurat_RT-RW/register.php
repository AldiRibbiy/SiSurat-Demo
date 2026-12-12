<?php
require "config.php";
$pesan = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || $email === '' || strlen($password) < 6) {
        $pesan = "Lengkapi data. Password minimal 6 karakter.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (nama,email,password,role) VALUES (?,?,?,'warga')");
        $stmt->bind_param("sss", $nama, $email, $hash);
        if ($stmt->execute()) {
            header("Location: login.php?daftar=berhasil");
            exit;
        } else {
            $pesan = "Email sudah digunakan atau pendaftaran gagal.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Warga — SiSurat RT/RW</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-bg">
  <div class="auth-card speed-lines">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
      <span class="role-badge">AKUN BARU</span>
      <span class="speech-bubble" style="padding:6px 12px;font-size:0.74rem;">DAFTAR!</span>
    </div>
    <h1 style="text-align:left;text-shadow:2px 2px 0px var(--pop-crimson);">DAFTAR WARGA</h1>
    <p class="muted" style="text-align:left;">Buat akun untuk mengajukan surat pengantar</p>
    <?php if($pesan): ?><div class="alert"><?=e($pesan)?></div><?php endif; ?>
    <form method="post">
      <label>Nama Lengkap
        <input name="nama" placeholder="Nama sesuai KTP" required>
      </label>
      <label>Email
        <input type="email" name="email" placeholder="nama@email.com" required>
      </label>
      <label>Password (Min. 6 Karakter)
        <input type="password" name="password" minlength="6" placeholder="••••••••" required>
      </label>
      <button class="btn full">Buat Akun Warga</button>
    </form>
    <p class="center muted" style="margin-top:18px;font-weight:700;">Sudah punya akun? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
