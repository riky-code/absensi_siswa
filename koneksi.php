<?php
session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "absensi_siswa2"
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function wajibLogin() {
    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit;
    }
}

function aman($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
?>