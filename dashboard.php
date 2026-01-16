<?php
require_once 'config/koneksi.php';
require_once 'includes/functions.php';
require_login();

// ========== AMBIL DATA STATISTIK ==========
$total_mahasiswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM mahasiswa"))['total'];
$total_jurusan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jurusan"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users"))['total'];

// Mahasiswa baru bulan ini
$bulan_ini = date('Y-m');
$mahasiswa_baru = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT COUNT(*) as total FROM mahasiswa WHERE DATE_FORMAT(created_at, '%Y-%m') = '$bulan_ini'"
))['total'];

// Data untuk chart jurusan
$query_jurusan = "SELECT j.nama_jurusan, COUNT(m.id) as total 
                  FROM jurusan j 
                  LEFT JOIN mahasiswa m ON j.id = m.id_jurusan 
                  GROUP BY j.id ORDER BY total DESC";
$result_jurusan = mysqli_query($koneksi, $query_jurusan);
$labels_jurusan = [];
$data_jurusan = [];
$colors_jurusan = [];

$chart_colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8'];

while ($row = mysqli_fetch_assoc($result_jurusan)) {
    $labels_jurusan[] = $row['nama_jurusan'];
    $data_jurusan[] = $row['total'];
    $colors_jurusan[] = $chart_colors[count($labels_jurusan) % count($chart_colors)];
}

// Data mahasiswa berdasarkan jenis kelamin
$jk_laki = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT COUNT(*) as total FROM mahasiswa WHERE jenis_kelamin = 'L'"
))['total'];
$jk_perempuan = mysqli_fetch_assoc(mysqli_query($koneksi, 
    "SELECT COUNT(*) as total FROM mahasiswa WHERE jenis_kelamin = 'P'"
))['total'];

// Data mahasiswa terbaru (5 data)
$query_recent = "SELECT m.*, j.nama_jurusan 
                 FROM mahasiswa m 
                 LEFT JOIN jurusan j ON m.id_jurusan = j.id 
                 ORDER BY m.created_at DESC LIMIT 5";
$result_recent = mysqli_query($koneksi, $query_recent);

// Data aktivitas terbaru
$query_activity = "SELECT 
                    'mahasiswa' as type,
                    nama as title,
                    'Tambah Mahasiswa' as description,
                    created_at as time
                   FROM mahasiswa 
                   UNION ALL
                   SELECT 
                    'user' as type,
                    username as title,
                    CONCAT('User ', role) as description,
                    created_at as time
                   FROM users 
                   ORDER BY time DESC LIMIT 5";
$result_activity = mysqli_query($koneksi, $query_activity);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Data Mahasiswa</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Dashboard Custom CSS -->
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --info: #4895ef;
            --warning: #f72585;
            --dark: #212529;
            --light: #f8f9fa;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --gradient-success: linear-gradient(135deg, #4cc9f0 0%, #4895ef 100%);
            --gradient-warning: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
            --gradient-dark: linear-gradient(135deg, #212529 0%, #343a40 100%);
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Glassmorphism Cards */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        /* Stat Cards */
        .stat-card {
            border-radius: 20px;
            padding: 25px;
            color: white;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1));
            z-index: 1;
        }
        
        .stat-card:hover {
            transform: scale(1.05) rotate(2deg);
        }
        
        .stat-card .icon {
            font-size: 3rem;
            opacity: 0.8;
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1;
        }
        
        .stat-card .number {
            font-size: 2.8rem;
            font-weight: 700;
            margin: 10px 0;
            position: relative;
            z-index: 2;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .stat-card .label {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
            font-weight: 500;
        }
        
        /* Gradient Backgrounds */
        .bg-gradient-primary { background: var(--gradient-primary); }
        .bg-gradient-success { background: var(--gradient-success); }
        .bg-gradient-warning { background: var(--gradient-warning); }
        .bg-gradient-dark { background: var(--gradient-dark); }
        
        /* Welcome Banner */
        .welcome-banner {
            background: var(--gradient-primary);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-20px) rotate(360deg); }
        }
        
        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
        
        /* Recent Data Table */
        .recent-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        
        .recent-table thead {
            background: var(--gradient-primary);
            color: white;
        }
        
        /* Quick Actions */
        .quick-action {
            text-align: center;
            padding: 20px;
            border-radius: 15px;
            background: white;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            height: 100%;
        }
        
        .quick-action:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.15);
        }
        
        .quick-action i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Activity Timeline */
        .activity-timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .activity-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--primary), var(--success));
        }
        
        .activity-item {
            position: relative;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .activity-item::before {
            content: '';
            position: absolute;
            left: -30px;
            top: 20px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid white;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.3);
        }
        
        /* Floating Animation */
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        /* Badge */
        .badge-role {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 5px 15px;
            border-radius: 20px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stat-card {
                height: 150px;
                padding: 20px;
            }
            
            .stat-card .number {
                font-size: 2.2rem;
            }
            
            .stat-card .icon {
                font-size: 2.5rem;
            }
            
            .welcome-banner {
                padding: 20px;
            }
            
            .welcome-banner h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-person-badge"></i> Sistem Data Mahasiswa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mahasiswa/index.php">
                            <i class="bi bi-people"></i> Data Mahasiswa
                        </a>
                    </li>
                    <?php if (is_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="users/index.php">
                            <i class="bi bi-people-fill"></i> Kelola User
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['nama_lengkap']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><span class="dropdown-item-text">Role: <?php echo $_SESSION['role']; ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="auth/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid mt-4 px-4">
        <!-- Welcome Banner -->
        <div class="welcome-banner animate__animated animate__fadeIn">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold mb-3">Selamat Datang, <?php echo $_SESSION['nama_lengkap']; ?>! 👋</h1>
                    <p class="lead mb-2">Anda login sebagai <span class="badge-role"><?php echo $_SESSION['role']; ?></span></p>
                    <p class="mb-0 opacity-75">
                        <i class="fas fa-calendar-day me-2"></i>
                        <?php 
                        setlocale(LC_TIME, 'id_ID');
                        echo strftime('%A, %d %B %Y'); 
                        ?>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <i class="fas fa-chart-line display-1 opacity-50 floating"></i>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-lg-6">
                <div class="stat-card bg-gradient-primary animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <i class="fas fa-users icon"></i>
                    <div class="number"><?php echo $total_mahasiswa; ?></div>
                    <div class="label">Total Mahasiswa</div>
                    <small class="opacity-75">
                        <i class="fas fa-user-plus me-1"></i>
                        <?php echo $mahasiswa_baru; ?> baru bulan ini
                    </small>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6">
                <div class="stat-card bg-gradient-success animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <i class="fas fa-university icon"></i>
                    <div class="number"><?php echo $total_jurusan; ?></div>
                    <div class="label">Program Studi</div>
                    <small class="opacity-75">
                        <i class="fas fa-graduation-cap me-1"></i>
                        Jurusan aktif
                    </small>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6">
                <div class="stat-card bg-gradient-warning animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                    <i class="fas fa-user-cog icon"></i>
                    <div class="number"><?php echo $total_users; ?></div>
                    <div class="label">Pengguna Sistem</div>
                    <small class="opacity-75">
                        <i class="fas fa-user-tag me-1"></i>
                        Admin & User
                    </small>
                </div>
            </div>
            
            <div class="col-xl-3 col-lg-6">
                <div class="stat-card bg-gradient-dark animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
                    <i class="fas fa-venus-mars icon"></i>
                    <div class="number"><?php echo $jk_laki; ?>:<?php echo $jk_perempuan; ?></div>
                    <div class="label">Laki : Perempuan</div>
                    <small class="opacity-75">
                        <i class="fas fa-balance-scale me-1"></i>
                        Rasio gender
                    </small>
                </div>
            </div>
        </div>
        
        <!-- Charts & Recent Data -->
        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-xl-8">
                <!-- Chart: Distribusi Jurusan -->
                <div class="chart-container glass-card animate__animated animate__fadeInLeft">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-chart-pie text-primary me-2"></i>
                        Distribusi Mahasiswa per Jurusan
                    </h5>
                    <div style="height: 300px">
                        <canvas id="jurusanChart"></canvas>
                    </div>
                </div>
                
                <!-- Recent Mahasiswa -->
                <div class="glass-card p-4 mt-4 animate__animated animate__fadeInLeft" style="animation-delay: 0.2s">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-history text-success me-2"></i>
                            Mahasiswa Terbaru
                        </h5>
                        <a href="mahasiswa/index.php" class="btn btn-primary btn-sm">
                            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="recent-table">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Tanggal Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result_recent) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result_recent)): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary rounded-pill"><?php echo $row['nim']; ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($row['foto_profil']): ?>
                                            <img src="assets/uploads/<?php echo $row['foto_profil']; ?>" 
                                                 class="rounded-circle me-2" width="35" height="35" style="object-fit: cover">
                                            <?php else: ?>
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" 
                                                 style="width: 35px; height: 35px">
                                                <i class="fas fa-user text-muted"></i>
                                            </div>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($row['nama']); ?></div>
                                                <small class="text-muted">
                                                    <?php echo $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?php echo $row['nama_jurusan'] ?: '-'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo date('d/m/Y', strtotime($row['created_at'])); ?>
                                        <br>
                                        <small class="text-muted"><?php echo date('H:i', strtotime($row['created_at'])); ?></small>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-users fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data mahasiswa</p>
                                        <a href="mahasiswa/tambah.php" class="btn btn-primary btn-sm">
                                            <i class="fas fa-user-plus"></i> Tambah Data
                                        </a>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="col-xl-4">
                <!-- Quick Actions -->
                <div class="glass-card p-4 mb-4 animate__animated animate__fadeInRight">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Quick Actions
                    </h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="mahasiswa/tambah.php" class="text-decoration-none">
                                <div class="quick-action">
                                    <i class="fas fa-user-plus"></i>
                                    <div class="fw-semibold">Tambah Mahasiswa</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <?php if (is_admin()): ?>
                            <a href="users/tambah.php" class="text-decoration-none">
                                <div class="quick-action">
                                    <i class="fas fa-user-plus"></i>
                                    <div class="fw-semibold">Tambah User</div>
                                </div>
                            </a>
                            <?php else: ?>
                            <div class="quick-action">
                                <i class="fas fa-user-plus text-muted"></i>
                                <div class="fw-semibold text-muted">Tambah User</div>
                                <small class="text-muted">Admin only</small>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-6">
                            <a href="mahasiswa/index.php" class="text-decoration-none">
                                <div class="quick-action">
                                    <i class="fas fa-list-ul"></i>
                                    <div class="fw-semibold">Lihat Data</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="#" class="text-decoration-none">
                                <div class="quick-action">
                                    <i class="fas fa-print"></i>
                                    <div class="fw-semibold">Cetak Laporan</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="glass-card p-4 animate__animated animate__fadeInRight" style="animation-delay: 0.2s">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-stream text-info me-2"></i>
                        Aktivitas Terbaru
                    </h5>
                    <div class="activity-timeline">
                        <?php if (mysqli_num_rows($result_activity) > 0): ?>
                        <?php while ($activity = mysqli_fetch_assoc($result_activity)): ?>
                        <div class="activity-item">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-semibold mb-1"><?php echo htmlspecialchars($activity['title']); ?></h6>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($activity['description']); ?></p>
                                </div>
                                <span class="badge bg-<?php echo $activity['type'] == 'mahasiswa' ? 'primary' : 'success'; ?>">
                                    <?php echo $activity['type'] == 'mahasiswa' ? 'MHS' : 'USER'; ?>
                                </span>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i>
                                    <?php echo date('H:i', strtotime($activity['time'])); ?>
                                    • 
                                    <?php echo date('d/m', strtotime($activity['time'])); ?>
                                </small>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-stream fa-2x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada aktivitas</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- System Stats -->
                <div class="glass-card p-4 mt-4 animate__animated animate__fadeInRight" style="animation-delay: 0.3s">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-chart-bar text-success me-2"></i>
                        Statistik Sistem
                    </h5>
                    <div class="row text-center g-2">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="fw-bold text-primary fs-4"><?php echo $total_mahasiswa; ?></div>
                                <small class="text-muted">Total Data</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="fw-bold text-success fs-4"><?php echo $mahasiswa_baru; ?></div>
                                <small class="text-muted">Bulan Ini</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="fw-bold text-warning fs-4"><?php echo $jk_laki; ?></div>
                                <small class="text-muted">Laki-laki</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <div class="fw-bold text-danger fs-4"><?php echo $jk_perempuan; ?></div>
                                <small class="text-muted">Perempuan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="text-center p-3 text-muted">
                © <?php echo date('Y'); ?> Sistem Data Mahasiswa - Dashboard Modern
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('jurusanChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($labels_jurusan); ?>,
                    datasets: [{
                        data: <?php echo json_encode($data_jurusan); ?>,
                        backgroundColor: <?php echo json_encode($colors_jurusan); ?>,
                        borderWidth: 2,
                        borderColor: '#fff',
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    let value = context.raw || 0;
                                    let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    let percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true,
                        duration: 2000
                    }
                }
            });
            
            // Add hover effects
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05) rotate(2deg)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0deg)';
                });
            });
        });
    </script>
</body>
</html>