<?php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nim = sanitize($_POST['nim']);
    $nama = sanitize($_POST['nama']);
    $tempat_lahir = sanitize($_POST['tempat_lahir']);
    $tanggal_lahir = sanitize($_POST['tanggal_lahir']);
    $jenis_kelamin = sanitize($_POST['jenis_kelamin']);
    $alamat = sanitize($_POST['alamat']);
    $telepon = sanitize($_POST['telepon']);
    $email = sanitize($_POST['email']);
    $id_jurusan = sanitize($_POST['id_jurusan']);
    
    // Validasi NIM unik
    $check_nim = mysqli_query($koneksi, "SELECT id FROM mahasiswa WHERE nim = '$nim'");
    if (mysqli_num_rows($check_nim) > 0) {
        $_SESSION['error'] = 'NIM sudah terdaftar!';
        header('Location: tambah.php');
        exit();
    }
    
    // Validasi telepon hanya angka
    if (!preg_match('/^[0-9]+$/', $telepon)) {
        $_SESSION['error'] = 'Telepon hanya boleh berisi angka!';
        header('Location: tambah.php');
        exit();
    }
    
    // Upload foto jika ada
    $foto_profil = null;
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $upload = upload_foto($_FILES['foto_profil'], $nim);
        if (isset($upload['error'])) {
            $_SESSION['error'] = $upload['error'];
            header('Location: tambah.php');
            exit();
        }
        $foto_profil = $upload['success'];
    }
    
    // Insert data menggunakan prepared statement
    $query = "INSERT INTO mahasiswa (nim, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, 
              alamat, telepon, email, foto_profil, id_jurusan) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sssssssssi", 
        $nim, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin,
        $alamat, $telepon, $email, $foto_profil, $id_jurusan);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Data mahasiswa berhasil disimpan!';
        header('Location: index.php');
    } else {
        $_SESSION['error'] = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        header('Location: tambah.php');
    }
    
    mysqli_stmt_close($stmt);
} else {
    header('Location: index.php');
}
?>