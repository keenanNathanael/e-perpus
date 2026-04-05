<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

// Handle proses kembali
if(isset($_GET['kembali'])) {
    $id_peminjaman = $_GET['kembali'];
    $tanggal_pengembalian = date('Y-m-d');
    
    // Update status peminjaman
    $query_update = "UPDATE peminjaman SET status = 'kembali', tanggal_pengembalian = '$tanggal_pengembalian' 
                     WHERE id_peminjaman = $id_peminjaman";
    mysqli_query($conn, $query_update);
    
    // Ambil id_buku dari peminjaman
    $query_buku = "SELECT id_buku FROM peminjaman WHERE id_peminjaman = $id_peminjaman";
    $result_buku = mysqli_query($conn, $query_buku);
    $data_buku = mysqli_fetch_assoc($result_buku);
    $id_buku = $data_buku['id_buku'];
    
    // Update status buku menjadi tersedia
    $query_buku_update = "UPDATE buku SET status = 'tersedia' WHERE id_buku = $id_buku";
    mysqli_query($conn, $query_buku_update);
    
    header("Location: peminjaman.php?msg=kembali");
    exit();
}

// Filter
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';
$filter_user = isset($_GET['user']) ? $_GET['user'] : '';
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';

$where = "WHERE 1=1";
if($filter_status != 'all') {
    $where .= " AND p.status = '$filter_status'";
}
if(!empty($filter_user)) {
    $where .= " AND p.username LIKE '%$filter_user%'";
}
if(!empty($filter_tanggal)) {
    $where .= " AND DATE(p.tanggal_pinjam) = '$filter_tanggal'";
}

// Ambil data peminjaman
$query_peminjaman = "SELECT p.*, b.judul, b.kode_buku, b.penulis, u.nama_lengkap 
                     FROM peminjaman p 
                     JOIN buku b ON p.id_buku = b.id_buku 
                     JOIN users u ON p.username = u.username 
                     $where 
                     ORDER BY p.tanggal_pinjam DESC";
$result_peminjaman = mysqli_query($conn, $query_peminjaman);

// Ambil daftar user untuk filter
$query_users = "SELECT username, nama_lengkap FROM users WHERE role = 'user' ORDER BY nama_lengkap";
$result_users = mysqli_query($conn, $query_users);

// Hitung statistik
$query_total = "SELECT COUNT(*) as total FROM peminjaman";
$result_total = mysqli_query($conn, $query_total);
$total = mysqli_fetch_assoc($result_total)['total'];

$query_dipinjam = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'dipinjam'";
$result_dipinjam = mysqli_query($conn, $query_dipinjam);
$dipinjam = mysqli_fetch_assoc($result_dipinjam)['total'];

$query_kembali = "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'kembali'";
$result_kembali = mysqli_query($conn, $query_kembali);
$kembali = mysqli_fetch_assoc($result_kembali)['total'];

$query_terlambat = "SELECT COUNT(*) as total FROM peminjaman 
                    WHERE status = 'dipinjam' AND tanggal_kembali < CURDATE()";
$result_terlambat = mysqli_query($conn, $query_terlambat);
$terlambat = mysqli_fetch_assoc($result_terlambat)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - E-Perpus Admin</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Perfect Scrollbar CSS -->
    <link rel="stylesheet" href="../assets/css/perfect-scrollbar.css">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .product-box {
            width: 40px;
            height: 40px;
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
        
        .filter-card {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
        }
    </style>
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
                        <input class="form-control" type="text" id="searchInput" placeholder="Cari peminjaman...">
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
                <div class="breadcrumb-title pe-3">Peminjaman</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Peminjaman</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <!-- Alert Messages -->
            <?php if(isset($_GET['msg'])): ?>
                <?php if($_GET['msg'] == 'kembali'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> Buku berhasil dikembalikan
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card radius-10">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="widget-icon-large bg-primary text-white me-3">
                                    <i class="bi bi-arrow-left-right"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $total; ?></h5>
                                    <p class="mb-0 text-secondary">Total Peminjaman</p>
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
                                    <i class="bi bi-clock"></i>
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
                                    <h5 class="mb-0"><?php echo $kembali; ?></h5>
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
                    <div class="d-flex align-items-center mb-3">
                        <div class="widget-icon me-2"><i class="bi bi-funnel"></i></div>
                        <h5 class="mb-0">Filter Peminjaman</h5>
                    </div>
                    
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-3">
                            <select class="form-select" name="status">
                                <option value="all" <?php echo ($filter_status=='all')?'selected':''; ?>>Semua Status</option>
                                <option value="dipinjam" <?php echo ($filter_status=='dipinjam')?'selected':''; ?>>Sedang Dipinjam</option>
                                <option value="kembali" <?php echo ($filter_status=='kembali')?'selected':''; ?>>Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="user">
                                <option value="">Semua User</option>
                                <?php while($user = mysqli_fetch_assoc($result_users)): ?>
                                <option value="<?php echo $user['username']; ?>" <?php echo ($filter_user==$user['username'])?'selected':''; ?>>
                                    <?php echo htmlspecialchars($user['nama_lengkap']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control" name="tanggal" value="<?php echo $filter_tanggal; ?>">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter me-1"></i> Terapkan Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Table Card -->
            <div class="card radius-10">
                <div class="card-header bg-transparent py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="widget-icon me-2"><i class="bi bi-list-check"></i></div>
                            <h5 class="mb-0">Daftar Peminjaman</h5>
                        </div>
                        <a href="laporan.php?cetak=peminjaman" class="btn btn-outline-primary" target="_blank">
                            <i class="bi bi-printer me-1"></i> Cetak
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="peminjamanTable">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Judul Buku</th>
                                    <th>Peminjam</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Tgl Pengembalian</th>
                                    <th>Status</th>
                                    <th>Denda</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if(mysqli_num_rows($result_peminjaman) > 0):
                                    $no = 1;
                                    while($row = mysqli_fetch_assoc($result_peminjaman)):
                                        $denda = 0;
                                        if($row['status'] == 'kembali' && $row['tanggal_pengembalian'] > $row['tanggal_kembali']) {
                                            $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                            $tgl_pengembalian = new DateTime($row['tanggal_pengembalian']);
                                            $selisih = $tgl_kembali->diff($tgl_pengembalian);
                                            $denda = $selisih->days * 1000;
                                        } elseif($row['status'] == 'dipinjam' && $row['tanggal_kembali'] < date('Y-m-d')) {
                                            $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                            $hari_ini = new DateTime();
                                            $selisih = $tgl_kembali->diff($hari_ini);
                                            $denda = $selisih->days * 1000;
                                        }
                                        
                                        // Status badge
                                        if($row['status'] == 'dipinjam') {
                                            if($row['tanggal_kembali'] < date('Y-m-d')) {
                                                $status_badge = 'bg-danger';
                                                $status_icon = 'bi-exclamation-triangle';
                                                $status_text = 'Terlambat';
                                            } else {
                                                $status_badge = 'bg-warning text-dark';
                                                $status_icon = 'bi-clock';
                                                $status_text = 'Dipinjam';
                                            }
                                        } else {
                                            $status_badge = 'bg-success';
                                            $status_icon = 'bi-check-circle';
                                            $status_text = 'Kembali';
                                        }
                                        
                                        // Cover buku
                                        $cover_path = "../assets/img/buku/" . $row['id_buku'] . ".jpg";
                                        $cover_exists = file_exists($cover_path);
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['kode_buku']); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="product-box me-2">
                                                <?php if($cover_exists): ?>
                                                    <img src="../assets/img/buku/<?php echo $row['id_buku']; ?>.jpg" alt="cover">
                                                <?php else: ?>
                                                    <i class="bi bi-book"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="product-title"><?php echo htmlspecialchars($row['judul']); ?></div>
                                                <small class="text-secondary"><?php echo htmlspecialchars($row['penulis']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                                            <small class="text-secondary">@<?php echo htmlspecialchars($row['username']); ?></small>
                                        </div>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                                    <td>
                                        <?php 
                                        if($row['tanggal_pengembalian']) {
                                            echo date('d/m/Y', strtotime($row['tanggal_pengembalian']));
                                        } else {
                                            echo '-';
                                        }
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
                                    <td>
                                        <?php if($row['status'] == 'dipinjam'): ?>
                                            <button class="btn btn-sm btn-success" onclick="kembalikan(<?php echo $row['id_peminjaman']; ?>)">
                                                <i class="bi bi-arrow-return-left"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-outline-info" onclick="detail(<?php echo $row['id_peminjaman']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="bi bi-inbox fs-1 d-block text-secondary mb-2"></i>
                                        <span class="text-secondary">Tidak ada data peminjaman</span>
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
                        <span>E-Perpus - Perpustakaan Digital v1.0</span>
                    </div>
                </div>
            </div>
        </footer>
        
    </div>
    
    <!-- Modal Detail Peminjaman -->
    <?php include '../modal/detail_peminjaman.php'; ?>
    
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
        
        // Search Function
        $('#searchInput').on('keyup', function() {
            var search = $(this).val().toLowerCase();
            $('#peminjamanTable tbody tr').each(function() {
                var judul = $(this).find('td:eq(2)').text().toLowerCase();
                var peminjam = $(this).find('td:eq(3)').text().toLowerCase();
                var kode = $(this).find('td:eq(1)').text().toLowerCase();
                
                if(judul.includes(search) || peminjam.includes(search) || kode.includes(search)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        
        function kembalikan(id) {
            if(confirm('Apakah Anda yakin buku ini sudah dikembalikan?')) {
                window.location.href = 'peminjaman.php?kembali=' + id;
            }
        }
        
        function detail(id) {
            // Ajax request untuk mengambil detail peminjaman
            $.ajax({
                url: 'detail_peminjaman.php',
                type: 'POST',
                data: {id: id},
                success: function(response) {
                    $('#detailContent').html(response);
                    var modal = new bootstrap.Modal(document.getElementById('detailModal'));
                    modal.show();
                }
            });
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