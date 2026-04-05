<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: auth/login.php");
    exit();
}

$username = $_SESSION['username'];

// Koneksi database
require_once 'config/koneksi.php';

// Ambil data buku
$query_buku = "SELECT * FROM buku ORDER BY judul ASC";
$result_buku = mysqli_query($conn, $query_buku);
$total_buku = mysqli_num_rows($result_buku);

// Ambil data peminjaman user
$query_pinjam = "SELECT p.*, b.judul, b.penulis 
                 FROM peminjaman p 
                 JOIN buku b ON p.id_buku = b.id_buku 
                 WHERE p.username = '$username' AND p.status = 'dipinjam'
                 ORDER BY p.tanggal_pinjam DESC";
$result_pinjam = mysqli_query($conn, $query_pinjam);
$total_pinjam = mysqli_num_rows($result_pinjam);

// Hitung buku tersedia
$query_tersedia = "SELECT COUNT(*) as total FROM buku WHERE status = 'tersedia'";
$result_tersedia = mysqli_query($conn, $query_tersedia);
$data_tersedia = mysqli_fetch_assoc($result_tersedia);
$total_tersedia = $data_tersedia['total'];

// Hitung buku dipinjam
$query_dipinjam = "SELECT COUNT(*) as total FROM buku WHERE status = 'dipinjam'";
$result_dipinjam = mysqli_query($conn, $query_dipinjam);
$data_dipinjam = mysqli_fetch_assoc($result_dipinjam);
$total_dipinjam = $data_dipinjam['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Perpus</title>

    <!-- Favicon -->
<link rel="icon" type="image/png" href="assets/images/logo-icon.png">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Perfect Scrollbar CSS -->
    <link rel="stylesheet" href="assets/css/perfect-scrollbar.css">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Wrapper -->
    <div class="wrapper">
        
        <!-- Sidebar -->
        <div class="sidebar-wrapper" data-simplebar="init">
            <div class="sidebar-header">
                <div>
                    <h4 class="logo-text"><i class="bi bi-book-half me-2"></i></h4>
                </div>
                <div>
                    <h4 class="logo-text">E-Perpus</h4>
                </div>
                <div class="toggle-icon ms-auto">
                    <i class="bi bi-list"></i>
                </div>
            </div>
            
            <!-- Navigation -->
            <ul class="metismenu" id="menu">
                <li class="menu-label">Main Menu</li>
                <li>
                    <a href="dashboard.php">
                        <div class="parent-icon"><i class="bi bi-house-door"></i></div>
                        <div class="menu-title">Dashboard</div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php" data-bs-toggle="modal" data-bs-target="#pinjamModal">
                        <div class="parent-icon"><i class="bi bi-book"></i></div>
                        <div class="menu-title">Pinjam Buku</div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php" data-bs-toggle="modal" data-bs-target="#kembaliModal">
                        <div class="parent-icon"><i class="bi bi-arrow-return-left"></i></div>
                        <div class="menu-title">Kembalikan Buku</div>
                    </a>
                </li>
                <li class="menu-label">Informasi</li>
                <li>
                    <a href="koleksi.php">
                        <div class="parent-icon"><i class="bi bi-collection"></i></div>
                        <div class="menu-title">Koleksi Buku</div>
                    </a>
                </li>
                <li>
                    <a href="riwayat.php">
                        <div class="parent-icon"><i class="bi bi-clock-history"></i></div>
                        <div class="menu-title">Riwayat Peminjaman</div>
                    </a>
                </li>
                <li class="menu-label">Akun</li>
                <li>
                    <a href="auth/logout.php">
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
                        <input class="form-control" type="text" placeholder="Cari buku...">
                        <span class="position-absolute top-50 translate-middle-y search-icon ms-3">
                            <i class="bi bi-search"></i>
                        </span>
                        <span class="position-absolute top-50 translate-middle-y search-close-icon me-3">
                            <i class="bi bi-x"></i>
                        </span>
                    </div>
                </div>
                
                <div class="top-navbar-right ms-auto">
                    <ul class="navbar-nav align-items-center flex-row">        
                        <li class="nav-item dropdown dropdown-user-setting">
                            <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                                <div class="d-flex align-items-center">
                                    <img src="assets/images/avatars/avatar-1.png" class="user-img" alt="user avatar">
                                    <div class="user-info d-none d-sm-block ms-2">
                                        <p class="user-name mb-0"><?php echo htmlspecialchars($username); ?></p>
                                        <p class="dropdown-user-designation mb-0">Member</p>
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
                                <a class="dropdown-item" href="auth/logout.php">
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
            
            <!-- Welcome Banner -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card radius-10 bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle fs-1 me-3"></i>
                                <div>
                                    <h4 class="mb-1 text-white">Selamat datang, <?php echo htmlspecialchars($username); ?>!</h4>
                                    <p class="mb-0 opacity-75">Silakan pilih buku yang ingin Anda pinjam</p>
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
                                <div class="widget-icon-large bg-warning text-white me-3">
                                    <i class="bi bi-bookmark-check"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total_pinjam; ?></h5>
                                    <p class="mb-0 text-secondary">Dipinjam</p>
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
                                    <i class="bi bi-check-circle"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total_tersedia; ?></h5>
                                    <p class="mb-0 text-secondary">Tersedia</p>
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
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total_dipinjam; ?></h5>
                                    <p class="mb-0 text-secondary">Sedang Dipinjam</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Daftar Buku Section -->
            <div class="card radius-10 mb-4">
                <div class="card-header bg-transparent py-3">
                    <div class="d-flex align-items-center">
                        <div class="widget-icon me-2"><i class="bi bi-collection"></i></div>
                        <h5 class="mb-0">Daftar Buku</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Buku</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                mysqli_data_seek($result_buku, 0);
                                while($buku = mysqli_fetch_assoc($result_buku)): 
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($buku['kode_buku']); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="product-box me-2">
                                                <i class="bi bi-book"></i>
                                            </div>
                                            <div class="product-title"><?php echo htmlspecialchars($buku['judul']); ?></div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                                    <td><?php echo htmlspecialchars($buku['kategori']); ?></td>
                                    <td>
                                        <?php if($buku['status'] == 'tersedia'): ?>
                                            <span class="badge bg-success text-white">
                                                <i class="bi bi-check-circle me-1"></i> Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white">
                                                <i class="bi bi-x-circle me-1"></i> Dipinjam
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($buku['status'] == 'tersedia'): ?>
                                            <button class="btn btn-sm btn-primary" onclick="pinjamBuku(<?php echo $buku['id_buku']; ?>)">
                                                <i class="bi bi-book"></i> Pinjam
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                <i class="bi bi-ban"></i> Tidak Tersedia
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Peminjaman Aktif Section -->
            <?php if(mysqli_num_rows($result_pinjam) > 0): ?>
            <div class="card radius-10">
                <div class="card-header bg-transparent py-3">
                    <div class="d-flex align-items-center">
                        <div class="widget-icon me-2"><i class="bi bi-bookmark"></i></div>
                        <h5 class="mb-0">Peminjaman Aktif</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Judul Buku</th>
                                    <th>Penulis</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Sisa Waktu</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no_pinjam = 1;
                                mysqli_data_seek($result_pinjam, 0);
                                while($pinjam = mysqli_fetch_assoc($result_pinjam)):
                                    $tgl_kembali = new DateTime($pinjam['tanggal_kembali']);
                                    $hari_ini = new DateTime();
                                    $sisa = $hari_ini->diff($tgl_kembali);
                                    $sisa_hari = $sisa->days;
                                    if($hari_ini > $tgl_kembali) {
                                        $status_waktu = 'terlambat';
                                        $sisa_hari = -$sisa_hari;
                                    } else {
                                        $status_waktu = 'aman';
                                    }
                                ?>
                                <tr>
                                    <td><?php echo $no_pinjam++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="product-box me-2">
                                                <i class="bi bi-book"></i>
                                            </div>
                                            <div class="product-title"><?php echo htmlspecialchars($pinjam['judul']); ?></div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($pinjam['penulis']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($pinjam['tanggal_kembali'])); ?></td>
                                    <td>
                                        <?php if($status_waktu == 'aman'): ?>
                                            <span class="badge bg-success text-white">
                                                <i class="bi bi-clock me-1"></i> <?php echo $sisa_hari; ?> hari
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white">
                                                <i class="bi bi-exclamation-triangle me-1"></i> Terlambat <?php echo abs($sisa_hari); ?> hari
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-success" onclick="kembalikanBuku(<?php echo $pinjam['id_peminjaman']; ?>)">
                                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
        </div>
        
        <!-- Footer -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 text-center">
                        <span>E-Perpus - Perpustakaan Digital</span>
                    </div>
                </div>
            </div>
        </footer>
        
    </div>
    
    <!-- Modal Pinjam -->
     <?php include 'modal/pinjam.php'; ?>

    
    <!-- Modal Kembali -->
    <?php include 'modal/kembali.php'; ?>
    
    <!-- Overlay -->
    <div class="overlay nav-toggle-icon d-xl-none"></div>
    
    <!-- Back to Top -->
    <a href="#" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>
    
    <!-- JavaScript -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/perfect-scrollbar.js"></script>
    <script src="assets/js/metismenu.js"></script>
    <script src="assets/js/main.js"></script>
    
    <script>
        // Sidebar Toggle
        $('.toggle-icon, .mobile-toggle-icon').on('click', function() {
            $('.wrapper').toggleClass('toggled');
        });
        
        // Overlay Click
        $('.overlay').on('click', function() {
            $('.wrapper').removeClass('toggled');
        });
        
        // Search Toggle
        $('.search-icon').on('click', function() {
            $('.searchbar').addClass('full-searchbar');
            $('.searchbar .form-control').focus();
        });
        
        $('.search-close-icon').on('click', function() {
            $('.searchbar').removeClass('full-searchbar');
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
        
        // Pinjam Buku
        function pinjamBuku(id) {
            if(confirm('Apakah Anda yakin ingin meminjam buku ini?')) {
                window.location.href = 'proses/pinjam.php?id_buku=' + id;
            }
        }
        
        // Kembalikan Buku
        function kembalikanBuku(id) {
            if(confirm('Apakah Anda yakin ingin mengembalikan buku ini?')) {
                window.location.href = 'proses/kembali.php?id_peminjaman=' + id;
            }
        }
    </script>
    
</body>
</html>