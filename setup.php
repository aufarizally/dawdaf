<?php
// File ini untuk setup awal database dan user
// Hanya diakses sekali, lalu dihapus

$host = 'localhost';
$user = 'root';
$pass = '';

// Buat koneksi tanpa database
$koneksi = mysqli_connect($host, $user, $pass);

if (!$koneksi) {
    die("Koneksi MySQL gagal: " . mysqli_connect_error());
}

// Buat database
$sql_db = "CREATE DATABASE IF NOT EXISTS db_mahasiswa 
           CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if (mysqli_query($koneksi, $sql_db)) {
    echo "Database berhasil dibuat/tersedia<br>";
} else {
    die("Gagal membuat database: " . mysqli_error($koneksi));
}

// Pilih database
mysqli_select_db($koneksi, 'db_mahasiswa');

// Buat tabel users
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($koneksi, $sql_users)) {
    echo "Tabel users berhasil dibuat<br>";
} else {
    die("Gagal membuat tabel users: " . mysqli_error($koneksi));
}

// Buat tabel jurusan
$sql_jurusan = "CREATE TABLE IF NOT EXISTS jurusan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_jurusan VARCHAR(10) UNIQUE NOT NULL,
    nama_jurusan VARCHAR(100) NOT NULL
)";

if (mysqli_query($koneksi, $sql_jurusan)) {
    echo "Tabel jurusan berhasil dibuat<br>";
} else {
    die("Gagal membuat tabel jurusan: " . mysqli_error($koneksi));
}

// Buat tabel mahasiswa
$sql_mahasiswa = "CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    alamat TEXT,
    telepon VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    foto_profil VARCHAR(255),
    id_jurusan INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_jurusan) REFERENCES jurusan(id) ON DELETE SET NULL
)";

if (mysqli_query($koneksi, $sql_mahasiswa)) {
    echo "Tabel mahasiswa berhasil dibuat<br>";
} else {
    die("Gagal membuat tabel mahasiswa: " . mysqli_error($koneksi));
}

// Insert user admin dan user biasa
$password_admin = password_hash('password123', PASSWORD_DEFAULT);
$password_user = password_hash('password123', PASSWORD_DEFAULT);

$sql_insert_users = "INSERT IGNORE INTO users (username, password, nama_lengkap, role) VALUES
    ('admin', '$password_admin', 'Administrator', 'admin'),
    ('user', '$password_user', 'User Biasa', 'user')";

if (mysqli_query($koneksi, $sql_insert_users)) {
    echo "User default berhasil ditambahkan<br>";
} else {
    echo "Gagal menambahkan user: " . mysqli_error($koneksi) . "<br>";
}

// Insert data jurusan contoh
$sql_insert_jurusan = "INSERT IGNORE INTO jurusan (kode_jurusan, nama_jurusan) VALUES
    ('TI', 'Teknik Informatika'),
    ('SI', 'Sistem Informasi'),
    ('TK', 'Teknik Komputer'),
    ('MI', 'Manajemen Informatika')";

if (mysqli_query($koneksi, $sql_insert_jurusan)) {
    echo "Data jurusan berhasil ditambahkan<br>";
} else {
    echo "Gagal menambahkan jurusan: " . mysqli_error($koneksi) . "<br>";
}

echo "<h3>Setup selesai!</h3>";
echo "<p>Silakan login dengan:</p>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin / password123</li>";
echo "<li><strong>User:</strong> user / password123</li>";
echo "</ul>";
echo "<a href='auth/login.php' class='btn btn-primary'>Go to Login</a>";

mysqli_close($koneksi);
?>