<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

// Handle Delete User
if(isset($_GET['delete'])) {
    $username = $_GET['delete'];
    $query_delete = "DELETE FROM users WHERE username = '$username' AND role = 'member'";
    mysqli_query($conn, $query_delete);
    header("Location: users.php?msg=deleted");
    exit();
}

// Ambil data users
$query_users = "SELECT * FROM users WHERE role = 'member' ORDER BY created_at DESC";
$result_users = mysqli_query($conn, $query_users);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - E-Perpus</title>
    
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="../assets/css/perfect-scrollbar.css">
    
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="wrapper">
        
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
                    <a href="dashboard.php">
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
                    <a href="users.php" class="mm-active">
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
        
        <header class="top-header">
            <nav class="navbar">
                <div class="mobile-toggle-icon d-xl-none">
                    <i class="bi bi-list"></i>
                </div>
                
                <div class="searchbar flex-grow-1">
                    <div class="position-relative">
                        <input class="form-control" type="text" id="searchInput" placeholder="Cari user...">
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
        
        <div class="page-content">
            
            <div class="page-breadcrumb d-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Manajemen</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Users</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <?php if(isset($_GET['msg'])): ?>
                <?php if($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> User berhasil dihapus
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="card radius-10 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="widget-icon-large bg-success text-white me-3">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">Manajemen User</h4>
                                <p class="mb-0 text-secondary">Kelola data anggota perpustakaan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card radius-10">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="userTable">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($user = mysqli_fetch_assoc($result_users)): 
                                    // Membuat ID aman untuk modal (jaga-jaga jika ada karakter aneh di username)
                                    $modal_id = preg_replace('/[^a-zA-Z0-9]/', '', $user['username']);
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="widget-icon bg-light text-success rounded-circle me-2" style="width: 35px; height: 35px;">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($user['username']); ?></h6>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['nama_lengkap']); ?></td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <i class="bi bi-person-badge me-1"></i> <?php echo ucfirst(htmlspecialchars($user['role'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#detailUserModal_<?php echo $modal_id; ?>">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapusUserModal_<?php echo $modal_id; ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="detailUserModal_<?php echo $modal_id; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-primary text-white border-0">
                                                <h5 class="modal-title text-white d-flex align-items-center">
                                                    <span class="widget-icon me-2 bg-white text-primary rounded-circle">
                                                        <i class="bi bi-person-lines-fill fs-5"></i>
                                                    </span>
                                                    Detail Anggota
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="text-center mb-4">
                                                    <img src="../assets/images/avatars/avatar-default.png" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['nama_lengkap']); ?>&background=random'" alt="User Profile" class="rounded-circle shadow-sm" width="100" height="100">
                                                    <h5 class="mt-3 mb-1"><?php echo htmlspecialchars($user['nama_lengkap']); ?></h5>
                                                    <p class="text-secondary mb-0">@<?php echo htmlspecialchars($user['username']); ?></p>
                                                </div>
                                                
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                        <span class="fw-semibold text-secondary"><i class="bi bi-person-badge me-2"></i> Role</span>
                                                        <span class="badge bg-info text-dark"><?php echo ucfirst(htmlspecialchars($user['role'])); ?></span>
                                                    </li>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                        <span class="fw-semibold text-secondary"><i class="bi bi-calendar-check me-2"></i> Terdaftar Pada</span>
                                                        <span><?php echo isset($user['created_at']) ? date('d M Y, H:i', strtotime($user['created_at'])) : '-'; ?></span>
                                                    </li>
                                                    </ul>
                                            </div>
                                            <div class="modal-footer border-top bg-light">
                                                <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="hapusUserModal_<?php echo $modal_id; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-danger text-white border-0">
                                                <h5 class="modal-title text-white d-flex align-items-center">
                                                    <span class="widget-icon me-2 bg-white text-danger rounded-circle">
                                                        <i class="bi bi-exclamation-triangle fs-5"></i>
                                                    </span>
                                                    Konfirmasi Hapus
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4 text-center">
                                                <div class="mb-3">
                                                    <i class="bi bi-person-x text-danger" style="font-size: 3rem;"></i>
                                                </div>
                                                <p class="mb-1 fs-5">Apakah Anda yakin ingin menghapus anggota ini?</p>
                                                <p class="fw-bold mb-3 fs-5 text-dark"><?php echo htmlspecialchars($user['nama_lengkap']); ?> (@<?php echo htmlspecialchars($user['username']); ?>)</p>
                                                <div class="alert alert-warning py-2 mb-0 text-start">
                                                    <small><i class="bi bi-info-circle me-1"></i> <strong>Perhatian:</strong> Data riwayat peminjaman user ini mungkin akan ikut terhapus atau bermasalah jika dihapus secara paksa.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top justify-content-center">
                                                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                                                    <i class="bi bi-x me-1"></i> Batal
                                                </button>
                                                <a href="users.php?delete=<?php echo urlencode($user['username']); ?>" class="btn btn-danger px-4">
                                                    <i class="bi bi-trash me-1"></i> Ya, Hapus Anggota
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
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
    
    <div class="overlay nav-toggle-icon d-xl-none"></div>
    
    <a href="#" class="back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>
    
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
            $('#userTable tbody tr').each(function() {
                // Penyesuaian index kolom agar akurat
                var username = $(this).find('td:eq(1)').text().toLowerCase();
                var nama = $(this).find('td:eq(2)').text().toLowerCase();
                var role = $(this).find('td:eq(3)').text().toLowerCase();
                
                if(username.includes(search) || nama.includes(search) || role.includes(search)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        
        // Fungsi JS lama dihapus karena sudah diganti fitur modal Bootstrap!
        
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