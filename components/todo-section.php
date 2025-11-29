<div class="card todo-card" id="todo">
    <div class="todo-header">
        <div>
            <h3>Task Management</h3>
            <small class="muted-sm">Organize your daily activities efficiently</small>
        </div>
        <div class="muted-sm">Progress: <strong><?= $progress ?>%</strong></div>
    </div>

    <!-- Add form -->
    <form action="add.php" method="POST" class="add-form">
        <div>
            <label class="muted-sm">Task Name</label>
            <input id="addFocus" name="task" type="text" placeholder="What needs to be done?" required />
        </div>
        <div>
            <label class="muted-sm">Category</label>
            <select name="category">
                <option>Umum</option>
                <option>Sekolah</option>
                <option>Pekerjaan</option>
                <option>Private</option>
            </select>
        </div>
        <div>
            <label class="muted-sm">Deadline</label>
            <input type="date" name="deadline" />
        </div>
        <div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Task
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
            $taskClasses = "task slide-up";
            if ($deadline && $deadline < $today) $taskClasses .= " overdue";
            elseif ($deadline && $deadline <= date('Y-m-d', strtotime('+1 day'))) $taskClasses .= " near";
            $badgeClass = strtolower($row['category'] ?? 'umum');
            $badgeClass = in_array($badgeClass, ['umum','sekolah','pekerjaan','private']) ? $badgeClass : 'umum';
        ?>
        <div class="<?= $taskClasses ?>">
            <div class="left">
                <form action="toggle.php" method="POST" style="margin:0;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button class="small-btn" type="submit" title="Toggle completion">
                        <?= $row_status ? '<i class="bi bi-check-circle-fill" style="color: var(--success);"></i>' : '<i class="bi bi-circle"></i>' ?>
                    </button>
                </form>

                <div style="min-width:0; flex: 1;">
                    <div class="title" style="text-decoration:<?= $row_status ? 'line-through' : 'none' ?>; color:<?= $row_status ? '#94a3b8' : 'inherit' ?>;">
                        <?= htmlspecialchars($row['task']) ?>
                    </div>
                    <div class="meta">
                        <span class="badge <?= $badgeClass ?>">
                            <i class="bi bi-tag"></i><?= htmlspecialchars($row['category']) ?>
                        </span>
                        <span class="muted-sm">
                            <i class="bi bi-calendar"></i> Deadline: <?= $deadline ?: 'No deadline' ?>
                        </span>
                        <?php if ($row_status): ?>
                            <span class="muted-sm">
                                <i class="bi bi-check-circle"></i> Completed
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="actions">
                <button class="small-btn" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">
                    <i class="bi bi-pencil"></i> Edit
                </button>
                <a class="small-btn" href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus tugas ini?')">
                    <i class="bi bi-trash"></i> Hapus
                </a>
                <button class="small-btn" data-bs-toggle="modal" data-bs-target="#evidenceModal<?= $row['id'] ?>">
                    <i class="bi bi-image"></i> Bukti
                </button>
            </div>
        </div>
        <?php endwhile; ?>

        <?php if (!$has): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4>No tasks found</h4>
                <p class="muted-sm">Get started by adding your first task using the form above.</p>
            </div>
        <?php endif; ?>
    </div>
</div>