<!-- Profile Modal - Enhanced -->
<div class="modal fade profile-modal" id="modalProfile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>
                    <div>
                        <h5 class="modal-title">Edit Profil</h5>
                        <p class="modal-subtitle">Perbarui informasi pribadi Anda</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-custom" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="modal-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="modal-body">
                    <!-- Current Profile Preview -->
                    <div class="profile-preview-section">
                        <div class="profile-preview">
                            <div class="profile-avatar-preview">
                                <img id="profilePreview" src="<?= e($_SESSION['profile_image'] ? 'uploads/profile/' . $_SESSION['profile_image'] : 'uploads/profile/default.png') ?>" alt="Profil saat ini">
                                <div class="avatar-overlay">
                                    <i class="bi bi-camera"></i>
                                </div>
                            </div>
                            <div class="profile-info">
                                <h6><?= e($_SESSION['username'] ?? 'Pengguna') ?></h6>
                                <span class="text-muted">Klik gambar untuk mengganti</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <!-- Username Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-person"></i>
                                Nama Pengguna
                            </label>
                            <div class="input-group">
                                <input type="text" name="username" class="form-control" 
                                       value="<?= e($_SESSION['username'] ?? '') ?>" 
                                       placeholder="Masukkan nama pengguna" required>
                                <span class="input-icon">
                                    <i class="bi bi-check-lg text-success"></i>
                                </span>
                            </div>
                            <div class="form-hint">Nama ini akan ditampilkan ke pengguna lain</div>
                        </div>

                        <!-- Profile Image Upload -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-image"></i>
                                Foto Profil
                            </label>
                            <div class="file-upload-area" id="fileUploadArea">
                                <div class="file-upload-content">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                    <div class="file-upload-text">
                                        <span class="file-upload-title">Klik untuk unggah</span>
                                        <span class="file-upload-subtitle">JPG, PNG, GIF (Maks 5MB)</span>
                                    </div>
                                </div>
                                <input type="file" name="profile_image" class="file-upload-input" 
                                       accept="image/*" id="profileImageInput">
                            </div>
                            <div class="file-preview" id="filePreview"></div>
                        </div>

                        <!-- Additional Information -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-info-circle"></i>
                                Informasi Tambahan
                            </label>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Status akun</span>
                                    <span class="info-value">Anggota aktif</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total Tugas</span>
                                    <span class="info-value"><?= $total ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Selesai</span>
                                    <span class="info-value"><?= $done ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <div class="footer-actions">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i>
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit and Evidence Modals for each task -->
<?php
// Reset pointer for modals
if ($result && mysqli_num_rows($result) > 0) mysqli_data_seek($result, 0);
while ($row = mysqli_fetch_assoc($result)):
?>
<!-- Edit Modal - Enhanced -->
<div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-icon" style="background: linear-gradient(135deg, var(--accent), var(--accent-2));">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h5 class="modal-title">Ubah Tugas</h5>
                        <p class="modal-subtitle">Perbarui detail tugas</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-custom" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <form action="Update.php" method="POST" class="modal-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-card-text"></i>
                                Nama Tugas
                            </label>
                            <input type="text" name="task" class="form-control" 
                                   value="<?= e($row['task']) ?>" 
                                   placeholder="Masukkan nama tugas" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-tag"></i>
                                Kategori
                            </label>
                            <select name="category" class="form-control select-custom">
                                <option value="Umum" <?= $row['category']=="Umum"?'selected':'' ?>>Umum</option>
                                <option value="Sekolah" <?= $row['category']=="Sekolah"?'selected':'' ?>>Sekolah</option>
                                <option value="Pekerjaan" <?= $row['category']=="Pekerjaan"?'selected':'' ?>>Pekerjaan</option>
                                <option value="Private" <?= $row['category']=="Private"?'selected':'' ?>>Pribadi</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-calendar"></i>
                                Batas Waktu
                            </label>
                            <input type="date" name="deadline" class="form-control" 
                                   value="<?= $row['deadline'] ?>">
                            <div class="form-hint">Kosongkan jika tidak ada batas waktu</div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <div class="footer-actions">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i>
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i>
                            Perbarui Tugas
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Evidence Modal - Enhanced -->
<div class="modal fade" id="evidenceModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-icon" style="background: linear-gradient(135deg, var(--success), var(--info));">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>
                    <div>
                        <h5 class="modal-title">Unggah Bukti</h5>
                        <p class="modal-subtitle">Tambahkan bukti untuk: <?= e($row['task']) ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-custom" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <form action="upload_evidence.php" method="POST" enctype="multipart/form-data" class="modal-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-file-image"></i>
                            Pilih Gambar Bukti
                        </label>
                        
                        <div class="evidence-upload-area" id="evidenceUploadArea<?= $row['id'] ?>">
                            <div class="evidence-upload-content">
                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                <div class="evidence-upload-text">
                                    <span class="evidence-upload-title">Tarik gambar ke sini atau klik untuk memilih</span>
                                    <span class="evidence-upload-subtitle">Format: JPG, PNG, GIF - Maks: 5MB</span>
                                </div>
                            </div>
                            <input type="file" name="evidence" class="evidence-upload-input" 
                                   accept="image/*" required 
                                   id="evidenceInput<?= $row['id'] ?>">
                        </div>
                        
                        <div class="evidence-preview" id="evidencePreview<?= $row['id'] ?>"></div>
                        
                        <div class="upload-guidelines">
                            <h6>Panduan Unggah:</h6>
                            <ul>
                                <li>Gunakan gambar yang jelas dan mudah dibaca</li>
                                <li>Ukuran file maksimal: 5MB</li>
                                <li>Format yang didukung: JPG, PNG, GIF</li>
                                <li>Gambar akan tampil di galeri</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <div class="footer-actions">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i>
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="uploadBtn<?= $row['id'] ?>" disabled>
                            <i class="bi bi-cloud-arrow-up"></i>
                            Unggah Bukti
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>
