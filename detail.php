<?php
// mahasiswa/detail.php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';
require_login();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = intval($_GET['id']);
$query = "SELECT m.*, j.nama_jurusan FROM mahasiswa m 
          LEFT JOIN jurusan j ON m.id_jurusan = j.id 
          WHERE m.id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$mahasiswa = mysqli_fetch_assoc($result);

if (!$mahasiswa) {
    $_SESSION['error'] = 'Data tidak ditemukan!';
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-person-badge"></i> Detail Mahasiswa</h4>
                <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <?php if ($mahasiswa['foto_profil']): ?>
                            <img src="../assets/uploads/<?php echo $mahasiswa['foto_profil']; ?>" 
                                 class="img-thumbnail rounded-circle mb-3" width="200" height="200">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($mahasiswa['nama']); ?>&size=200&background=007bff&color=fff" 
                                 class="rounded-circle mb-3" width="200" height="200">
                        <?php endif; ?>
                        <h4><?php echo htmlspecialchars($mahasiswa['nama']); ?></h4>
                        <h5 class="text-muted"><?php echo htmlspecialchars($mahasiswa['nim']); ?></h5>
                    </div>
                    
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Tempat, Tanggal Lahir</label>
                                <p class="form-control-static">
                                    <?php 
                                    echo htmlspecialchars($mahasiswa['tempat_lahir'] ?: '-');
                                    if ($mahasiswa['tanggal_lahir'] && $mahasiswa['tanggal_lahir'] != '0000-00-00') {
                                        echo ', ' . date('d/m/Y', strtotime($mahasiswa['tanggal_lahir']));
                                    }
                                    ?>
                                </p>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Jenis Kelamin</label>
                                <p class="form-control-static">
                                    <?php echo $mahasiswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                </p>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Jurusan</label>
                                <p class="form-control-static">
                                    <?php echo htmlspecialchars($mahasiswa['nama_jurusan'] ?: '-'); ?>
                                </p>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Telepon</label>
                                <p class="form-control-static">
                                    <?php echo htmlspecialchars($mahasiswa['telepon']); ?>
                                </p>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted">Email</label>
                                <p class="form-control-static">
                                    <?php echo htmlspecialchars($mahasiswa['email'] ?: '-'); ?>
                                </p>
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label text-muted">Alamat</label>
                                <p class="form-control-static">
                                    <?php echo nl2br(htmlspecialchars($mahasiswa['alamat'] ?: '-')); ?>
                                </p>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Ditambahkan pada</label>
                                <p class="form-control-static">
                                    <?php echo date('d/m/Y H:i', strtotime($mahasiswa['created_at'])); ?>
                                </p>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">Terakhir diupdate</label>
                                <p class="form-control-static">
                                    <?php 
                                    if ($mahasiswa['updated_at'] != $mahasiswa['created_at']) {
                                        echo date('d/m/Y H:i', strtotime($mahasiswa['updated_at']));
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </p>
                            </div>
                        </div>
                        
                        <?php if (is_admin()): ?>
                        <div class="mt-4">
                            <a href="edit.php?id=<?php echo $mahasiswa['id']; ?>" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit Data
                            </a>
                            <a href="hapus.php?id=<?php echo $mahasiswa['id']; ?>" 
                               class="btn btn-danger" onclick="return confirm('Hapus data ini?')">
                                <i class="bi bi-trash"></i> Hapus Data
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>