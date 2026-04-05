<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$username = $_SESSION['username'];

require_once '../config/koneksi.php';

$query_total_buku = "SELECT COUNT(*) as total FROM buku";
$result_total_buku = mysqli_query($conn, $query_total_buku);
$total_buku = mysqli_fetch_assoc($result_total_buku)['total'];

$query_total_user = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$result_total_user = mysqli_query($conn, $query_total_user);
$total_user = mysqli_fetch_assoc($result_total_user)['total'];

$query_peminjaman_aktif = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'";
$result_peminjaman_aktif = mysqli_query($conn, $query_peminjaman_aktif);
$peminjaman_aktif = mysqli_fetch_assoc($result_peminjaman_aktif)['total'];

$query_terlambat = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam' AND tanggal_kembali < CURDATE()";
$result_terlambat = mysqli_query($conn, $query_terlambat);
$terlambat = mysqli_fetch_assoc($result_terlambat)['total'];

$query_kategori = "SELECT kategori, COUNT(*) as jumlah FROM buku GROUP BY kategori ORDER BY jumlah DESC LIMIT 5";
$result_kategori = mysqli_query($conn, $query_kategori);

$query_peminjaman_terbaru = "SELECT p.*, b.judul, u.nama_lengkap 
                             FROM peminjaman p 
                             JOIN buku b ON p.id_buku = b.id_buku 
                             JOIN users u ON p.username = u.username 
                             ORDER BY p.tanggal_pinjam DESC LIMIT 5";
$result_peminjaman_terbaru = mysqli_query($conn, $query_peminjaman_terbaru);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Perpus</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Perfect Scrollbar CSS -->
    <link rel="stylesheet" href="../assets/css/perfect-scrollbar.css">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="wrapper">
        
        <!-- Sidebar Admin -->
        <div class="sidebar-wrapper" data-simplebar="init">
            <div class="sidebar-header">
                <div>
                    <h4 class="logo-text"><img src="../assets/images/logo-icon.png" class="logo-icon" /></h4>
                </div>
                <div>
                    <h4 class="logo-text">E-Perpus</h4>
                </div>
                <div class="toggle-icon ms-auto">
                    <i class="bi bi-list"></i>
                </div>
            </div>
            
            <ul class="metismenu" id="menu">
                <li class="menu-label">Main Menu</li>
                <li>
                    <a href="dashboard.php" class="mm-active">
                        <div class="parent-icon"><i class="bi bi-speedometer2"></i></div>
                        <div class="menu-title">Dashboard</div>
                    </a>
                </li>
                <li>
                    <a href="buku.php">
                        <div class="parent-icon"><i class="bi bi-book"></i></div>
                        <div class="menu-title">Manajemen Buku</div>
                    </a>
                </li>
                <li>
                    <a href="users.php">
                        <div class="parent-icon"><i class="bi bi-people"></i></div>
                        <div class="menu-title">Manajemen User</div>
                    </a>
                </li>
                <li>
                    <a href="peminjaman.php">
                        <div class="parent-icon"><i class="bi bi-arrow-left-right"></i></div>
                        <div class="menu-title">Peminjaman</div>
                    </a>
                </li>
                <li>
                    <a href="laporan.php">
                        <div class="parent-icon"><i class="bi bi-file-text"></i></div>
                        <div class="menu-title">Laporan</div>
                    </a>
                </li>
                <li class="menu-label">Pengaturan</li>
                <li>
                    <a href="profile.php">
                        <div class="parent-icon"><i class="bi bi-person"></i></div>
                        <div class="menu-title">Profile Admin</div>
                    </a>
                </li>
                <li>
                    <a href="../auth/logout.php">
                        <div class="parent-icon"><i class="bi bi-box-arrow-right"></i></div>
                        <div class="menu-title">Logout</div>
                    </a>
                </li>
            </ul>
        </div>
        
        <!-- Header -->
        <header class="top-header">
            <nav class="navbar">
                <div class="mobile-toggle-icon d-xl-none">
                    <i class="bi bi-list"></i>
                </div>
                
                <div class="searchbar flex-grow-1">
                    <div class="position-relative">
                        <input class="form-control" type="text" placeholder="Cari...">
                        <span class="position-absolute top-50 translate-middle-y search-icon ms-3">
                            <i class="bi bi-search"></i>
                        </span>
                    </div>
                </div>
                
                <div class="top-navbar-right ms-auto">
                    <ul class="navbar-nav align-items-center flex-row">                        
                        <li class="nav-item dropdown dropdown-user-setting">
                            <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                                <div class="d-flex align-items-center">
                                    <img src="../assets/images/avatars/avatar-1.png" class="user-img" alt="admin avatar">
                                    <div class="user-info d-none d-sm-block ms-2">
                                        <p class="user-name mb-0"><?php echo htmlspecialchars($username); ?></p>
                                        <p class="dropdown-user-designation mb-0">Administrator</p>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="profile.php">
                                    <div class="d-flex align-items-center">
                                        <div class="setting-icon me-2"><i class="bi bi-person"></i></div>
                                        <span class="setting-text">Profile</span>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="../auth/logout.php">
                                    <div class="d-flex align-items-center">
                                        <div class="setting-icon me-2"><i class="bi bi-box-arrow-right"></i></div>
                                        <span class="setting-text">Logout</span>
                                    </div>
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        
        <!-- Page Content -->
        <div class="page-content">
            
            <!-- Breadcrumb -->
            <div class="page-breadcrumb d-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Dashboard</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item active" aria-current="page">Admin Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <!-- Welcome Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card radius-10 bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-white text-primary me-3">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1 text-white">Selamat datang, Admin <?php echo htmlspecialchars($username); ?>!</h4>
                                    <p class="mb-0 opacity-75">Anda memiliki <?php echo $terlambat; ?> buku terlambat dan <?php echo $peminjaman_aktif; ?> peminjaman aktif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-primary text-white me-3">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total_buku; ?></h5>
                                    <p class="mb-0 text-secondary">Total Buku</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-success text-white me-3">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total_user; ?></h5>
                                    <p class="mb-0 text-secondary">Total User</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-warning text-white me-3">
                                    <i class="bi bi-arrow-left-right"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $peminjaman_aktif; ?></h5>
                                    <p class="mb-0 text-secondary">Peminjaman Aktif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-danger text-white me-3">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $terlambat; ?></h5>
                                    <p class="mb-0 text-secondary">Terlambat</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Grafik Kategori -->
                <div class="col-xl-6">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-pie-chart"></i></div>
                                <h5 class="mb-0">Distribusi Buku per Kategori</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container1">
                                <?php 
                                $categories = [];
                                $counts = [];
                                while($kat = mysqli_fetch_assoc($result_kategori)) {
                                    $categories[] = $kat['kategori'];
                                    $counts[] = $kat['jumlah'];
                                }
                                ?>
                                <canvas id="categoryChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Peminjaman Terbaru -->
                <div class="col-xl-6">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-clock-history"></i></div>
                                <h5 class="mb-0">Peminjaman Terbaru</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="new-customer-list">
                                <?php if(mysqli_num_rows($result_peminjaman_terbaru) > 0): ?>
                                    <?php while($pinjam = mysqli_fetch_assoc($result_peminjaman_terbaru)): ?>
                                    <div class="customer-list-item d-flex align-items-center border-bottom pb-2 mb-2">
                                        <div class="widget-icon bg-light text-primary me-3">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($pinjam['nama_lengkap']); ?></h6>
                                            <p class="mb-0 small text-secondary"><?php echo htmlspecialchars($pinjam['judul']); ?></p>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark"><?php echo date('d/m', strtotime($pinjam['tanggal_pinjam'])); ?></span>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 d-block text-secondary mb-2"></i>
                                    <span class="text-secondary">Belum ada peminjaman</span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="text-center mt-3">
                                <a href="peminjaman.php" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-lightning"></i></div>
                                <h5 class="mb-0">Aksi Cepat</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <a href="buku.php?action=tambah" class="btn btn-outline-primary w-100 py-3">
                                        <i class="bi bi-plus-circle d-block fs-3 mb-2"></i>
                                        <span>Tambah Buku</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="users.php?action=tambah" class="btn btn-outline-success w-100 py-3">
                                        <i class="bi bi-person-plus d-block fs-3 mb-2"></i>
                                        <span>Tambah User</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="peminjaman.php" class="btn btn-outline-warning w-100 py-3">
                                        <i class="bi bi-arrow-left-right d-block fs-3 mb-2"></i>
                                        <span>Kelola Peminjaman</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="laporan.php" class="btn btn-outline-info w-100 py-3">
                                        <i class="bi bi-file-text d-block fs-3 mb-2"></i>
                                        <span>Cetak Laporan</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 text-center">
                        <span>E-Perpus - Perpustakaan Digital v1.0</span>
                    </div>
                </div>
            </div>
        </footer>
        
    </div>
    
    <!-- Overlay -->
    <div class="overlay nav-toggle-icon d-xl-none"></div>
    
    <!-- Back to Top -->
    <a href="#" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>
    
    <!-- JavaScript -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/perfect-scrollbar.js"></script>
    <script src="../assets/js/metismenu.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Sidebar Toggle
        $('.toggle-icon, .mobile-toggle-icon').on('click', function() {
            $('.wrapper').toggleClass('toggled');
        });
        
        // Overlay Click
        $('.overlay').on('click', function() {
            $('.wrapper').removeClass('toggled');
        });
        
        // Category Chart
        var ctx = document.getElementById('categoryChart').getContext('2d');
        var categoryChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($categories); ?>,
                datasets: [{
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: [
                        '#3461ff',
                        '#28a745',
                        '#ffc107',
                        '#dc3545',
                        '#17a2b8'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Back to Top
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $('.back-to-top').fadeIn();
            } else {
                $('.back-to-top').fadeOut();
            }
        });
        
        $('.back-to-top').click(function(e) {
            e.preventDefault();
            $('html, body').animate({scrollTop: 0}, 300);
        });
    </script>
    
</body>
</html>