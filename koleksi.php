<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: auth/login.php");
    exit();
}

$username = $_SESSION['username'];

require_once 'config/koneksi.php';

// Ambil semua buku
$query_buku = "SELECT * FROM buku ORDER BY judul ASC";
$result_buku = mysqli_query($conn, $query_buku);
$total_buku = mysqli_num_rows($result_buku);

// Ambil kategori unik
$query_kategori = "SELECT DISTINCT kategori FROM buku ORDER BY kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

// Hitung statistik per kategori
$kategori_stats = [];
$query_stats = "SELECT kategori, COUNT(*) as jumlah FROM buku GROUP BY kategori";
$result_stats = mysqli_query($conn, $query_stats);
while($stat = mysqli_fetch_assoc($result_stats)) {
    $kategori_stats[$stat['kategori']] = $stat['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - E-Perpus</title>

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
    
    <style>
        /* CSS minimal untuk mengatur gambar */
        .product-box {
            width: 100%;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .product-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .card {
            transition: all 0.2s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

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
                        <input class="form-control" type="text" id="searchInput" placeholder="Cari judul atau penulis...">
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
            
            <!-- Breadcrumb -->
            <div class="page-breadcrumb d-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Koleksi</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Koleksi Buku</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <!-- Stats Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card radius-10 bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-white text-primary me-3">
                                    <i class="bi bi-collection"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1 text-white">Total Koleksi: <?php echo $total_buku; ?> Buku</h4>
                                    <p class="mb-0 opacity-75">Tersedia dalam berbagai kategori</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filter Cards -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <select class="form-select" id="kategoriFilter">
                                        <option value="all">Semua Kategori</option>
                                        <?php 
                                        mysqli_data_seek($result_kategori, 0);
                                        while($kategori = mysqli_fetch_assoc($result_kategori)): 
                                        ?>
                                        <option value="<?php echo htmlspecialchars($kategori['kategori']); ?>">
                                            <?php echo htmlspecialchars($kategori['kategori']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="statusFilter">
                                        <option value="all">Semua Status</option>
                                        <option value="tersedia">Tersedia</option>
                                        <option value="dipinjam">Dipinjam</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-primary w-100" onclick="filterBuku()">
                                        <i class="bi bi-funnel me-1"></i> Terapkan Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-secondary">Buku Tersedia</span>
                                    <h4 class="mb-0">
                                        <?php 
                                        $query_tersedia = "SELECT COUNT(*) as total FROM buku WHERE status = 'tersedia'";
                                        $result_tersedia = mysqli_query($conn, $query_tersedia);
                                        $tersedia = mysqli_fetch_assoc($result_tersedia)['total'];
                                        echo $tersedia;
                                        ?>
                                    </h4>
                                </div>
                                <div class="widget-icon-large bg-success text-white">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kategori Chips -->
            <div class="card radius-10 mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach($kategori_stats as $kategori => $jumlah): ?>
                        <span class="badge bg-light text-dark p-2" style="cursor: pointer;" onclick="filterByKategori('<?php echo htmlspecialchars($kategori); ?>')">
                            <i class="bi bi-tag me-1"></i>
                            <?php echo htmlspecialchars($kategori); ?> (<?php echo $jumlah; ?>)
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Buku Grid dengan Gambar -->
            <div class="row" id="bukuGrid">
                <?php 
                mysqli_data_seek($result_buku, 0);
                while($buku = mysqli_fetch_assoc($result_buku)): 
                    $gambar_path = "assets/img/buku/" . $buku['id_buku'] . ".jpg";
                    if(file_exists($gambar_path)) {
                        $gambar = $gambar_path;
                    } else {
                        $gambar = "assets/images/gallery/01.jpg";
                    }
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4 buku-item" 
                     data-kategori="<?php echo htmlspecialchars($buku['kategori']); ?>"
                     data-status="<?php echo $buku['status']; ?>"
                     data-judul="<?php echo htmlspecialchars(strtolower($buku['judul'])); ?>"
                     data-penulis="<?php echo htmlspecialchars(strtolower($buku['penulis'])); ?>">
                    
                    <div class="card radius-15 h-100">
                        <div class="card-body p-3">
                            <!-- Status Badge -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-upc-scan me-1"></i>
                                    <?php echo htmlspecialchars($buku['kode_buku']); ?>
                                </span>
                                <?php if($buku['status'] == 'tersedia'): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle me-1"></i> Dipinjam
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Gambar Buku -->
                            <div class="product-box mb-3">
                                <img src="<?php echo $gambar; ?>" alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                            </div>
                            
                            <!-- Book Info -->
                            <h6 class="fw-bold text-center mb-1"><?php echo htmlspecialchars($buku['judul']); ?></h6>
                            <p class="text-secondary small text-center mb-2"><?php echo htmlspecialchars($buku['penulis']); ?></p>
                            
                            <!-- Category and Year -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-tag me-1"></i>
                                    <?php echo htmlspecialchars($buku['kategori']); ?>
                                </span>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-calendar me-1"></i>
                                    <?php echo date('Y', strtotime($buku['tahun_terbit'])); ?>
                                </span>
                            </div>
                            
                            <!-- Action Button -->
                            <?php if($buku['status'] == 'tersedia'): ?>
                                <button class="btn btn-primary w-100" onclick="pinjamBuku(<?php echo $buku['id_buku']; ?>)">
                                    <i class="bi bi-book me-1"></i> Pinjam Buku
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100" disabled>
                                    <i class="bi bi-ban me-1"></i> Tidak Tersedia
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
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
        
        // Filter Function
        function filterBuku() {
            var kategori = $('#kategoriFilter').val();
            var status = $('#statusFilter').val();
            var search = $('#searchInput').val().toLowerCase();
            
            $('.buku-item').each(function() {
                var show = true;
                var item = $(this);
                
                // Filter kategori
                if(kategori != 'all' && item.data('kategori') != kategori) {
                    show = false;
                }
                
                // Filter status
                if(status != 'all' && item.data('status') != status) {
                    show = false;
                }
                
                // Filter search
                if(search) {
                    var judul = item.data('judul');
                    var penulis = item.data('penulis');
                    if(!judul.includes(search) && !penulis.includes(search)) {
                        show = false;
                    }
                }
                
                item.toggle(show);
            });
            
            // Tampilkan pesan jika tidak ada hasil
            var visibleItems = $('.buku-item:visible').length;
            if(visibleItems === 0) {
                if($('#noResultMessage').length === 0) {
                    $('#bukuGrid').append('<div id="noResultMessage" class="col-12 text-center py-5"><i class="bi bi-search fs-1 d-block text-secondary mb-2"></i><span class="text-secondary">Tidak ada buku yang ditemukan</span></div>');
                }
            } else {
                $('#noResultMessage').remove();
            }
        }
        
        function filterByKategori(kategori) {
            $('#kategoriFilter').val(kategori);
            filterBuku();
        }
        
        // Search on keyup
        $('#searchInput').on('keyup', function() {
            filterBuku();
        });
        
        $('#kategoriFilter, #statusFilter').on('change', function() {
            filterBuku();
        });
        
        function pinjamBuku(id) {
            if(confirm('Apakah Anda yakin ingin meminjam buku ini?')) {
                window.location.href = 'proses/pinjam.php?id_buku=' + id;
            }
        }
        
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