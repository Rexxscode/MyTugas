<div class="card gallery-card" id="gallery">
    <div class="todo-header">
        <h4>Evidence Gallery</h4>
        <small class="muted-sm"><?= date('d M Y') ?></small>
    </div>

    <div class="gallery-grid">
        <?php
        $g = mysqli_query($conn, "SELECT id, evidence_image FROM todos WHERE user_id = $user_id AND evidence_image IS NOT NULL LIMIT 6");
        if(!$g || mysqli_num_rows($g) == 0){
            echo '<div class="empty-state" style="padding: 20px;">
                    <i class="bi bi-images"></i>
                    <p class="muted-sm">No evidence uploaded yet</p>
                  </div>';
        } else {
            while ($img = mysqli_fetch_assoc($g)):
                $imgPath = 'uploads/evidence/' . htmlspecialchars($img['evidence_image']);
        ?>
        <div style="position:relative;">
            <img src="<?= $imgPath ?>" alt="evidence">
            <a href="delete_evidence.php?id=<?= $img['id'] ?>" class="small-btn" style="position:absolute; right:8px; top:8px; background:var(--danger); color:white; border-radius:8px; padding:6px 8px" onclick="return confirm('Hapus gambar ini?')">
                <i class="bi bi-trash"></i>
            </a>
        </div>
        <?php
            endwhile;
        }
        ?>
    </div>
</div>