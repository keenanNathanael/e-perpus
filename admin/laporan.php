<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

// Ambil data untuk laporan
$tahun_sekarang = date('Y');
$bulan_sekarang = date('m');

// Statistik tahunan
$query_tahunan = "SELECT MONTH(tanggal_pinjam) as bulan, COUNT(*) as total 
                  FROM peminjaman 
                  WHERE YEAR(tanggal_pinjam) = $tahun_sekarang 
                  GROUP BY MONTH(tanggal_pinjam)";
$result_tahunan = mysqli_query($conn, $query_tahunan);

$chart_bulan = [];
$chart_total = [];
for($i=1; $i<=12; $i++) {
    $chart_bulan[] = date('M', mktime(0,0,0,$i,1));
    $chart_total[] = 0;
}

while($row = mysqli_fetch_assoc($result_tahunan)) {
    $chart_total[$row['bulan']-1] = $row['total'];
}

// Buku paling sering dipinjam
$query_populer = "SELECT b.judul, b.penulis, COUNT(p.id_peminjaman) as total 
                  FROM peminjaman p 
                  JOIN buku b ON p.id_buku = b.id_buku 
                  GROUP BY p.id_buku 
                  ORDER BY total DESC 
                  LIMIT 5";
$result_populer = mysqli_query($conn, $query_populer);

// User paling aktif
$query_user_aktif = "SELECT u.nama_lengkap, u.username, COUNT(p.id_peminjaman) as total 
                     FROM peminjaman p 
                     JOIN users u ON p.username = u.username 
                     GROUP BY p.username 
                     ORDER BY total DESC 
                     LIMIT 5";
$result_user_aktif = mysqli_query($conn, $query_user_aktif);

// Statistik kategori - SIMPAN KE ARRAY dulu
$query_kategori = "SELECT b.kategori, COUNT(p.id_peminjaman) as total 
                   FROM peminjaman p 
                   JOIN buku b ON p.id_buku = b.id_buku 
                   GROUP BY b.kategori 
                   ORDER BY total DESC";
$result_kategori = mysqli_query($conn, $query_kategori);

$kategori_data = [];
while($row = mysqli_fetch_assoc($result_kategori)) {
    $kategori_data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - E-Perpus Admin</title>
    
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
                                        <p class="user-name mb-0"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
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
                <div class="breadcrumb-title pe-3">Laporan</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Laporan & Statistik</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <!-- Header Card -->
            <div class="card radius-10 mb-4 bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="widget-icon-large bg-white text-primary me-3">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 text-white">Laporan & Statistik Perpustakaan</h4>
                            <p class="mb-0 opacity-75">Tahun <?php echo $tahun_sekarang; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filter Card -->
            <div class="card radius-10 mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select class="form-select" id="tahunFilter">
                                <option value="<?php echo $tahun_sekarang; ?>"><?php echo $tahun_sekarang; ?></option>
                                <option value="<?php echo $tahun_sekarang-1; ?>"><?php echo $tahun_sekarang-1; ?></option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="bulanFilter">
                                <option value="all">Semua Bulan</option>
                                <option value="01">Januari</option>
                                <option value="02">Februari</option>
                                <option value="03">Maret</option>
                                <option value="04">April</option>
                                <option value="05">Mei</option>
                                <option value="06">Juni</option>
                                <option value="07">Juli</option>
                                <option value="08">Agustus</option>
                                <option value="09">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100" onclick="filterLaporan()">
                                <i class="bi bi-filter me-1"></i> Tampilkan
                            </button>
                        </div>
                        <div class="row mt-4">
    <div class="col-12">
        <div class="card radius-10">
            <div class="card-header bg-transparent py-3">
                <div class="d-flex align-items-center">
                    <div class="widget-icon me-2"><i class="bi bi-download"></i></div>
                    <h5 class="mb-0">Export Laporan</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <button onclick="exportLaporan('pdf')" class="btn btn-outline-danger w-100 py-3">
                            <i class="bi bi-file-pdf fs-3 d-block mb-2"></i>
                            <span>PDF</span>
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button onclick="exportLaporan('excel')" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-file-excel fs-3 d-block mb-2"></i>
                            <span>Excel</span>
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button onclick="exportLaporan('print')" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-printer fs-3 d-block mb-2"></i>
                            <span>Print</span>
                        </button>
                    </div>
                    <div class="col-md-3">
                        <a href="peminjaman.php" class="btn btn-outline-info w-100 py-3">
                            <i class="bi bi-table fs-3 d-block mb-2"></i>
                            <span>Detail Transaksi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
                    </div>
                </div>
            </div>
            
            <!-- Stat Cards -->
            <div class="row mb-4">
                <?php
                // Hitung total peminjaman tahun ini
                $query_total_tahun = "SELECT COUNT(*) as total FROM peminjaman WHERE YEAR(tanggal_pinjam) = $tahun_sekarang";
                $result_total_tahun = mysqli_query($conn, $query_total_tahun);
                $total_tahun = mysqli_fetch_assoc($result_total_tahun)['total'];
                
                // Hitung rata-rata per bulan
                $rata_rata = $total_tahun > 0 ? round($total_tahun / 12, 1) : 0;
                
                // Buku paling populer
                $query_terpopuler = "SELECT b.judul, COUNT(p.id_peminjaman) as total 
                                     FROM peminjaman p 
                                     JOIN buku b ON p.id_buku = b.id_buku 
                                     WHERE YEAR(p.tanggal_pinjam) = $tahun_sekarang 
                                     GROUP BY p.id_buku 
                                     ORDER BY total DESC LIMIT 1";
                $result_terpopuler = mysqli_query($conn, $query_terpopuler);
                $terpopuler = mysqli_fetch_assoc($result_terpopuler);
                ?>
                
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-primary text-white me-3">
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total_tahun; ?></h5>
                                    <p class="mb-0 text-secondary">Total Peminjaman</p>
                                    <small class="text-success">Tahun <?php echo $tahun_sekarang; ?></small>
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
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $rata_rata; ?></h5>
                                    <p class="mb-0 text-secondary">Rata-rata/Bulan</p>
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
                                    <i class="bi bi-trophy"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $terpopuler ? $terpopuler['total'] : 0; ?>x</h5>
                                    <p class="mb-0 text-secondary">Buku Terpopuler</p>
                                    <small class="text-truncate" style="max-width: 150px;"><?php echo $terpopuler ? $terpopuler['judul'] : '-'; ?></small>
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
                                    <?php
                                    $query_user_aktif_count = "SELECT COUNT(DISTINCT username) as total FROM peminjaman WHERE YEAR(tanggal_pinjam) = $tahun_sekarang";
                                    $result_user_aktif_count = mysqli_query($conn, $query_user_aktif_count);
                                    $user_aktif = mysqli_fetch_assoc($result_user_aktif_count)['total'];
                                    ?>
                                    <h5 class="mb-0"><?php echo $user_aktif; ?></h5>
                                    <p class="mb-0 text-secondary">User Aktif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Grafik Peminjaman -->
                <div class="col-xl-8">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-bar-chart"></i></div>
                                <h5 class="mb-0">Grafik Peminjaman <?php echo $tahun_sekarang; ?></h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="chartPeminjaman" style="max-height: 250px; width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Statistik Kategori -->
                <div class="col-xl-4">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-pie-chart"></i></div>
                                <h5 class="mb-0">Peminjaman per Kategori</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="chartKategori" style="max-height: 200px; width: 100%;"></canvas>
                            <div class="mt-3">
                                <?php foreach($kategori_data as $kat): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="bi bi-tag me-1"></i> <?php echo $kat['kategori']; ?></span>
                                    <span class="badge bg-primary"><?php echo $kat['total']; ?>x</span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <!-- Buku Populer -->
                <div class="col-xl-6">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-star"></i></div>
                                <h5 class="mb-0">5 Buku Paling Populer</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php 
                            mysqli_data_seek($result_populer, 0);
                            $no = 1;
                            while($populer = mysqli_fetch_assoc($result_populer)): 
                            ?>
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <span class="badge bg-primary me-3" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><?php echo $no++; ?></span>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($populer['judul']); ?></h6>
                                    <small class="text-secondary"><?php echo htmlspecialchars($populer['penulis']); ?></small>
                                </div>
                                <span class="fw-bold text-primary"><?php echo $populer['total']; ?>x</span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
                
                <!-- User Paling Aktif -->
                <div class="col-xl-6">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-people"></i></div>
                                <h5 class="mb-0">5 User Paling Aktif</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php 
                            $no = 1;
                            while($user = mysqli_fetch_assoc($result_user_aktif)): 
                            ?>
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <span class="badge bg-success me-3" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%;"><?php echo $no++; ?></span>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($user['nama_lengkap']); ?></h6>
                                    <small class="text-secondary">@<?php echo htmlspecialchars($user['username']); ?></small>
                                </div>
                                <span class="fw-bold text-success"><?php echo $user['total']; ?>x</span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Export Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card radius-10">
                        <div class="card-header bg-transparent py-3">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon me-2"><i class="bi bi-download"></i></div>
                                <h5 class="mb-0">Export Laporan</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <a href="cetak_laporan.php?type=pdf" class="btn btn-outline-danger w-100 py-3" target="_blank">
                                        <i class="bi bi-file-pdf fs-3 d-block mb-2"></i>
                                        <span>PDF</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="cetak_laporan.php?type=excel" class="btn btn-outline-success w-100 py-3">
                                        <i class="bi bi-file-excel fs-3 d-block mb-2"></i>
                                        <span>Excel</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="cetak_laporan.php?type=print" class="btn btn-outline-primary w-100 py-3" target="_blank">
                                        <i class="bi bi-printer fs-3 d-block mb-2"></i>
                                        <span>Print</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="peminjaman.php" class="btn btn-outline-info w-100 py-3">
                                        <i class="bi bi-table fs-3 d-block mb-2"></i>
                                        <span>Detail Transaksi</span>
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
        
        // Chart Peminjaman
        var ctx1 = document.getElementById('chartPeminjaman').getContext('2d');
        var chartPeminjaman = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_bulan); ?>,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: <?php echo json_encode($chart_total); ?>,
                    backgroundColor: 'rgba(52, 97, 255, 0.1)',
                    borderColor: '#3461ff',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        // Chart Kategori
        var ctx2 = document.getElementById('chartKategori').getContext('2d');
        var chartKategori = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($kategori_data, 'kategori')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($kategori_data, 'total')); ?>,
                    backgroundColor: [
                        '#3461ff',
                        '#28a745',
                        '#ffc107',
                        '#dc3545',
                        '#17a2b8',
                        '#6f42c1'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 10
                        }
                    }
                }
            }
        });
        
        function filterLaporan() {
            var tahun = $('#tahunFilter').val();
            var bulan = $('#bulanFilter').val();
            window.location.href = 'laporan.php?tahun=' + tahun + '&bulan=' + bulan;
        }
        
        function exportLaporan(type) {
    // Ambil nilai filter yang sedang dipilih
    var tahun = $('#tahunFilter').val();
    var bulan = $('#bulanFilter').val();
    
    // Buka file cetak di tab baru dengan membawa parameter
    window.open('cetak_laporan.php?type=' + type + '&tahun=' + tahun + '&bulan=' + bulan, '_blank');
}

// Fungsi tombol print di header juga bisa diarahkan ke sini
function cetakLaporan() {
    exportLaporan('print');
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