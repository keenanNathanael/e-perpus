<!-- Modal Pinjam - Onedash Style -->
<div class="modal fade" id="pinjamModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title text-white d-flex align-items-center">
                    <span class="widget-icon me-2 bg-white text-primary rounded-circle">
                        <i class="bi bi-book fs-5"></i>
                    </span>
                    Pinjam Buku Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body p-4">
                <!-- Info Card -->
                <div class="bg-light p-3 mb-4 rounded">
                    <div class="d-flex align-items-center">
                        <div class="widget-icon bg-success text-white me-3">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <span class="text-secondary small">Buku Tersedia</span>
                            <h5 class="mb-0 fw-bold">
                                <?php 
                                mysqli_data_seek($result_buku, 0);
                                $tersedia_count = 0;
                                while($buku = mysqli_fetch_assoc($result_buku)): 
                                    if($buku['status'] == 'tersedia') $tersedia_count++;
                                endwhile; 
                                echo $tersedia_count;
                                ?> Buku
                            </h5>
                        </div>
                    </div>
                </div>
                
                <form action="proses/pinjam.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-bookmark-check me-1 text-primary"></i>
                            Pilih Buku
                        </label>
                        <select class="form-select bg-light border-0" name="id_buku" required style="padding: 12px 16px;">
                            <option value="" selected disabled>-- Pilih Buku --</option>
                            <?php 
                            mysqli_data_seek($result_buku, 0);
                            while($buku = mysqli_fetch_assoc($result_buku)): 
                                if($buku['status'] == 'tersedia'):
                            ?>
                            <option value="<?php echo $buku['id_buku']; ?>">
                                <?php echo htmlspecialchars($buku['judul']); ?> - <?php echo htmlspecialchars($buku['penulis']); ?>
                            </option>
                            <?php 
                                endif;
                            endwhile; 
                            ?>
                        </select>
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle me-1 text-primary"></i>
                            Maksimal peminjaman 7 hari
                        </div>
                    </div>
                    
                    <!-- Rules Card -->
                    <div class="bg-light p-3 rounded">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-shield-check text-primary me-2"></i>
                            <span class="fw-semibold">Aturan Peminjaman:</span>
                        </div>
                        <ul class="list-unstyled mb-0 small">
                            <li class="mb-2 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Buku harus dikembalikan tepat waktu</span>
                            </li>
                            <li class="mb-2 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Denda Rp 1.000 per hari keterlambatan</span>
                            </li>
                            <li class="d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Jaga kondisi buku tetap baik</span>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="bi bi-x me-1"></i>
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-1"></i>
                            Pinjam
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kembali - Onedash Style -->
<div class="modal fade" id="kembaliModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <!-- Modal Header -->
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title text-white d-flex align-items-center">
                    <span class="widget-icon me-2 bg-white text-success rounded-circle">
                        <i class="bi bi-arrow-return-left fs-5"></i>
                    </span>
                    Kembalikan Buku
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body p-4">
                <!-- Info Card -->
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
                            <i class="bi bi-journal-bookmark me-1 text-success"></i>
                            Pilih Buku
                        </label>
                        <select class="form-select bg-light border-0" name="id_peminjaman" required style="padding: 12px 16px;">
                            <option value="" selected disabled>-- Pilih Buku --</option>
                            <?php 
                            mysqli_data_seek($result_pinjam, 0);
                            while($pinjam = mysqli_fetch_assoc($result_pinjam)):
                                $tgl_kembali = new DateTime($pinjam['tanggal_kembali']);
                                $hari_ini = new DateTime();
                                $sisa = $hari_ini->diff($tgl_kembali);
                                $sisa_hari = $sisa->days;
                                $status = $hari_ini > $tgl_kembali ? 'terlambat' : 'aman';
                            ?>
                            <option value="<?php echo $pinjam['id_peminjaman']; ?>">
                                <?php echo htmlspecialchars($pinjam['judul']); ?> 
                                (Pinjam: <?php echo date('d/m', strtotime($pinjam['tanggal_pinjam'])); ?>)
                                <?php if($status == 'terlambat'): ?> - Terlambat <?php echo abs($sisa_hari); ?> hari<?php endif; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <!-- Info Peminjaman -->
                    <?php if(mysqli_num_rows($result_pinjam) > 0): ?>
                    <div class="bg-light p-3 rounded">
                        <span class="fw-semibold d-block mb-2">
                            <i class="bi bi-info-circle text-success me-1"></i>
                            Informasi Peminjaman:
                        </span>
                        <?php 
                        mysqli_data_seek($result_pinjam, 0);
                        $no_info = 1;
                        while($pinjam = mysqli_fetch_assoc($result_pinjam) AND $no_info <= 2): 
                        ?>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-success text-white me-2"><?php echo $no_info++; ?></span>
                            <small><?php echo htmlspecialchars($pinjam['judul']); ?> - Kembali: <?php echo date('d/m/Y', strtotime($pinjam['tanggal_kembali'])); ?></small>
                        </div>
                        <?php endwhile; ?>
                        <?php if(mysqli_num_rows($result_pinjam) > 2): ?>
                        <small class="text-secondary d-block mt-2">
                            <i class="bi bi-plus-circle me-1"></i>
                            +<?php echo mysqli_num_rows($result_pinjam) - 2; ?> buku lainnya
                        </small>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Modal Footer -->
                    <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="bi bi-x me-1"></i>
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-arrow-return-left me-1"></i>
                            Kembalikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>