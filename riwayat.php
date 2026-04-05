<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: auth/login.php");
    exit();
}

$username = $_SESSION['username'];

require_once 'config/koneksi.php';

// Ambil semua riwayat peminjaman user
$query_riwayat = "SELECT p.*, b.judul, b.penulis, b.kategori, b.kode_buku 
                  FROM peminjaman p 
                  JOIN buku b ON p.id_buku = b.id_buku 
                  WHERE p.username = '$username' 
                  ORDER BY p.tanggal_pinjam DESC";
$result_riwayat = mysqli_query($conn, $query_riwayat);
$total_riwayat = mysqli_num_rows($result_riwayat);

// Hitung statistik
$query_dipinjam = "SELECT COUNT(*) as total FROM peminjaman WHERE username = '$username' AND status = 'dipinjam'";
$result_dipinjam = mysqli_query($conn, $query_dipinjam);
$dipinjam = mysqli_fetch_assoc($result_dipinjam)['total'];

$query_selesai = "SELECT COUNT(*) as total FROM peminjaman WHERE username = '$username' AND status = 'kembali'";
$result_selesai = mysqli_query($conn, $query_selesai);
$selesai = mysqli_fetch_assoc($result_selesai)['total'];

$query_terlambat = "SELECT COUNT(*) as total FROM peminjaman 
                    WHERE username = '$username' AND status = 'dipinjam' 
                    AND tanggal_kembali < CURDATE()";
$result_terlambat = mysqli_query($conn, $query_terlambat);
$terlambat = mysqli_fetch_assoc($result_terlambat)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - E-Perpus</title>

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
                        <input class="form-control" type="text" placeholder="Cari riwayat...">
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
                <div class="breadcrumb-title pe-3">Riwayat</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Riwayat Peminjaman</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-primary text-white me-3">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total_riwayat; ?></h5>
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
                                <div class="widget-icon-large bg-warning text-white me-3">
                                    <i class="bi bi-bookmark"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $dipinjam; ?></h5>
                                    <p class="mb-0 text-secondary">Sedang Dipinjam</p>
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
                                    <h5 class="mb-0"><?php echo $selesai; ?></h5>
                                    <p class="mb-0 text-secondary">Selesai</p>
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
            
            <!-- Filter Card -->
            <div class="card radius-10 mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select class="form-select" id="filterStatus">
                                <option value="all">Semua Status</option>
                                <option value="dipinjam">Sedang Dipinjam</option>
                                <option value="kembali">Selesai</option>
                                <option value="terlambat">Terlambat</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="searchRiwayat" placeholder="Cari judul buku...">
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control" id="filterTanggal">
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" onclick="filterTable()">
                                <i class="bi bi-filter me-1"></i> Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Riwayat Table -->
            <div class="card radius-10">
                <div class="card-header bg-transparent py-3">
                    <div class="d-flex align-items-center">
                        <div class="widget-icon me-2"><i class="bi bi-clock-history"></i></div>
                        <h5 class="mb-0">Riwayat Peminjaman</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="riwayatTable">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Buku</th>
                                    <th>Judul Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Tanggal Pengembalian</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if($total_riwayat > 0):
                                    $no = 1;
                                    while($row = mysqli_fetch_assoc($result_riwayat)):
                                        $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                        $hari_ini = new DateTime();
                                        
                                        if($row['status'] == 'kembali'):
                                            $status_badge = 'bg-success';
                                            $status_icon = 'bi-check-circle';
                                            $status_text = 'Selesai';
                                        elseif($row['status'] == 'dipinjam' && $hari_ini > $tgl_kembali):
                                            $status_badge = 'bg-danger';
                                            $status_icon = 'bi-exclamation-triangle';
                                            $status_text = 'Terlambat';
                                        else:
                                            $status_badge = 'bg-warning text-dark';
                                            $status_icon = 'bi-clock';
                                            $status_text = 'Dipinjam';
                                        endif;
                                        
                                        // Hitung denda (Rp 1000 per hari)
                                        $denda = 0;
                                        if($row['status'] == 'kembali' && $row['tanggal_pengembalian'] > $row['tanggal_kembali']):
                                            $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                            $tgl_pengembalian = new DateTime($row['tanggal_pengembalian']);
                                            $selisih = $tgl_kembali->diff($tgl_pengembalian);
                                            $denda = $selisih->days * 1000;
                                        endif;
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['kode_buku']); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="product-box me-2">
                                                <i class="bi bi-book"></i>
                                            </div>
                                            <div>
                                                <div class="product-title"><?php echo htmlspecialchars($row['judul']); ?></div>
                                                <small class="text-secondary"><?php echo htmlspecialchars($row['penulis']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                                    <td>
                                        <?php 
                                        if($row['tanggal_pengembalian']):
                                            echo date('d/m/Y', strtotime($row['tanggal_pengembalian']));
                                        else:
                                            echo '-';
                                        endif;
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $status_badge; ?> text-white">
                                            <i class="bi <?php echo $status_icon; ?> me-1"></i>
                                            <?php echo $status_text; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($denda > 0): ?>
                                            <span class="text-danger fw-bold">Rp <?php echo number_format($denda, 0, ',', '.'); ?></span>
                                        <?php else: ?>
                                            <span class="text-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="bi bi-inbox fs-1 d-block text-secondary mb-2"></i>
                                        <span class="text-secondary">Belum ada riwayat peminjaman</span>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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
        function filterTable() {
            var status = $('#filterStatus').val();
            var search = $('#searchRiwayat').val().toLowerCase();
            var tanggal = $('#filterTanggal').val();
            
            $('#riwayatTable tbody tr').each(function() {
                var show = true;
                var row = $(this);
                
                // Filter status
                if(status != 'all') {
                    var statusText = row.find('td:eq(6) .badge').text().trim().toLowerCase();
                    if(status == 'terlambat' && !statusText.includes('terlambat')) show = false;
                    else if(status == 'dipinjam' && !statusText.includes('dipinjam')) show = false;
                    else if(status == 'kembali' && !statusText.includes('selesai')) show = false;
                }
                
                // Filter search
                if(search && show) {
                    var judul = row.find('td:eq(2)').text().toLowerCase();
                    if(!judul.includes(search)) show = false;
                }
                
                // Filter tanggal
                if(tanggal && show) {
                    var tglPinjam = row.find('td:eq(3)').text();
                    if(tglPinjam != formatDate(tanggal)) show = false;
                }
                
                row.toggle(show);
            });
        }
        
        function formatDate(date) {
            if(!date) return '';
            var d = new Date(date);
            var day = ('0' + d.getDate()).slice(-2);
            var month = ('0' + (d.getMonth() + 1)).slice(-2);
            var year = d.getFullYear();
            return day + '/' + month + '/' + year;
        }
        
        // Search on keyup
        $('#searchRiwayat').on('keyup', function() {
            filterTable();
        });
        
        $('#filterStatus, #filterTanggal').on('change', function() {
            filterTable();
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