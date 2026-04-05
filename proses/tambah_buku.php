<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

$action = $_GET['action'];

if($action == 'tambah') {
    $kode_buku = $_POST['kode_buku'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $kategori = $_POST['kategori'];
    $tahun_terbit = $_POST['tahun_terbit'];
    
    $query = "INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun_terbit, kategori, status) 
              VALUES ('$kode_buku', '$judul', '$penulis', '$penerbit', '$tahun_terbit', '$kategori', 'tersedia')";
    
    if(mysqli_query($conn, $query)) {
        $id_buku = mysqli_insert_id($conn);
        
        // Upload cover jika ada
        if(isset($_FILES['cover']) && $_FILES['cover']['error'] == 0) {
            $target_dir = "../assets/img/buku/";
            if(!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . $id_buku . ".jpg";
            move_uploaded_file($_FILES['cover']['tmp_name'], $target_file);
        }
        
        header("Location: ../admin/buku.php?msg=added");
    } else {
        header("Location: ../admin/buku.php?msg=error");
    }
}
?>