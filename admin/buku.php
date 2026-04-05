<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

// Handle Delete
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query_delete = "DELETE FROM buku WHERE id_buku = $id";
    mysqli_query($conn, $query_delete);
    header("Location: buku.php?msg=deleted");
    exit();
}

// Ambil data buku
$query_buku = "SELECT * FROM buku ORDER BY id_buku DESC";
$result_buku = mysqli_query($conn, $query_buku);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku - E-Perpus</title>
    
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
                    <a href="buku.php" class="mm-active">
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
        
        <header class="top-header">
            <nav class="navbar">
                <div class="mobile-toggle-icon d-xl-none">
                    <i class="bi bi-list"></i>
                </div>
                
                <div class="searchbar flex-grow-1">
                    <div class="position-relative">
                        <input class="form-control" type="text" id="searchInput" placeholder="Cari buku...">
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
                            <li class="breadcrumb-item active" aria-current="page">Buku</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <?php if(isset($_GET['msg'])): ?>
                <?php if($_GET['msg'] == 'added'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> Buku berhasil ditambahkan
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php elseif($_GET['msg'] == 'updated'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> Buku berhasil diperbarui
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php elseif($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> Buku berhasil dihapus
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="card radius-10 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="widget-icon-large bg-primary text-white me-3">
                                <i class="bi bi-book"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">Manajemen Buku</h4>
                                <p class="mb-0 text-secondary">Kelola koleksi buku perpustakaan</p>
                            </div>
                        </div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Buku
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card radius-10">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="bukuTable">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Kode Buku</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>Tahun</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($buku = mysqli_fetch_assoc($result_buku)): ?>
                                <tr>
                                    <td><?php echo $buku['id_buku']; ?></td>
                                    <td><?php echo htmlspecialchars($buku['kode_buku']); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="product-box me-2" style="width: 40px; height: 40px;">
                                                <i class="bi bi-book"></i>
                                            </div>
                                            <div class="product-title"><?php echo htmlspecialchars($buku['judul']); ?></div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                                    <td><?php echo htmlspecialchars($buku['kategori']); ?></td>
                                    <td><?php echo $buku['tahun_terbit']; ?></td>
                                    <td>
                                        <?php if($buku['status'] == 'tersedia'): ?>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i> Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle me-1"></i> Dipinjam
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editBukuModal_<?php echo $buku['id_buku']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapusBukuModal_<?php echo $buku['id_buku']; ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editBukuModal_<?php echo $buku['id_buku']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-primary text-white border-0">
                                                <h5 class="modal-title text-white d-flex align-items-center">
                                                    <span class="widget-icon me-2 bg-white text-primary rounded-circle">
                                                        <i class="bi bi-pencil fs-5"></i>
                                                    </span>
                                                    Edit Buku
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="../proses/edit_buku.php" method="POST" enctype="multipart/form-data">
                                                <div class="modal-body p-4">
                                                    <input type="hidden" name="id_buku" value="<?php echo $buku['id_buku']; ?>">
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-upc-scan me-1 text-primary"></i>
                                                                Kode Buku
                                                            </label>
                                                            <input type="text" class="form-control bg-light border-0" name="kode_buku" value="<?php echo htmlspecialchars($buku['kode_buku']); ?>" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-tag me-1 text-primary"></i>
                                                                Kategori
                                                            </label>
                                                            <select class="form-select bg-light border-0" name="kategori" required>
                                                                <option value="Fiksi" <?php echo ($buku['kategori'] == 'Fiksi') ? 'selected' : ''; ?>>Fiksi</option>
                                                                <option value="Non-Fiksi" <?php echo ($buku['kategori'] == 'Non-Fiksi') ? 'selected' : ''; ?>>Non-Fiksi</option>
                                                                <option value="Pendidikan" <?php echo ($buku['kategori'] == 'Pendidikan') ? 'selected' : ''; ?>>Pendidikan</option>
                                                                <option value="Teknologi" <?php echo ($buku['kategori'] == 'Teknologi') ? 'selected' : ''; ?>>Teknologi</option>
                                                                <option value="Agama" <?php echo ($buku['kategori'] == 'Agama') ? 'selected' : ''; ?>>Agama</option>
                                                                <option value="Sejarah" <?php echo ($buku['kategori'] == 'Sejarah') ? 'selected' : ''; ?>>Sejarah</option>
                                                                <option value="Biografi" <?php echo ($buku['kategori'] == 'Biografi') ? 'selected' : ''; ?>>Biografi</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">
                                                            <i class="bi bi-book me-1 text-primary"></i>
                                                            Judul Buku
                                                        </label>
                                                        <input type="text" class="form-control bg-light border-0" name="judul" value="<?php echo htmlspecialchars($buku['judul']); ?>" required>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-pencil me-1 text-primary"></i>
                                                                Penulis
                                                            </label>
                                                            <input type="text" class="form-control bg-light border-0" name="penulis" value="<?php echo htmlspecialchars($buku['penulis']); ?>" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">
                                                                <i class="bi bi-calendar me-1 text-primary"></i>
                                                                Tahun Terbit
                                                            </label>
                                                            <input type="number" class="form-control bg-light border-0" name="tahun_terbit" min="1900" max="2025" value="<?php echo $buku['tahun_terbit']; ?>" required>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">
                                                            <i class="bi bi-building me-1 text-primary"></i>
                                                            Penerbit
                                                        </label>
                                                        <input type="text" class="form-control bg-light border-0" name="penerbit" value="<?php echo isset($buku['penerbit']) ? htmlspecialchars($buku['penerbit']) : ''; ?>" required>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">
                                                            <i class="bi bi-image me-1 text-primary"></i>
                                                            Cover Buku (Opsional)
                                                        </label>
                                                        <input type="file" class="form-control bg-light border-0" name="cover" accept="image/*">
                                                        <small class="text-secondary">Abaikan jika tidak ingin mengubah cover. (Maks. 2MB)</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                                        <i class="bi bi-x me-1"></i> Batal
                                                    </button>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="hapusBukuModal_<?php echo $buku['id_buku']; ?>" tabindex="-1">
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
                                                    <i class="bi bi-trash text-danger" style="font-size: 3rem;"></i>
                                                </div>
                                                <p class="mb-1 fs-5">Apakah Anda yakin ingin menghapus buku ini?</p>
                                                <p class="fw-bold mb-3 fs-5 text-dark">"<?php echo htmlspecialchars($buku['judul']); ?>"</p>
                                                <p class="text-secondary small mb-0">Tindakan ini tidak dapat dibatalkan dan semua data peminjaman yang terkait mungkin akan terpengaruh.</p>
                                            </div>
                                            <div class="modal-footer border-top justify-content-center">
                                                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                                                    <i class="bi bi-x me-1"></i> Batal
                                                </button>
                                                <a href="buku.php?delete=<?php echo $buku['id_buku']; ?>" class="btn btn-danger px-4">
                                                    <i class="bi bi-trash me-1"></i> Ya, Hapus Buku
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
    
    <div class="modal fade" id="tambahBukuModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white border-0">
                    <h5 class="modal-title text-white d-flex align-items-center">
                        <span class="widget-icon me-2 bg-white text-primary rounded-circle">
                            <i class="bi bi-plus-circle fs-5"></i>
                        </span>
                        Tambah Buku Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="../proses/tambah_buku.php?action=tambah" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-upc-scan me-1 text-primary"></i>
                                    Kode Buku
                                </label>
                                <input type="text" class="form-control bg-light border-0" name="kode_buku" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-tag me-1 text-primary"></i>
                                    Kategori
                                </label>
                                <select class="form-select bg-light border-0" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Fiksi">Fiksi</option>
                                    <option value="Non-Fiksi">Non-Fiksi</option>
                                    <option value="Pendidikan">Pendidikan</option>
                                    <option value="Teknologi">Teknologi</option>
                                    <option value="Agama">Agama</option>
                                    <option value="Sejarah">Sejarah</option>
                                    <option value="Biografi">Biografi</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-book me-1 text-primary"></i>
                                Judul Buku
                            </label>
                            <input type="text" class="form-control bg-light border-0" name="judul" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-pencil me-1 text-primary"></i>
                                    Penulis
                                </label>
                                <input type="text" class="form-control bg-light border-0" name="penulis" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar me-1 text-primary"></i>
                                    Tahun Terbit
                                </label>
                                <input type="number" class="form-control bg-light border-0" name="tahun_terbit" min="1900" max="2025" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-building me-1 text-primary"></i>
                                Penerbit
                            </label>
                            <input type="text" class="form-control bg-light border-0" name="penerbit" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-image me-1 text-primary"></i>
                                Cover Buku
                            </label>
                            <input type="file" class="form-control bg-light border-0" name="cover" accept="image/*">
                            <small class="text-secondary">Format: JPG (Maks. 2MB)</small>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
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
            $('#bukuTable tbody tr').each(function() {
                var judul = $(this).find('td:eq(2)').text().toLowerCase();
                var penulis = $(this).find('td:eq(3)').text().toLowerCase();
                var kategori = $(this).find('td:eq(4)').text().toLowerCase();
                
                if(judul.includes(search) || penulis.includes(search) || kategori.includes(search)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        
        // Note: JS hapusBuku & editBuku sudah saya hapus karena sekarang menggunakan attribut data-bs-toggle bootstrap murni!
        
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