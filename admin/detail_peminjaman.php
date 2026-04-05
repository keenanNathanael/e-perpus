<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    exit();
}

require_once '../config/koneksi.php';

$id = $_POST['id'];

$query = "SELECT p.*, b.judul, b.kode_buku, b.penulis, b.kategori, b.tahun_terbit, 
                 u.nama_lengkap
          FROM peminjaman p 
          JOIN buku b ON p.id_buku = b.id_buku 
          JOIN users u ON p.username = u.username 
          WHERE p.id_peminjaman = $id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Hitung denda
$denda = 0;
if($data['status'] == 'kembali' && $data['tanggal_pengembalian'] > $data['tanggal_kembali']) {
    $tgl_kembali = new DateTime($data['tanggal_kembali']);
    $tgl_pengembalian = new DateTime($data['tanggal_pengembalian']);
    $selisih = $tgl_kembali->diff($tgl_pengembalian);
    $denda = $selisih->days * 1000;
}
?>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="fw-semibold text-secondary small">Kode Peminjaman</label>
        <p class="mb-0">#PMJ-<?php echo str_pad($data['id_peminjaman'], 5, '0', STR_PAD_LEFT); ?></p>
    </div>
    <div class="col-md-6 mb-3">
        <label class="fw-semibold text-secondary small">Status</label>
        <p class="mb-0">
            <?php if($data['status'] == 'dipinjam'): ?>
                <span class="badge bg-warning text-dark">Dipinjam</span>
            <?php else: ?>
                <span class="badge bg-success">Selesai</span>
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="mb-3">
    <label class="fw-semibold text-secondary small">Informasi Buku</label>
    <div class="bg-light p-3 rounded">
        <p class="mb-1"><strong>Judul:</strong> <?php echo htmlspecialchars($data['judul']); ?></p>
        <p class="mb-1"><strong>Kode:</strong> <?php echo htmlspecialchars($data['kode_buku']); ?></p>
        <p class="mb-1"><strong>Penulis:</strong> <?php echo htmlspecialchars($data['penulis']); ?></p>
        <p class="mb-1"><strong>Kategori:</strong> <?php echo htmlspecialchars($data['kategori']); ?></p>
        <p class="mb-0"><strong>Tahun:</strong> <?php echo $data['tahun_terbit']; ?></p>
    </div>
</div>

<div class="mb-3">
    <label class="fw-semibold text-secondary small">Informasi Peminjam</label>
    <div class="bg-light p-3 rounded">
        <p class="mb-1"><strong>Nama:</strong> <?php echo htmlspecialchars($data['nama_lengkap']); ?></p>
        <p class="mb-1"><strong>Username:</strong> @<?php echo htmlspecialchars($data['username']); ?></p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="fw-semibold text-secondary small">Tanggal Pinjam</label>
        <p class="mb-0"><?php echo date('d/m/Y', strtotime($data['tanggal_pinjam'])); ?></p>
    </div>
    <div class="col-md-4 mb-3">
        <label class="fw-semibold text-secondary small">Batas Kembali</label>
        <p class="mb-0"><?php echo date('d/m/Y', strtotime($data['tanggal_kembali'])); ?></p>
    </div>
    <div class="col-md-4 mb-3">
        <label class="fw-semibold text-secondary small">Tgl Pengembalian</label>
        <p class="mb-0">
            <?php 
            if($data['tanggal_pengembalian']) {
                echo date('d/m/Y', strtotime($data['tanggal_pengembalian']));
            } else {
                echo '-';
            }
            ?>
        </p>
    </div>
</div>

<?php if($denda > 0): ?>
<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Denda: Rp <?php echo number_format($denda, 0, ',', '.'); ?></strong>
    <br>
    <small>Terlambat <?php echo $selisih->days; ?> hari</small>
</div>
<?php endif; ?>