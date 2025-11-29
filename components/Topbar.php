<div class="topbar">
    <div class="topbar-main">
        <!-- Mobile Hamburger -->
        <button class="hamburger" id="hamburger" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <!-- Search and Filters -->
        <div class="search-container">
            <form method="GET" class="search-form" role="search" aria-label="Filter tasks">
                <!-- Search Input -->
                <div class="search-input-group">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           placeholder="Search tasks..." 
                           value="<?= htmlspecialchars($search) ?>" 
                           aria-label="Search tasks">
                    <?php if ($search): ?>
                        <button type="button" class="search-clear" onclick="clearSearch()" aria-label="Clear search">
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
                            <span class="filter-label-text">Category</span>
                        </label>
                        <select name="category" class="filter-select" aria-label="Filter by category">
                            <option value="all">All Categories</option>
                            <option value="Umum" <?= $category=="Umum"?'selected':'' ?>>Umum</option>
                            <option value="Sekolah" <?= $category=="Sekolah"?'selected':'' ?>>Sekolah</option>
                            <option value="Pekerjaan" <?= $category=="Pekerjaan"?'selected':'' ?>>Pekerjaan</option>
                            <option value="Private" <?= $category=="Private"?'selected':'' ?>>Private</option>
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="filter-group">
                        <label class="filter-label">
                            <i class="bi bi-check-circle"></i>
                            <span class="filter-label-text">Status</span>
                        </label>
                        <select name="status" class="filter-select" aria-label="Filter by status">
                            <option value="">All Status</option>
                            <option value="done" <?= $status=="done"?'selected':'' ?>>Completed</option>
                            <option value="notyet" <?= $status=="notyet"?'selected':'' ?>>Pending</option>
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <button class="btn btn-primary filter-btn" type="submit">
                        <i class="bi bi-funnel"></i>
                        <span class="btn-text">Apply</span>
                    </button>

                    <!-- Reset Filters -->
                    <?php if ($search || $category !== "" || $status !== ""): ?>
                        <a href="?" class="btn btn-ghost reset-btn" aria-label="Reset all filters">
                            <i class="bi bi-arrow-clockwise"></i>
                            <span class="btn-text">Reset</span>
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
                <span class="welcome-greeting">Welcome back,</span>
                <span class="username"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></span>
            </div>
        </div>

        <!-- Add Task Button -->
        <button class="btn btn-primary add-task-btn" onclick="focusAddTask()">
            <i class="bi bi-plus-lg"></i>
            <span class="btn-text">Add Task</span>
        </button>
    </div>
</div>