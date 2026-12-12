<?php
require "config.php";
if (!empty($_SESSION['user_id'])) { header("Location: index.php"); exit; }
$pesan = isset($_GET['daftar']) ? "Pendaftaran berhasil. Silakan login." : "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT id,nama,email,password,role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php"); exit;
    }
    $pesan = "Email atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — SiSurat RT/RW</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-bg">
  <div class="auth-card speed-lines">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
      <span class="role-badge">PORTAL RT/RW</span>
      <span class="speech-bubble" style="padding:6px 12px;font-size:0.74rem;">MASUK!</span>
    </div>
    <h1 style="text-align:left;text-shadow:2px 2px 0px var(--pop-crimson);">SISURAT RT/RW</h1>
    <p class="muted" style="text-align:left;">Sistem pelayanan surat pengantar warga</p>
    <?php if($pesan): ?><div class="<?= isset($_GET['daftar']) ? 'success' : 'alert' ?>"><?=e($pesan)?></div><?php endif; ?>
    <form method="post">
      <label>Email
        <input type="email" name="email" placeholder="nama@email.com" required>
      </label>
      <label>Password
        <input type="password" name="password" placeholder="••••••••" required>
      </label>
      <button class="btn full">Masuk ke Portal</button>
    </form>
    <p class="center muted" style="margin-top:18px;font-weight:700;">Belum punya akun? <a href="register.php">Daftar warga</a></p>
  </div>
</body>
</html>
