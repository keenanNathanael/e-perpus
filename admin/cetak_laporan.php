<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../config/koneksi.php';

// Ambil parameter
$type = isset($_GET['type']) ? $_GET['type'] : 'print';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$bulan = isset($_GET['bulan']) && $_GET['bulan'] != 'all' ? $_GET['bulan'] : '';

// Susun kondisi WHERE
$whereClause = "WHERE YEAR(p.tanggal_pinjam) = '$tahun'";
if (!empty($bulan)) {
    $whereClause .= " AND MONTH(p.tanggal_pinjam) = '$bulan'";
}

// Nama bulan untuk header
$nama_bulan = array(
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
    '04' => 'April', '05' => 'Mei', '06' => 'Juni',
    '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
    '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
);
$periode = empty($bulan) ? "Tahun $tahun" : "Bulan " . $nama_bulan[$bulan] . " $tahun";

// Query ambil data
$query = "SELECT p.*, b.judul, b.kode_buku, u.nama_lengkap 
          FROM peminjaman p 
          JOIN buku b ON p.id_buku = b.id_buku 
          JOIN users u ON p.username = u.username 
          $whereClause 
          ORDER BY p.tanggal_pinjam ASC";
$result = mysqli_query($conn, $query);

// ==========================================
// HANDLE EXPORT EXCEL
// ==========================================
if ($type == 'excel') {
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Data_Peminjaman_$periode.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    ?>
    <table border="1">
        <thead>
            <tr>
                <th colspan="7">LAPORAN PEMINJAMAN BUKU PERPUSTAKAAN (<?php echo strtoupper($periode); ?>)</th>
            </tr>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($result)): 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['kode_buku']; ?></td>
                <td><?php echo $row['judul']; ?></td>
                <td><?php echo $row['nama_lengkap']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['tanggal_kembali'])); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php
    exit();
}

// ==========================================
// HANDLE EXPORT PRINT / PDF (NATIVE HTML)
// ==========================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - <?php echo $periode; ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2, .header h3 { margin: 5px 0; }
        .header p { margin: 5px 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 8px 12px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        td.center { text-align: center; }
        .footer { width: 100%; margin-top: 50px; display: flex; justify-content: flex-end; }
        .signature { text-align: center; width: 250px; }
        .signature p { margin-bottom: 70px; }
        
        @media print {
            body { padding: 0; }
            @page { margin: 2cm; }
            /* Menyembunyikan elemen URL/Tanggal otomatis dari browser saat di print */
            @page { size: auto;  margin: 10mm; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>E-PERPUS DIGITAL BANDAR LAMPUNG</h2>
        <h3>LAPORAN DATA PEMINJAMAN BUKU</h3>
        <p>Periode: <?php echo $periode; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Buku</th>
                <th width="25%">Judul Buku</th>
                <th width="20%">Nama Peminjam</th>
                <th width="15%">Tgl Pinjam</th>
                <th width="10%">Tgl Kembali</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($result) > 0) {
                $no = 1;
                while($row = mysqli_fetch_assoc($result)): 
            ?>
            <tr>
                <td class="center"><?php echo $no++; ?></td>
                <td class="center"><?php echo $row['kode_buku']; ?></td>
                <td><?php echo htmlspecialchars($row['judul']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                <td class="center"><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                <td class="center"><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                <td class="center"><?php echo ucfirst($row['status']); ?></td>
            </tr>
            <?php 
                endwhile; 
            } else {
                echo '<tr><td colspan="7" class="center">Tidak ada data peminjaman pada periode ini.</td></tr>';
            }
            ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>Bandar Lampung, <?php echo date('d F Y'); ?><br>Kepala Perpustakaan,</p>
            <strong><u>Administrator</u></strong>
        </div>
    </div>

    <script>
        // Otomatis membuka jendela print saat halaman dimuat
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>