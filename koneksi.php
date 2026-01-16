<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_mahasiswa';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi untuk mencegah SQL injection
function sanitize($data) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, htmlspecialchars(strip_tags(trim($data))));
}
?>