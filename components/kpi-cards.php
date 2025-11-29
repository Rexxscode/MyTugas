<div class="kpis">
    <div class="kpi">
        <h4><i class="bi bi-list-check"></i> Total Tasks</h4>
        <div class="value"><?= $total ?></div>
        <div class="muted-sm">All registered tasks</div>
    </div>
    <div class="kpi">
        <h4><i class="bi bi-check-circle"></i> Completed</h4>
        <div class="value"><?= $done ?></div>
        <div class="muted-sm">Successfully finished</div>
    </div>
    <div class="kpi">
        <h4><i class="bi bi-clock"></i> Pending</h4>
        <div class="value"><?= $notyet ?></div>
        <div class="muted-sm">Awaiting completion</div>
    </div>
</div>