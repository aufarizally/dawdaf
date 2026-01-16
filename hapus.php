<?php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';
require_admin();

if (isset($_GET['id'])) {
    $id = sanitize($_GET['id']);
    
    // Ambil data foto sebelum hapus
    $query_foto = "SELECT foto_profil FROM mahasiswa WHERE id = ?";
    $stmt_foto = mysqli_prepare($koneksi, $query_foto);
    mysqli_stmt_bind_param($stmt_foto, "i", $id);
    mysqli_stmt_execute($stmt_foto);
    mysqli_stmt_bind_result($stmt_foto, $foto_profil);
    mysqli_stmt_fetch($stmt_foto);
    mysqli_stmt_close($stmt_foto);
    
    // Hapus foto dari server jika ada
    if ($foto_profil) {
        hapus_foto_lama($foto_profil);
    }
    
    // Hapus data dari database
    $query = "DELETE FROM mahasiswa WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Data mahasiswa berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus data: ' . mysqli_error($koneksi);
    }
    
    mysqli_stmt_close($stmt);
}

header('Location: index.php');
?>