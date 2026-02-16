<div class="card todo-card" id="todo">
    <div class="todo-header">
        <div>
            <h3>Manajemen Tugas</h3>
            <small class="muted-sm">Atur aktivitas harian dengan lebih efisien</small>
        </div>
        <div class="muted-sm">
            Menampilkan <strong><?= $filtered_count ?></strong> tugas | Progres: <strong><?= $progress ?>%</strong>
        </div>
    </div>

    <!-- Add form -->
    <form action="Add.php" method="POST" class="add-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div>
            <label class="muted-sm">Nama Tugas</label>
            <input id="addFocus" name="task" type="text" placeholder="Apa yang perlu dikerjakan?" required />
        </div>
        <div>
            <label class="muted-sm">Kategori</label>
            <select name="category">
                <option>Umum</option>
                <option>Sekolah</option>
                <option>Pekerjaan</option>
                <option value="Private">Pribadi</option>
            </select>
        </div>
        <div>
            <label class="muted-sm">Batas Waktu</label>
            <input type="date" name="deadline" />
        </div>
        <div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Tugas
            </button>
        </div>
    </form>

    <!-- Tasks -->
    <div class="tasks">
        <?php
        // Ensure fresh pointer
        if ($result && mysqli_num_rows($result) > 0) mysqli_data_seek($result, 0);
        $has = false;
        while ($row = mysqli_fetch_assoc($result)):
            $has = true;
            $deadline = $row['deadline'];
            $today = date('Y-m-d');
            $row_status = (int)$row['status'];
            $deadlineLabel = $deadline ? date('d M Y', strtotime($deadline)) : 'Tanpa deadline';
            $taskClasses = "task slide-up";
            if ($deadline && $deadline < $today) $taskClasses .= " overdue";
            elseif ($deadline && $deadline <= date('Y-m-d', strtotime('+1 day'))) $taskClasses .= " near";
            $badgeClass = strtolower($row['category'] ?? 'umum');
            $badgeClass = in_array($badgeClass, ['umum','sekolah','pekerjaan','private']) ? $badgeClass : 'umum';
            $categoryLabel = ($row['category'] ?? '') === 'Private' ? 'Pribadi' : ($row['category'] ?? 'Umum');
        ?>
        <div class="<?= $taskClasses ?>">
            <div class="left">
                <form action="Toggle.php" method="POST" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button class="small-btn" type="submit" title="Ubah status selesai">
                        <?= $row_status ? '<i class="bi bi-check-circle-fill" style="color: var(--success);"></i>' : '<i class="bi bi-circle"></i>' ?>
                    </button>
                </form>

                <div style="min-width:0; flex: 1;">
                    <div class="title" style="text-decoration:<?= $row_status ? 'line-through' : 'none' ?>; color:<?= $row_status ? '#94a3b8' : 'inherit' ?>;">
                        <?= e($row['task']) ?>
                    </div>
                    <div class="meta">
                        <span class="badge <?= $badgeClass ?>">
                            <i class="bi bi-tag"></i><?= e($categoryLabel) ?>
                        </span>
                        <span class="muted-sm">
                            <i class="bi bi-calendar"></i> Batas waktu: <?= e($deadlineLabel) ?>
                        </span>
                        <?php if ($row_status): ?>
                            <span class="muted-sm">
                                <i class="bi bi-check-circle"></i> Selesai
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="actions">
                <button class="small-btn" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">
                    <i class="bi bi-pencil"></i> Ubah
                </button>
                <form action="Delete.php" method="POST" class="inline-form" onsubmit="return confirm('Hapus tugas ini?')">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                    <button class="small-btn danger-btn" type="submit">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
                <button class="small-btn" data-bs-toggle="modal" data-bs-target="#evidenceModal<?= $row['id'] ?>">
                    <i class="bi bi-image"></i> Bukti
                </button>
            </div>
        </div>
        <?php endwhile; ?>

        <?php if (!$has): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4>Tidak ada tugas ditemukan</h4>
                <p class="muted-sm">Mulai dengan menambahkan tugas pertama melalui formulir di atas.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
