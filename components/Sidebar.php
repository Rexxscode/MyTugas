<aside class="sidebar" id="sidebar" aria-label="Sidebar">
    <div class="brand">
        <div class="logo"><i class="bi bi-check2-square"></i></div>
        <div>
            <h1>MyTugas</h1>
            <p class="muted-sm">Produktivitas dalam satu tempat</p>
        </div>
    </div>

    <div class="profile">
        <img alt="avatar" src="<?= e($_SESSION['profile_image'] ? 'uploads/profile/' . $_SESSION['profile_image'] : 'uploads/profile/default.png') ?>">
        <div class="meta">
            <h4><?= e($_SESSION['username'] ?? 'Pengguna') ?></h4>
            <small class="muted-sm">Ruang Kerja Pribadi</small>
        </div>
    </div>

    <div class="side-actions">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProfile">
            <i class="bi bi-pencil-square"></i> Edit Profil
        </button>
        <form action="Logout.php" method="POST" style="flex:1; min-width:130px;">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button class="btn btn-ghost" type="submit" style="width:100%;">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>

    <nav class="nav" aria-label="Navigasi utama">
        <a href="#" class="active">
            <span><i class="bi bi-speedometer2"></i> Dasbor</span>
            <span class="muted-sm">Ringkasan</span>
        </a>
        <a href="#todo">
            <span><i class="bi bi-list-task"></i> Tugas</span>
            <span class="muted-sm">Daftar</span>
        </a>
        <a href="#gallery">
            <span><i class="bi bi-images"></i> Galeri</span>
            <span class="muted-sm">Bukti</span>
        </a>
        <a href="#" id="darkToggle">
            <span><i class="bi bi-moon-stars"></i> Ganti Tema</span>
            <span class="muted-sm">Gelap/Terang</span>
        </a>
    </nav>

    <div class="stats">
        <div class="stat">
            <small class="muted-sm">Total Tugas</small>
            <h3><?= $total ?></h3>
        </div>
        <div class="stat">
            <small class="muted-sm">Selesai</small>
            <h3><?= $done ?></h3>
        </div>
        <div class="stat">
            <small class="muted-sm">Belum Selesai</small>
            <h3><?= $notyet ?></h3>
        </div>
        <div class="stat">
            <small class="muted-sm">Hari Ini</small>
            <h3><?= $today_tasks ?></h3>
        </div>
    </div>

    <div class="progress-section">
        <div class="progress-header">
            <small class="muted-sm">Progres Keseluruhan</small>
            <strong><?= $progress ?>%</strong>
        </div>
        <div class="progress-compact" title="<?= $progress ?>%">
            <span style="width:<?= $progress ?>%"></span>
        </div>
        <div class="muted-sm" style="margin-top: 12px; text-align: center;">
            <?= $done ?> dari <?= $total ?> tugas selesai
        </div>
    </div>
</aside>
