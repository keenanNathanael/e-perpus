<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: ../dashboard.php");
    exit();
}

$error = "";

require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];

    if ($row['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } elseif ($row['role'] == 'member') {
        header("Location: ../dashboard.php");
    } else {
        echo "Role tidak dikenali.";
    }

    exit();

} else {
    $error = "Username atau password salah!";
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
    <title>Login - E-Perpus</title>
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
                                <p class="text-secondary">Silakan login untuk melanjutkan</p>
                            </div>

                            <?php if($error): ?>
                                <div class="alert alert-danger py-2" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light" style="border-right: none;">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" name="username" placeholder="Masukkan username" required style="background-color: #f7f8fa;">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light" style="border-right: none;">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control border-start-0" name="password" placeholder="Masukkan password" required style="background-color: #f7f8fa;">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 mb-3" style="background-color: #3461ff; border-color: #3461ff;">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </button>

                                <div class="text-center">
                                    <p class="mb-0 text-secondary">
                                        Belum punya akun? 
                                        <a href="register.php" class="text-decoration-none" style="color: #3461ff;">Daftar</a>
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