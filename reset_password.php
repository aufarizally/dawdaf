<?php
// reset_password.php
echo "<h2>Reset Password User</h2>";

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_mahasiswa';

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Hash untuk password123 yang benar
$password_hash = password_hash('password123', PASSWORD_DEFAULT);

echo "Hash baru: " . $password_hash . "<br><br>";

// Update password admin
$sql_admin = "UPDATE users SET password = ? WHERE username = 'admin'";
$stmt_admin = mysqli_prepare($koneksi, $sql_admin);
mysqli_stmt_bind_param($stmt_admin, "s", $password_hash);
if (mysqli_stmt_execute($stmt_admin)) {
    echo "✅ Password admin berhasil direset<br>";
} else {
    echo "❌ Gagal reset password admin<br>";
}

// Update password user
$sql_user = "UPDATE users SET password = ? WHERE username = 'user'";
$stmt_user = mysqli_prepare($koneksi, $sql_user);
mysqli_stmt_bind_param($stmt_user, "s", $password_hash);
if (mysqli_stmt_execute($stmt_user)) {
    echo "✅ Password user berhasil direset<br>";
} else {
    echo "❌ Gagal reset password user<br>";
}

// Verifikasi
echo "<hr><h3>Verifikasi Password:</h3>";
$result = mysqli_query($koneksi, "SELECT username, password FROM users");
while ($row = mysqli_fetch_assoc($result)) {
    $verify = password_verify('password123', $row['password']);
    echo "User: " . $row['username'] . " - Password valid: " . 
         ($verify ? "✅ YA" : "❌ TIDAK") . "<br>";
}

echo "<hr><h3>✅ Password berhasil direset!</h3>";
echo "<p>Login dengan:</p>";
echo "<ul>";
echo "<li><strong>admin</strong> / password123</li>";
echo "<li><strong>user</strong> / password123</li>";
echo "</ul>";
echo "<p><a href='auth/login.php'>Klik untuk Login</a></p>";

mysqli_close($koneksi);
?>