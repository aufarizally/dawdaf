<?php
// Cek login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Cek role admin
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Redirect jika belum login
function require_login() {
    if (!is_logged_in()) {
        $_SESSION['error'] = 'Silakan login terlebih dahulu!';
        header('Location: ../auth/login.php');
        exit();
    }
}

// Redirect jika bukan admin
function require_admin() {
    require_login();
    if (!is_admin()) {
        $_SESSION['error'] = 'Akses ditolak! Halaman ini hanya untuk admin.';
        header('Location: ../dashboard.php');
        exit();
    }
}

// Format tanggal Indonesia
function tgl_indo($tanggal) {
    if (empty($tanggal)) return '-';
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

// Upload foto
function upload_foto($file, $nim) {
    $target_dir = "../assets/uploads/";
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $filename = "foto_" . $nim . "_" . time() . "." . $ext;
    $target_file = $target_dir . $filename;
    
    // Validasi file
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
    if (!in_array($ext, $allowed)) {
        return ['error' => 'Format file tidak didukung. Hanya JPG, JPEG, PNG, GIF.'];
    }
    
    if ($file["size"] > $max_size) {
        return ['error' => 'Ukuran file maksimal 2MB.'];
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ['success' => $filename];
    } else {
        return ['error' => 'Gagal mengupload file.'];
    }
}

// Hapus foto lama
function hapus_foto_lama($filename) {
    if ($filename && file_exists("../assets/uploads/" . $filename)) {
        unlink("../assets/uploads/" . $filename);
    }
}
?>