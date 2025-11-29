<div class="card">
    <div class="todo-header">
        <h4>Recent Activity</h4>
        <small class="muted-sm">Latest updates</small>
    </div>
    
    <div class="activity-list">
        <?php
        if ($recent_activities && mysqli_num_rows($recent_activities) > 0) {
            while ($activity = mysqli_fetch_assoc($recent_activities)):
                $icon = $activity['status'] ? 'bi-check-circle' : 'bi-clock';
                $color = $activity['status'] ? 'var(--success)' : 'var(--warning)';
        ?>
        <div class="activity-item">
            <div class="activity-icon" style="background: <?= $color ?>">
                <i class="bi <?= $icon ?>"></i>
            </div>
            <div style="flex: 1;">
                <div style="font-weight: 500; font-size: 14px;"><?= htmlspecialchars($activity['task']) ?></div>
                <div class="muted-sm" style="font-size: 12px;">
                    <?= date('M j, g:i A', strtotime($activity['created_at'])) ?>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        } else {
            echo '<div class="empty-state" style="padding: 20px;">
                    <i class="bi bi-activity"></i>
                    <p class="muted-sm">No recent activity</p>
                  </div>';
        }
        ?>
    </div>
</div>