<div class="card">
    <div class="todo-header">
        <h4>Batas Waktu Mendatang</h4>
        <small class="muted-sm">3 hari ke depan</small>
    </div>
    
    <div class="upcoming-section">
        <?php
        if ($upcoming_deadlines && mysqli_num_rows($upcoming_deadlines) > 0) {
            while ($deadline = mysqli_fetch_assoc($upcoming_deadlines)):
                $days_left = floor((strtotime($deadline['deadline']) - strtotime($today)) / (60 * 60 * 24));
                $is_urgent = $days_left <= 1;
        ?>
        <div class="deadline-item <?= $is_urgent ? 'urgent' : '' ?>">
            <div class="activity-icon" style="background: <?= $is_urgent ? 'var(--danger)' : 'var(--warning)' ?>">
                <i class="bi bi-clock"></i>
            </div>
            <div style="flex: 1;">
                <div style="font-weight: 500; font-size: 14px;"><?= htmlspecialchars($deadline['task']) ?></div>
                <div class="muted-sm" style="font-size: 12px;">
                    Jatuh tempo: <?= date('d M Y', strtotime($deadline['deadline'])) ?> 
                    (<?= $days_left == 0 ? 'Hari ini' : ($days_left == 1 ? 'Besok' : $days_left . ' hari lagi') ?>)
                </div>
            </div>
        </div>
        <?php
            endwhile;
        } else {
            echo '<div class="empty-state" style="padding: 20px;">
                    <i class="bi bi-calendar-check"></i>
                    <p class="muted-sm">Tidak ada batas waktu mendatang</p>
                  </div>';
        }
        ?>
    </div>
</div>
