<?php
require_once "bootstrap.php";
ensure_logged_in();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    app_redirect("Index.php");
}

verify_csrf_or_die($_POST['csrf_token'] ?? null);

$id = (int) ($_POST['id'] ?? 0);
$user_id = (int) $_SESSION['user_id'];

if ($id <= 0) {
    redirect_with_message("Index.php", "error", "Bukti tidak valid");
}

// ambil nama file
$q = mysqli_query($conn, "SELECT evidence_image FROM todos WHERE id=$id AND user_id=$user_id");
$data = mysqli_fetch_assoc($q);

// jika ada file, hapus fisiknya
if ($data && $data['evidence_image']) {
    $file = "uploads/evidence/" . $data['evidence_image'];
    if (file_exists($file)) {
        unlink($file);
    }
}

// hapus dari database
mysqli_query($conn, "UPDATE todos SET evidence_image=NULL WHERE id=$id AND user_id=$user_id");

redirect_with_message("Index.php", "success", "Bukti berhasil dihapus");
?>
