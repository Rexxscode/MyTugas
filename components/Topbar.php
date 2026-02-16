<div class="topbar">
    <div class="topbar-main">
        <!-- Mobile Hamburger -->
        <button class="hamburger" id="hamburger" aria-label="Buka/tutup sidebar">
            <i class="bi bi-list"></i>
        </button>

        <!-- Search and Filters -->
        <div class="search-container">
            <form method="GET" class="search-form" role="search" aria-label="Filter tugas">
                <!-- Search Input -->
                <div class="search-input-group">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           placeholder="Cari tugas..." 
                           value="<?= e($search) ?>" 
                           aria-label="Cari tugas">
                    <?php if ($search): ?>
                        <button type="button" class="search-clear" onclick="clearSearch()" aria-label="Hapus pencarian">
                            <i class="bi bi-x"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Filter Controls -->
                <div class="filter-controls">
                    <!-- Category Filter -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="bi bi-tag"></i>
                            <span class="filter-label-text">Kategori</span>
                        </label>
                        <select name="category" class="filter-select" aria-label="Filter berdasarkan kategori">
                            <option value="all">Semua Kategori</option>
                            <option value="Umum" <?= $category=="Umum"?'selected':'' ?>>Umum</option>
                            <option value="Sekolah" <?= $category=="Sekolah"?'selected':'' ?>>Sekolah</option>
                            <option value="Pekerjaan" <?= $category=="Pekerjaan"?'selected':'' ?>>Pekerjaan</option>
                            <option value="Private" <?= $category=="Private"?'selected':'' ?>>Pribadi</option>
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="bi bi-check-circle"></i>
                            <span class="filter-label-text">Status</span>
                        </label>
                        <select name="status" class="filter-select" aria-label="Filter berdasarkan status">
                            <option value="">Semua Status</option>
                            <option value="done" <?= $status=="done"?'selected':'' ?>>Selesai</option>
                            <option value="notyet" <?= $status=="notyet"?'selected':'' ?>>Belum Selesai</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="bi bi-sort-down"></i>
                            <span class="filter-label-text">Urutkan</span>
                        </label>
                        <select name="sort" class="filter-select" aria-label="Urutkan tugas">
                            <option value="newest" <?= $sort=="newest"?'selected':'' ?>>Terbaru</option>
                            <option value="oldest" <?= $sort=="oldest"?'selected':'' ?>>Terlama</option>
                            <option value="deadline_asc" <?= $sort=="deadline_asc"?'selected':'' ?>>Batas Waktu Terdekat</option>
                            <option value="deadline_desc" <?= $sort=="deadline_desc"?'selected':'' ?>>Batas Waktu Terjauh</option>
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <button class="btn btn-primary filter-btn" type="submit">
                        <i class="bi bi-funnel"></i>
                        <span class="btn-text">Terapkan</span>
                    </button>

                    <!-- Reset Filters -->
                    <?php if ($search || $category !== "" || $status !== "" || $sort !== "newest"): ?>
                        <a href="?" class="btn btn-ghost reset-btn" aria-label="Reset semua filter">
                            <i class="bi bi-arrow-clockwise"></i>
                            <span class="btn-text">Atur Ulang</span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- User Actions -->
    <div class="user-actions">
        <!-- Welcome Message -->
        <div class="welcome-message">
            <div class="welcome-icon">
                <i class="bi bi-emoji-smile"></i>
            </div>
            <div class="welcome-text">
                <span class="welcome-greeting">Selamat datang kembali,</span>
                <span class="username"><?= e($_SESSION['username'] ?? 'Pengguna') ?></span>
            </div>
        </div>

        <!-- Add Task Button -->
        <button class="btn btn-primary add-task-btn" onclick="focusAddTask()">
            <i class="bi bi-plus-lg"></i>
            <span class="btn-text">Tambah Tugas</span>
        </button>
    </div>
</div>
