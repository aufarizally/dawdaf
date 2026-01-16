<?php
// mahasiswa/edit.php
require_once '../config/koneksi.php';
require_once '../includes/functions.php';
require_admin();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = intval($_GET['id']);

// Ambil data mahasiswa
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
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 10px; }
        .img-thumbnail { max-width: 150px; }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Data Mahasiswa</h4>
            </div>
            <div class="card-body">
                <form action="update.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $mahasiswa['id']; ?>">
                    <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($mahasiswa['foto_profil'] ?? ''); ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nim" name="nim" 
                                       value="<?php echo htmlspecialchars($mahasiswa['nim']); ?>" required
                                       pattern="[0-9]+" title="NIM hanya boleh angka">
                            </div>
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       value="<?php echo htmlspecialchars($mahasiswa['nama']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" 
                                       value="<?php echo htmlspecialchars($mahasiswa['tempat_lahir'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                                       value="<?php echo htmlspecialchars($mahasiswa['tanggal_lahir'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" 
                                           <?php echo ($mahasiswa['jenis_kelamin'] == 'L') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="laki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P"
                                           <?php echo ($mahasiswa['jenis_kelamin'] == 'P') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_jurusan" class="form-label">Jurusan</label>
                                <select class="form-select" id="id_jurusan" name="id_jurusan">
                                    <option value="">Pilih Jurusan</option>
                                    <?php
                                    $query_jurusan = "SELECT * FROM jurusan ORDER BY nama_jurusan";
                                    $result_jurusan = mysqli_query($koneksi, $query_jurusan);
                                    while ($jurusan = mysqli_fetch_assoc($result_jurusan)) {
                                        $selected = ($jurusan['id'] == $mahasiswa['id_jurusan']) ? 'selected' : '';
                                        echo "<option value='{$jurusan['id']}' $selected>{$jurusan['nama_jurusan']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="telepon" class="form-label">Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="telepon" name="telepon" 
                                       value="<?php echo htmlspecialchars($mahasiswa['telepon']); ?>" required
                                       pattern="[0-9]+" title="Telepon hanya boleh angka">
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($mahasiswa['email'] ?? ''); ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($mahasiswa['alamat'] ?? ''); ?></textarea>
                            </div>
                            
                            <!-- Foto saat ini -->
                            <div class="mb-3">
                                <label class="form-label">Foto Saat Ini</label><br>
                                <?php if ($mahasiswa['foto_profil']): ?>
                                    <img src="../assets/uploads/<?php echo htmlspecialchars($mahasiswa['foto_profil']); ?>" 
                                         class="img-thumbnail mb-2" width="100">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1">
                                        <label class="form-check-label" for="hapus_foto">
                                            Hapus foto saat ini
                                        </label>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">Tidak ada foto</p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="foto_profil" class="form-label">Foto Baru</label>
                                <input type="file" class="form-control" id="foto_profil" name="foto_profil" 
                                       accept="image/*">
                                <div class="form-text">Kosongkan jika tidak ingin mengganti foto</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validasi client-side
        document.querySelector('form').addEventListener('submit', function(e) {
            const telepon = document.getElementById('telepon').value;
            const nim = document.getElementById('nim').value;
            
            if (!/^[0-9]+$/.test(telepon)) {
                alert('Telepon hanya boleh berisi angka!');
                e.preventDefault();
                return false;
            }
            
            if (!/^[0-9]+$/.test(nim)) {
                alert('NIM hanya boleh berisi angka!');
                e.preventDefault();
                return false;
            }
        });
    </script>
</body>
</html>