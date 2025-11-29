<!-- Profile Modal - Enhanced -->
<div class="modal fade" id="modalProfile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-header-content">
                    <div class="modal-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>
                    <div>
                        <h5 class="modal-title">Edit Profile</h5>
                        <p class="modal-subtitle">Update your personal information</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <form action="update_profile.php" method="POST" enctype="multipart/form-data" class="modal-form">
                <div class="modal-body">
                    <!-- Current Profile Preview -->
                    <div class="profile-preview-section">
                        <div class="profile-preview">
                            <div class="profile-avatar-preview">
                                <img id="profilePreview" src="<?= htmlspecialchars($_SESSION['profile_image'] ? 'uploads/profile/' . $_SESSION['profile_image'] : 'uploads/profile/default.png') ?>" alt="Current profile">
                                <div class="avatar-overlay">
                                    <i class="bi bi-camera"></i>
                                </div>
                            </div>
                            <div class="profile-info">
                                <h6><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></h6>
                                <span class="text-muted">Click image to change</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid">
                        <!-- Username Field -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-person"></i>
                                Username
                            </label>
                            <div class="input-group">
                                <input type="text" name="username" class="form-control" 
                                       value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>" 
                                       placeholder="Enter your username" required>
                                <span class="input-icon">
                                    <i class="bi bi-check-lg text-success"></i>
                                </span>
                            </div>
                            <div class="form-hint">This will be displayed to other users</div>
                        </div>

                        <!-- Profile Image Upload -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-image"></i>
                                Profile Image
                            </label>
                            <div class="file-upload-area" id="fileUploadArea">
                                <div class="file-upload-content">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                    <div class="file-upload-text">
                                        <span class="file-upload-title">Click to upload</span>
                                        <span class="file-upload-subtitle">JPG, PNG, GIF (Max 5MB)</span>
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
                                Additional Information
                            </label>
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Member since</span>
                                    <span class="info-value"><?= date('M Y', strtotime('-'.rand(1,12).' months')) ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Total Tasks</span>
                                    <span class="info-value"><?= $total ?></span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Completed</span>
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
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i>
                            Save Changes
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
                        <h5 class="modal-title">Edit Task</h5>
                        <p class="modal-subtitle">Update task details</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <form action="update.php" method="POST" class="modal-form">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-card-text"></i>
                                Task Name
                            </label>
                            <input type="text" name="task" class="form-control" 
                                   value="<?= htmlspecialchars($row['task']) ?>" 
                                   placeholder="Enter task name" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-tag"></i>
                                Category
                            </label>
                            <select name="category" class="form-control select-custom">
                                <option value="Umum" <?= $row['category']=="Umum"?'selected':'' ?>>Umum</option>
                                <option value="Sekolah" <?= $row['category']=="Sekolah"?'selected':'' ?>>Sekolah</option>
                                <option value="Pekerjaan" <?= $row['category']=="Pekerjaan"?'selected':'' ?>>Pekerjaan</option>
                                <option value="Private" <?= $row['category']=="Private"?'selected':'' ?>>Private</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-calendar"></i>
                                Deadline
                            </label>
                            <input type="date" name="deadline" class="form-control" 
                                   value="<?= $row['deadline'] ?>">
                            <div class="form-hint">Leave empty for no deadline</div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <div class="footer-actions">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i>
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i>
                            Update Task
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
                        <h5 class="modal-title">Upload Evidence</h5>
                        <p class="modal-subtitle">Add proof for: <?= htmlspecialchars($row['task']) ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <form action="upload_evidence.php" method="POST" enctype="multipart/form-data" class="modal-form">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-file-image"></i>
                            Select Evidence Image
                        </label>
                        
                        <div class="evidence-upload-area" id="evidenceUploadArea<?= $row['id'] ?>">
                            <div class="evidence-upload-content">
                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                <div class="evidence-upload-text">
                                    <span class="evidence-upload-title">Drop image here or click to browse</span>
                                    <span class="evidence-upload-subtitle">Supports: JPG, PNG, GIF • Max: 5MB</span>
                                </div>
                            </div>
                            <input type="file" name="evidence" class="evidence-upload-input" 
                                   accept="image/*" required 
                                   id="evidenceInput<?= $row['id'] ?>">
                        </div>
                        
                        <div class="evidence-preview" id="evidencePreview<?= $row['id'] ?>"></div>
                        
                        <div class="upload-guidelines">
                            <h6>Upload Guidelines:</h6>
                            <ul>
                                <li>Clear, readable images only</li>
                                <li>Maximum file size: 5MB</li>
                                <li>Supported formats: JPG, PNG, GIF</li>
                                <li>Image will be visible in gallery</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <div class="footer-actions">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i>
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="uploadBtn<?= $row['id'] ?>" disabled>
                            <i class="bi bi-cloud-arrow-up"></i>
                            Upload Evidence
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endwhile; ?>