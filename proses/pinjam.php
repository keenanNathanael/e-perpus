<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['id_buku'])) {
    
    if (isset($_GET['id_buku'])) {
        $id_buku = mysqli_real_escape_string($conn, $_GET['id_buku']);
    } else {
        $id_buku = mysqli_real_escape_string($conn, $_POST['id_buku']);
    }
    
    // Cek apakah buku tersedia
    $query_cek = "SELECT status FROM buku WHERE id_buku = '$id_buku'";
    $result_cek = mysqli_query($conn, $query_cek);
    $buku = mysqli_fetch_assoc($result_cek);
    
    if ($buku['status'] == 'tersedia') {
        // Generate tanggal
        $tanggal_pinjam = date('Y-m-d');
        $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));
        
        // Insert peminjaman
        $query_pinjam = "INSERT INTO peminjaman (id_buku, username, tanggal_pinjam, tanggal_kembali, status) 
                         VALUES ('$id_buku', '$username', '$tanggal_pinjam', '$tanggal_kembali', 'dipinjam')";
        
        if (mysqli_query($conn, $query_pinjam)) {
            // Update status buku
            mysqli_query($conn, "UPDATE buku SET status = 'dipinjam' WHERE id_buku = '$id_buku'");
            
            $_SESSION['success'] = "Buku berhasil dipinjam!";
        } else {
            $_SESSION['error'] = "Gagal meminjam buku!";
        }
    } else {
        $_SESSION['error'] = "Buku tidak tersedia!";
    }
}

header("Location: ../dashboard.php");
exit();
?>