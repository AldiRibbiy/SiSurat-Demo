<?php
session_start();

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db   = getenv('DB_NAME') ?: 'pengajuan_rt';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Koneksi database gagal. Silakan coba kembali.");
}

$conn->set_charset("utf8mb4");

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function wajib_login() {
    if (empty($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
function admin_saja() {
    wajib_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: index.php");
        exit;
    }
}
function warga_saja() {
    wajib_login();
    if (($_SESSION['role'] ?? '') !== 'warga') {
        header("Location: index.php");
        exit;
    }
}
function rupiah_tanggal($tanggal) {
    return date('d-m-Y H:i', strtotime($tanggal));
}
