<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['id_peminjaman'])) {
    
    if (isset($_GET['id_peminjaman'])) {
        $id_peminjaman = mysqli_real_escape_string($conn, $_GET['id_peminjaman']);
    } else {
        $id_peminjaman = mysqli_real_escape_string($conn, $_POST['id_peminjaman']);
    }
    
    // Ambil data peminjaman
    $query_ambil = "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'";
    $result_ambil = mysqli_query($conn, $query_ambil);
    $peminjaman = mysqli_fetch_assoc($result_ambil);
    
    if ($peminjaman) {
        $id_buku = $peminjaman['id_buku'];
        
        // Update status peminjaman
        $tanggal_kembali = date('Y-m-d');
        $query_update = "UPDATE peminjaman SET status = 'kembali', tanggal_kembali_aktual = '$tanggal_kembali' 
                         WHERE id_peminjaman = '$id_peminjaman'";
        
        if (mysqli_query($conn, $query_update)) {
            // Update status buku
            mysqli_query($conn, "UPDATE buku SET status = 'tersedia' WHERE id_buku = '$id_buku'");
            
            $_SESSION['success'] = "Buku berhasil dikembalikan!";
        } else {
            $_SESSION['error'] = "Gagal mengembalikan buku!";
        }
    }
}

header("Location: ../dashboard.php");
exit();
?>