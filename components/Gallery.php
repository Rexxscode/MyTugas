<div class="card gallery-card" id="gallery">
    <div class="todo-header">
        <h4>Galeri Bukti</h4>
        <small class="muted-sm"><?= date('d M Y') ?></small>
    </div>

    <div class="gallery-grid">
        <?php
        $g = mysqli_query($conn, "SELECT id, evidence_image FROM todos WHERE user_id = $user_id AND evidence_image IS NOT NULL LIMIT 6");
        if(!$g || mysqli_num_rows($g) == 0){
            echo '<div class="empty-state" style="padding: 20px;">
                    <i class="bi bi-images"></i>
                    <p class="muted-sm">Belum ada bukti yang diunggah</p>
                  </div>';
        } else {
            while ($img = mysqli_fetch_assoc($g)):
                $imgPath = 'uploads/evidence/' . ($img['evidence_image'] ?? '');
        ?>
        <div style="position:relative;">
            <img src="<?= e($imgPath) ?>" alt="bukti">
            <form action="delete_evidence.php" method="POST" style="position:absolute; right:8px; top:8px;" onsubmit="return confirm('Hapus gambar ini?')">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int) $img['id'] ?>">
                <button type="submit" class="small-btn" style="background:var(--danger); color:white; border-radius:8px; padding:6px 8px">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
        <?php
            endwhile;
        }
        ?>
    </div>
</div>
