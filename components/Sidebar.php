<aside class="sidebar" id="sidebar" aria-label="Sidebar">
    <div class="brand">
        <div class="logo"><i class="bi bi-check2-square"></i></div>
        <div>
            <h1>MyTugas</h1>
            <p class="muted-sm">Productivity reimagined</p>
        </div>
    </div>

    <div class="profile">
        <img alt="avatar" src="<?= htmlspecialchars($_SESSION['profile_image'] ? 'uploads/profile/' . $_SESSION['profile_image'] : 'uploads/profile/default.png') ?>">
        <div class="meta">
            <h4><?= htmlspecialchars($_SESSION['username'] ?? 'Pengguna') ?></h4>
            <small class="muted-sm">Member since <?= date('M Y', strtotime('-'.rand(1,12).' months')) ?></small>
        </div>
    </div>

    <div class="side-actions">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProfile">
            <i class="bi bi-pencil-square"></i>Edit Profile
        </button>
        <a class="btn btn-ghost" href="Login.php">
            <i class="bi bi-box-arrow-right"></i>Logout
        </a>
    </div>

    <nav class="nav" aria-label="Main navigation">
        <a href="#" class="active">
            <span><i class="bi bi-speedometer2"></i> Dashboard</span>
            <span class="muted-sm">Overview</span>
        </a>
        <a href="#todo">
            <span><i class="bi bi-list-task"></i> Tasks</span>
            <span class="muted-sm">List</span>
        </a>
        <a href="#gallery">
            <span><i class="bi bi-images"></i> Galery</span>
            <span class="muted-sm">Proof</span>
        </a>
        <a href="#" id="darkToggle">
            <span><i class="bi bi-moon-stars"></i> Toggle Dark</span>
            <span class="muted-sm">Mode</span>
        </a>
    </nav>

    <div class="stats">
        <div class="stat">
            <small class="muted-sm">Total Tasks</small>
            <h3><?= $total ?></h3>
        </div>
        <div class="stat">
            <small class="muted-sm">Completed</small>
            <h3><?= $done ?></h3>
        </div>
        <div class="stat">
            <small class="muted-sm">Pending</small>
            <h3><?= $notyet ?></h3>
        </div>
        <div class="stat">
            <small class="muted-sm">Today</small>
            <h3><?= $today_tasks ?></h3>
        </div>
    </div>

    <div class="progress-section">
        <div class="progress-header">
            <small class="muted-sm">Overall Progress</small>
            <strong><?= $progress ?>%</strong>
        </div>
        <div class="progress-compact" title="<?= $progress ?>%">
            <span style="width:<?= $progress ?>%"></span>
        </div>
        <div class="muted-sm" style="margin-top: 12px; text-align: center;">
            <?= $done ?> of <?= $total ?> Tasks completed
        </div>
    </div>
</aside>