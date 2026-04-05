<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

$username = $_SESSION['username'];

// Ambil data admin
$query_admin = "SELECT * FROM users WHERE username = '$username'";
$result_admin = mysqli_query($conn, $query_admin);
$admin = mysqli_fetch_assoc($result_admin);

// Statistik untuk admin
$query_total_buku = "SELECT COUNT(*) as total FROM buku";
$result_total_buku = mysqli_query($conn, $query_total_buku);
$total_buku = mysqli_fetch_assoc($result_total_buku)['total'];

$query_total_user = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$result_total_user = mysqli_query($conn, $query_total_user);
$total_user = mysqli_fetch_assoc($result_total_user)['total'];

$query_total_peminjaman = "SELECT COUNT(*) as total FROM peminjaman";
$result_total_peminjaman = mysqli_query($conn, $query_total_peminjaman);
$total_peminjaman = mysqli_fetch_assoc($result_total_peminjaman)['total'];

$query_peminjaman_aktif = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'";
$result_peminjaman_aktif = mysqli_query($conn, $query_peminjaman_aktif);
$peminjaman_aktif = mysqli_fetch_assoc($result_peminjaman_aktif)['total'];

// Handle update profile
if(isset($_POST['update'])) {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    
    $query_update = "UPDATE users SET 
                     nama_lengkap = '$nama_lengkap',
                     WHERE username = '$username'";
    
    if(mysqli_query($conn, $query_update)) {
        $success = "Profile berhasil diperbarui";
        // Refresh data
        $result_admin = mysqli_query($conn, $query_admin);
        $admin = mysqli_fetch_assoc($result_admin);
    } else {
        $error = "Gagal memperbarui profile";
    }
}

// Handle change password
if(isset($_POST['change_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    if(password_verify($password_lama, $admin['password'])) {
        if($password_baru == $konfirmasi_password) {
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $query_password = "UPDATE users SET password = '$password_hash' WHERE username = '$username'";
            if(mysqli_query($conn, $query_password)) {
                $password_success = "Password berhasil diubah";
            } else {
                $password_error = "Gagal mengubah password";
            }
        } else {
            $password_error = "Konfirmasi password tidak cocok";
        }
    } else {
        $password_error = "Password lama salah";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Admin - E-Perpus</title>
    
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
                <div class="breadcrumb-title pe-3">Profile</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Profile Admin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <!-- Alert Messages -->
            <?php if(isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Profile Header Card -->
            <div class="card radius-10 mb-4 bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="widget-icon-large bg-white text-primary me-3">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 text-white">Profile Administrator</h4>
                            <p class="mb-0 opacity-75">@<?php echo htmlspecialchars($username); ?></p>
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
                                    <h5 class="mb-0"><?php echo $total_peminjaman; ?></h5>
                                    <p class="mb-0 text-secondary">Total Transaksi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-info text-white me-3">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $peminjaman_aktif; ?></h5>
                                    <p class="mb-0 text-secondary">Peminjaman Aktif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Edit Profile Form -->
                <div class="col-xl-6">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-pencil-square"></i></div>
                                <h5 class="mb-0">Edit Profile</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-person me-1 text-primary"></i>
                                        Username
                                    </label>
                                    <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($admin['username']); ?>" readonly disabled>
                                    <small class="text-secondary">Username tidak dapat diubah</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-card-text me-1 text-primary"></i>
                                        Nama Lengkap
                                    </label>
                                    <input type="text" class="form-control" name="nama_lengkap" value="<?php echo htmlspecialchars($admin['nama_lengkap']); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-shield me-1 text-primary"></i>
                                        Role
                                    </label>
                                    <input type="text" class="form-control bg-light" value="Administrator" readonly disabled>
                                </div>
                                
                                <button type="submit" name="update" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Change Password Form -->
                <div class="col-xl-6">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-shield-lock"></i></div>
                                <h5 class="mb-0">Ubah Password</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if(isset($password_success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i> <?php echo $password_success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(isset($password_error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i> <?php echo $password_error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-lock me-1 text-primary"></i>
                                        Password Lama
                                    </label>
                                    <input type="password" class="form-control" name="password_lama" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-lock me-1 text-primary"></i>
                                        Password Baru
                                    </label>
                                    <input type="password" class="form-control" name="password_baru" required>
                                    <small class="text-secondary">Minimal 6 karakter</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="bi bi-lock me-1 text-primary"></i>
                                        Konfirmasi Password Baru
                                    </label>
                                    <input type="password" class="form-control" name="konfirmasi_password" required>
                                </div>
                                
                                <button type="submit" name="change_password" class="btn btn-warning">
                                    <i class="bi bi-arrow-repeat me-1"></i> Ubah Password
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Account Info Card -->
                    <div class="card radius-10 mt-4">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-info-circle"></i></div>
                                <h5 class="mb-0">Informasi Akun</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Tanggal Bergabung:</span>
                                <span class="fw-semibold"><?php echo date('d F Y', strtotime($admin['created_at'])); ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Status Akun:</span>
                                <span class="badge bg-success">Aktif</span>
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
    
    <script>
        // Sidebar Toggle
        $('.toggle-icon, .mobile-toggle-icon').on('click', function() {
            $('.wrapper').toggleClass('toggled');
        });
        
        // Overlay Click
        $('.overlay').on('click', function() {
            $('.wrapper').removeClass('toggled');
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