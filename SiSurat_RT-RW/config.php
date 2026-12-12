<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "pengajuan_rt";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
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
