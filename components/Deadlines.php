<div class="card">
    <div class="todo-header">
        <h4>Upcoming Deadlines</h4>
        <small class="muted-sm">Next 3 days</small>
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
                    Due: <?= date('M j, Y', strtotime($deadline['deadline'])) ?> 
                    (<?= $days_left == 0 ? 'Today' : ($days_left == 1 ? 'Tomorrow' : $days_left . ' days') ?>)
                </div>
            </div>
        </div>
        <?php
            endwhile;
        } else {
            echo '<div class="empty-state" style="padding: 20px;">
                    <i class="bi bi-calendar-check"></i>
                    <p class="muted-sm">No upcoming deadlines</p>
                  </div>';
        }
        ?>
    </div>
</div>