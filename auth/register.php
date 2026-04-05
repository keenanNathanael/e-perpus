<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = 'member';
    
    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Semua field harus diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $query_cek = "SELECT * FROM users WHERE username='$username'";
        $result_cek = mysqli_query($conn, $query_cek);
        
        if (mysqli_num_rows($result_cek) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $hashed_password = md5($password);
            $query = "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('$username', '$hashed_password', '$nama_lengkap', '$role)";
            
            if (mysqli_query($conn, $query)) {
                $success = "Pendaftaran berhasil! Silakan login.";
                header("refresh:2;url=login.php");
            } else {
                $error = "Pendaftaran gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/logo-icon.png">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - E-Perpus</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/onedash.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="authentication-card">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <a href="../landing.php">
                                    <i class="bi bi-book-half" style="font-size: 3rem; color: #3461ff;"></i>
                                </a>
                                <h4 class="mt-3 fw-bold">E-Perpus</h4>
                                <p class="text-secondary">Buat akun baru</p>
                            </div>

                            <?php if($error): ?>
                                <div class="alert alert-danger py-2" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>

                            <?php if($success): ?>
                                <div class="alert alert-success py-2" role="alert">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <?php echo $success; ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light" style="border-right: none;">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" name="nama_lengkap" placeholder="Masukkan nama lengkap" required style="background-color: #f7f8fa;">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light" style="border-right: none;">
                                            <i class="bi bi-person-badge"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" name="username" placeholder="Masukkan username" required style="background-color: #f7f8fa;">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light" style="border-right: none;">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control border-start-0" name="password" placeholder="Minimal 6 karakter" required style="background-color: #f7f8fa;">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light" style="border-right: none;">
                                            <i class="bi bi-lock-fill"></i>
                                        </span>
                                        <input type="password" class="form-control border-start-0" name="confirm_password" placeholder="Ulangi password" required style="background-color: #f7f8fa;">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 mb-3" style="background-color: #3461ff; border-color: #3461ff;">
                                    <i class="bi bi-person-plus me-2"></i>Daftar
                                </button>

                                <div class="text-center">
                                    <p class="mb-0 text-secondary">
                                        Sudah punya akun? 
                                        <a href="login.php" class="text-decoration-none" style="color: #3461ff;">Login</a>
                                    </p>
                                </div>
                            </form>

                            <hr class="my-4">

                            <div class="text-center">
                                <a href="../index.php" class="text-secondary text-decoration-none">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>