<div class="modal fade" id="kembaliModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title text-white d-flex align-items-center">
                    <span class="widget-icon me-2 bg-white text-primary rounded-circle">
                        <i class="bi bi-arrow-return-left fs-5"></i>
                    </span>
                    Kembalikan Buku
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body p-4">
                <!-- Info Card Peminjaman Aktif -->
                <div class="bg-light p-3 mb-4 rounded">
                    <div class="d-flex align-items-center">
                        <div class="widget-icon bg-warning text-white me-3">
                            <i class="bi bi-bookmark"></i>
                        </div>
                        <div>
                            <span class="text-secondary small">Peminjaman Aktif</span>
                            <h5 class="mb-0 fw-bold"><?php echo mysqli_num_rows($result_pinjam); ?> Buku</h5>
                        </div>
                    </div>
                </div>
                
                <form action="proses/kembali.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-journal-bookmark me-1 text-primary"></i>
                            Pilih Buku yang Dipinjam
                        </label>
                        <select class="form-select bg-light border-0" name="id_peminjaman" required style="padding: 12px 16px;">
                            <option value="" selected disabled>-- Pilih Buku --</option>
                            <?php 
                            mysqli_data_seek($result_pinjam, 0);
                            while($pinjam = mysqli_fetch_assoc($result_pinjam)):
                                // Hitung status untuk informasi tambahan
                                $tgl_kembali = new DateTime($pinjam['tanggal_kembali']);
                                $hari_ini = new DateTime();
                                $sisa = $hari_ini->diff($tgl_kembali);
                                $sisa_hari = $sisa->days;
                                $status = $hari_ini > $tgl_kembali ? 'terlambat' : 'aman';
                            ?>
                            <option value="<?php echo $pinjam['id_peminjaman']; ?>">
                                <?php echo htmlspecialchars($pinjam['judul']); ?> 
                                (Pinjam: <?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?>)
                                <?php if($status == 'terlambat'): ?> 
                                    - Kembali: <?php echo date('d/m/Y', strtotime($pinjam['tanggal_kembali'])); ?> (Terlambat)
                                <?php endif; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                        
                        <!-- Info Tambahan jika ada buku yang hampir jatuh tempo -->
                        <?php 
                        mysqli_data_seek($result_pinjam, 0);
                        $hampir_jatuh_tempo = false;
                        while($pinjam = mysqli_fetch_assoc($result_pinjam)):
                            $tgl_kembali = new DateTime($pinjam['tanggal_kembali']);
                            $hari_ini = new DateTime();
                            $selisih = $hari_ini->diff($tgl_kembali);
                            if($selisih->days <= 2 && $hari_ini <= $tgl_kembali):
                                $hampir_jatuh_tempo = true;
                                break;
                            endif;
                        endwhile;
                        
                        if($hampir_jatuh_tempo): 
                        ?>
                        <div class="alert alert-warning py-2 px-3 mt-3 mb-0 small">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Ada buku yang akan jatuh tempo dalam 2 hari ke depan
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Preview Buku yang Dipinjam (max 2) -->
                    <?php if(mysqli_num_rows($result_pinjam) > 0): ?>
                    <div class="bg-light p-3 rounded">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            <span class="fw-semibold">Ringkasan Peminjaman:</span>
                        </div>
                        
                        <?php 
                        mysqli_data_seek($result_pinjam, 0);
                        $no_info = 1;
                        while($pinjam = mysqli_fetch_assoc($result_pinjam) AND $no_info <= 2): 
                            $tgl_kembali = new DateTime($pinjam['tanggal_kembali']);
                            $hari_ini = new DateTime();
                            $sisa = $hari_ini->diff($tgl_kembali);
                            $sisa_hari = $sisa->days;
                            $status = $hari_ini > $tgl_kembali ? 'terlambat' : 'aman';
                        ?>
                        <div class="d-flex align-items-center mb-2 pb-2 border-bottom border-light">
                            <span class="badge bg-primary text-white me-2 rounded-circle" style="width: 22px; height: 22px; display: flex; align-items: center; justify-content: center;"><?php echo $no_info++; ?></span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small"><?php echo htmlspecialchars($pinjam['judul']); ?></div>
                                <div class="d-flex gap-3">
                                    <small class="text-secondary">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        Pinjam: <?php echo date('d/m', strtotime($pinjam['tanggal_pinjam'])); ?>
                                    </small>
                                    <small class="text-secondary">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        Kembali: <?php echo date('d/m', strtotime($pinjam['tanggal_kembali'])); ?>
                                    </small>
                                </div>
                            </div>
                            <?php if($status == 'terlambat'): ?>
                            <span class="badge bg-danger ms-2">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                <?php echo abs($sisa_hari); ?> hr
                            </span>
                            <?php elseif($sisa_hari <= 2): ?>
                            <span class="badge bg-warning text-dark ms-2">
                                <i class="bi bi-clock me-1"></i>
                                <?php echo $sisa_hari; ?> hr
                            </span>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($result_pinjam) > 2): ?>
                        <div class="text-center mt-2">
                            <small class="text-secondary">
                                <i class="bi bi-plus-circle me-1"></i>
                                +<?php echo mysqli_num_rows($result_pinjam) - 2; ?> buku lainnya
                            </small>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Modal Footer -->
                    <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="bi bi-x me-1"></i>
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-arrow-return-left me-1"></i>
                            Kembalikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>