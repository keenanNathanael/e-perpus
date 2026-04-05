<?php
session_start();
require_once 'config/koneksi.php';

// Ambil statistik buku
$query_total_buku = "SELECT COUNT(*) as total FROM buku";
$result_total = mysqli_query($conn, $query_total_buku);
$total_buku = mysqli_fetch_assoc($result_total)['total'];

$query_kategori = "SELECT kategori, COUNT(*) as jumlah FROM buku GROUP BY kategori";
$result_kategori = mysqli_query($conn, $query_kategori);

$query_buku_terbaru = "SELECT * FROM buku ORDER BY created_at DESC LIMIT 4";
$result_terbaru = mysqli_query($conn, $query_buku_terbaru);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/logo-icon.png">
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Perpus - Perpustakaan Digital</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="starter-section" style="padding-top: 0; margin-top: 0;">

    <header id="header" class="header">

        <div class="branding">
            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="landing.php" class="logo">
                    <h1 class="sitename"><img src="assets/images/logo-icon.png" class="me-2" />E-Perpus</h1>
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="#home" class="active">Home</a></li>
                        <li><a href="#fitur">Fitur</a></li>
                        <li><a href="#koleksi">Koleksi</a></li>
                        <li><a href="#tentang">Tentang</a></li>
                        <li><a href="#kontak">Kontak</a></li>

                        <?php if(isset($_SESSION['username'])): ?>
                            <li><a href="dashboard.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                        <?php else: ?>
                            <li><a href="auth/login.php"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a></li>
                            <li><a href="auth/register.php"><i class="bi bi-person-plus me-1"></i> Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>
            </div>
        </div>
    </header><!-- End Header -->

    <main class="main">

        <!-- ======= Hero Section ======= -->
        <section id="home" class="hero">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                        <div class="hero-content">
                            <div class="trust-badges">
                                <span class="badge-item">
                                    <i class="bi bi-check-circle-fill"></i> 1000+ Buku
                                </span>
                                <span class="badge-item">
                                    <i class="bi bi-check-circle-fill"></i> Akses 24/7
                                </span>
                                <span class="badge-item">
                                    <i class="bi bi-check-circle-fill"></i> Gratis
                                </span>
                            </div>

                            <h1>Baca Dimana Saja, <span class="highlight">Kapan Saja</span></h1>
                            <p class="hero-description">
                                Akses ribuan koleksi buku digital secara gratis. Pinjam dan baca buku favorit Anda melalui platform E-Perpus.
                            </p>

                            <div class="hero-actions">
                                <?php if(!isset($_SESSION['username'])): ?>
                                    <a href="auth/register.php" class="btn btn-primary">
                                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                                    </a>
                                    <a href="#koleksi" class="btn btn-outline">
                                        <i class="bi bi-book me-2"></i>Lihat Koleksi
                                    </a>
                                <?php else: ?>
                                    <a href="dashboard.php" class="btn btn-primary">
                                        <i class="bi bi-speedometer2 me-2"></i>Ke Dashboard
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="hero-stats">
                                <div class="stat-item">
                                    <h3><?php echo $total_buku; ?>+</h3>
                                    <p>Total Buku</p>
                                </div>
                                <div class="stat-item">
                                    <h3>
                                        <?php
                                        $query = "SELECT COUNT(DISTINCT kategori) as total FROM buku";
                                        $result = mysqli_query($conn, $query);
                                        $data = mysqli_fetch_assoc($result);
                                        echo $data['total'];
                                        ?>+
                                    </h3>
                                    <p>Kategori</p>
                                </div>
                                <div class="stat-item">
                                    <h3>
                                        <?php
                                        $query = "SELECT COUNT(*) as total FROM users";
                                        $result = mysqli_query($conn, $query);
                                        $data = mysqli_fetch_assoc($result);
                                        echo $data['total'];
                                        ?>+
                                    </h3>
                                    <p>Pengguna Aktif</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero-visual">
                        <div class="main-image">
                            <img src="assets/images/gallery/23.png" alt="Hero Image" class="img-fluid">
                            <!-- Floating cards bisa ditambahkan jika ada kontennya -->
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- End Hero Section -->

        <!-- ======= Features Section (Featured Services) ======= -->
        <section id="fitur" class="featured-services section">
            <div class="container">
                <div class="section-title">
                    <h2>Mengapa Memilih E-Perpus?</h2>
                    <p>Nikmati kemudahan meminjam buku secara digital</p>
                </div>

                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon-wrapper">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="service-info">
                                <h4>Akses 24/7</h4>
                                <p>Pinjam dan baca buku kapan saja, di mana saja tanpa batasan waktu</p>
                                <a href="#" class="service-link">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon-wrapper">
                                <i class="bi bi-bookmark-star"></i>
                            </div>
                            <div class="service-info">
                                <h4>Koleksi Lengkap</h4>
                                <p>Ribuan judul buku dari berbagai kategori dan genre</p>
                                <a href="#" class="service-link">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon-wrapper">
                                <i class="bi bi-phone"></i>
                            </div>
                            <div class="service-info">
                                <h4>Mudah Digunakan</h4>
                                <p>Antarmuka yang sederhana dan mudah dipahami oleh semua kalangan</p>
                                <a href="#" class="service-link">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon-wrapper">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <div class="service-info">
                                <h4>Pengembalian Mudah</h4>
                                <p>Proses pengembalian buku yang cepat dan praktis</p>
                                <a href="#" class="service-link">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon-wrapper">
                                <i class="bi bi-bell"></i>
                            </div>
                            <div class="service-info">
                                <h4>Notifikasi</h4>
                                <p>Pengingat otomatis untuk batas waktu pengembalian</p>
                                <a href="#" class="service-link">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="service-item">
                            <div class="service-icon-wrapper">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div class="service-info">
                                <h4>Aman & Terpercaya</h4>
                                <p>Data Anda aman dan terlindungi dengan sistem keamanan terbaik</p>
                                <a href="#" class="service-link">Selengkapnya <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- End Features Section -->

        <!-- ======= Koleksi Buku Section (Departments) ======= -->
        <section id="koleksi" class="departments section">
            <div class="container">
                <div class="section-title">
                    <h2>Koleksi Buku Terbaru</h2>
                    <p>Temukan buku-buku menarik untuk dibaca</p>
                </div>

                <div class="row gy-4">
                    <?php while($buku = mysqli_fetch_assoc($result_terbaru)): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="department-card">
                            <div class="department-icon">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="department-image">
                                <img src="assets/img/buku/<?php echo $row['id_buku']; ?>.jpg" alt="<?php echo htmlspecialchars($buku['judul']); ?>" class="img-fluid">
                            </div>
                            <div class="department-content">
                                <h3><?php echo htmlspecialchars($buku['judul']); ?></h3>
                                <p><?php echo htmlspecialchars($buku['penulis']); ?></p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-secondary small">
                                        <i class="bi bi-upc-scan me-1"></i>
                                        <?php echo htmlspecialchars($buku['kode_buku']); ?>
                                    </span>
                                    <span class="text-secondary small">
                                        <i class="bi bi-calendar me-1"></i>
                                        <?php echo date('Y', strtotime($buku['tahun_terbit'])); ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge" style="background: color-mix(in srgb, var(--accent-color), transparent 90%); color: var(--accent-color); width: fit-content; padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                                        <?php echo htmlspecialchars($buku['kategori']); ?>
                                    </span>
                                    <?php if($buku['status'] == 'tersedia'): ?>
                                        <span class="badge" style="background: #d1e7dd; color: #0f5132; padding: 6px 12px; border-radius: 20px;">
                                            <i class="bi bi-check-circle me-1"></i> Tersedia
                                        </span>
                                    <?php else: ?>
                                        <span class="badge" style="background: #f8d7da; color: #842029; padding: 6px 12px; border-radius: 20px;">
                                            <i class="bi bi-x-circle me-1"></i> Dipinjam
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <a href="#" class="learn-more">
                                    <span>Detail Buku</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div class="text-center mt-5">
                    <a href="#" class="learn-more">
                        <span>Lihat Semua Koleksi</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section><!-- End Koleksi Buku Section -->

        <!-- ======= Kategori Section (Featured Departments) ======= -->
        <section class="featured-departments section light-background">
            <div class="container">
                <div class="section-title">
                    <h2>Kategori Populer</h2>
                    <p>Jelajahi buku berdasarkan kategori</p>
                </div>

                <div class="row gy-4">
                    <?php while($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="specialty-card">
                            <div class="specialty-content">
                                <div class="specialty-meta">
                                    <span class="specialty-label">Kategori</span>
                                </div>
                                <h3><?php echo htmlspecialchars($kategori['kategori']); ?></h3>
                                <div class="specialty-features">
                                    <span>
                                        <i class="bi bi-book"></i>
                                        <?php echo $kategori['jumlah']; ?> Buku
                                    </span>
                                </div>
                                <a href="#" class="specialty-link">
                                    <span>Lihat Buku</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section><!-- End Kategori Section -->

        <!-- ======= CTA Section ======= -->
        <section id="tentang" class="call-to-action section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2>Siap Membaca Lebih Banyak?</h2>
                        <p class="mb-5">
                            Daftar sekarang dan nikmati kemudahan meminjam buku digital.
                            Ribuan koleksi buku siap menemani waktu luang Anda.
                        </p>
                        <?php if(!isset($_SESSION['username'])): ?>
                            <a href="auth/register.php" class="btn btn-primary" style="padding: 16px 48px;">
                                <i class="bi bi-person-plus me-2"></i> Daftar Gratis
                            </a>
                        <?php else: ?>
                            <a href="index.php" class="btn btn-primary" style="padding: 16px 48px;">
                                <i class="bi bi-speedometer2 me-2"></i> Mulai Membaca
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section><!-- End CTA Section -->

    </main>

    <!-- ======= Footer ======= -->
    <footer id="kontak" class="footer-16">
        <div class="container">
            <div class="footer-main">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="brand-section">
                            <a href="landing.php" class="logo">
                                <h2 class="sitename">E-Perpus</h2>
                            </a>
                            <p class="brand-description">
                                Platform perpustakaan digital yang memudahkan Anda meminjam dan membaca buku di mana saja, kapan saja.
                            </p>
                            <div class="contact-info mt-4">
                                <div class="contact-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>Jakarta, Indonesia</span>
                                </div>
                                <div class="contact-item">
                                    <i class="bi bi-envelope"></i>
                                    <span>info@eperpus.com</span>
                                </div>
                                <div class="contact-item">
                                    <i class="bi bi-telephone"></i>
                                    <span>(021) 1234-5678</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="footer-nav-wrapper">
                            <div class="row">
                                <div class="col-4">
                                    <div class="nav-column">
                                        <h6>Menu</h6>
                                        <div class="footer-nav">
                                            <a href="#home">Home</a>
                                            <a href="#fitur">Fitur</a>
                                            <a href="#koleksi">Koleksi</a>
                                            <a href="#tentang">Tentang</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="nav-column">
                                        <h6>Kategori</h6>
                                        <div class="footer-nav">
                                            <?php
                                            // Reset pointer data kategori untuk ditampilkan ulang di footer
                                            mysqli_data_seek($result_kategori, 0);
                                            $no_kategori = 0;
                                            while($kategori = mysqli_fetch_assoc($result_kategori) AND $no_kategori < 4):
                                            ?>
                                            <a href="#"><?php echo htmlspecialchars($kategori['kategori']); ?></a>
                                            <?php
                                            $no_kategori++;
                                            endwhile;
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="nav-column">
                                        <h6>Bantuan</h6>
                                        <div class="footer-nav">
                                            <a href="#">FAQ</a>
                                            <a href="#">Syarat & Ketentuan</a>
                                            <a href="#">Kebijakan Privasi</a>
                                            <a href="#">Bantuan</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-social">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="newsletter-section">
                            <h5>Ikuti Kami</h5>
                            <p>Dapatkan informasi terbaru tentang koleksi buku dan fitur baru</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="social-section">
                            <div class="social-links">
                                <a href="#" class="social-link">
                                    <i class="bi bi-facebook"></i>
                                    <span>Facebook</span>
                                </a>
                                <a href="#" class="social-link">
                                    <i class="bi bi-instagram"></i>
                                    <span>Instagram</span>
                                </a>
                                <a href="#" class="social-link">
                                    <i class="bi bi-twitter-x"></i>
                                    <span>Twitter</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <div class="copyright">
                            <p>&copy; <?php echo date('Y'); ?> <span class="sitename">E-Perpus</span>. All rights reserved.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="legal-links">
                            <a href="#">Syarat & Ketentuan</a>
                            <a href="#">Kebijakan Privasi</a>
                            <span class="credits">
                                Designed by <a href="#">E-Perpus</a>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer><!-- End Footer -->

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile Navigation Toggle
        const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
        const navmenu = document.querySelector('.navmenu');

        if (mobileNavToggle) {
            mobileNavToggle.addEventListener('click', function() {
                navmenu.classList.toggle('mobile-nav-active');
                this.classList.toggle('bi-list');
                this.classList.toggle('bi-x');
            });
        }

        // Scroll Top Button
        const scrollTop = document.querySelector('.scroll-top');

        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                scrollTop.classList.add('active');
            } else {
                scrollTop.classList.remove('active');
            }
        });

        // Preloader
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
        });
    </script>
</body>
</html>