<?php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = sanitize($_POST['id']);
    $nim = sanitize($_POST['nim']);
    $nama = sanitize($_POST['nama']);
    $jenis_kelamin = sanitize($_POST['jenis_kelamin']);
    $telepon = sanitize($_POST['telepon']);
    $foto_lama = sanitize($_POST['foto_lama']);
    $hapus_foto = isset($_POST['hapus_foto']) ? 1 : 0;
    
    // Validasi NIM unik (kecuali untuk data ini sendiri)
    $check_nim = mysqli_query($koneksi, "SELECT id FROM mahasiswa WHERE nim = '$nim' AND id != '$id'");
    if (mysqli_num_rows($check_nim) > 0) {
        $_SESSION['error'] = 'NIM sudah digunakan oleh mahasiswa lain!';
        header('Location: edit.php?id=' . $id);
        exit();
    }
    
    // Validasi telepon
    if (!preg_match('/^[0-9]+$/', $telepon)) {
        $_SESSION['error'] = 'Telepon hanya boleh berisi angka!';
        header('Location: edit.php?id=' . $id);
        exit();
    }
    
    // Handle foto
    $foto_profil = $foto_lama;
    
    // Jika hapus foto dicentang
    if ($hapus_foto && $foto_lama) {
        hapus_foto_lama($foto_lama);
        $foto_profil = null;
    }
    
    // Jika upload foto baru
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        // Hapus foto lama jika ada
        if ($foto_lama) {
            hapus_foto_lama($foto_lama);
        }
        
        $upload = upload_foto($_FILES['foto_profil'], $nim);
        if (isset($upload['error'])) {
            $_SESSION['error'] = $upload['error'];
            header('Location: edit.php?id=' . $id);
            exit();
        }
        $foto_profil = $upload['success'];
    }
    
    // Update data
    $query = "UPDATE mahasiswa SET 
              nim = ?, nama = ?, jenis_kelamin = ?, 
              telepon = ?, foto_profil = ?, updated_at = NOW() 
              WHERE id = ?";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sssssi", 
        $nim, $nama, $jenis_kelamin, $telepon, $foto_profil, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Data mahasiswa berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal update data: ' . mysqli_error($koneksi);
    }
    
    mysqli_stmt_close($stmt);
    header('Location: index.php');
} else {
    header('Location: index.php');
}
?>