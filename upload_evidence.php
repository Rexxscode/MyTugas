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
    redirect_with_message("Index.php", "error", "Tugas tidak valid");
}

if (!empty($_FILES['evidence']['name'])) {
    $tmp = $_FILES['evidence']['tmp_name'];
    $ext = strtolower(pathinfo($_FILES['evidence']['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $allowedExt, true)) {
        redirect_with_message("Index.php", "error", "Format bukti tidak didukung");
    }

    if ($_FILES['evidence']['size'] > 5 * 1024 * 1024) {
        redirect_with_message("Index.php", "error", "Ukuran bukti maksimal 5MB");
    }

    $name = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['evidence']['name']));
    $nameEsc = mysqli_real_escape_string($conn, $name);

    if (!move_uploaded_file($tmp, "uploads/evidence/" . $name)) {
        redirect_with_message("Index.php", "error", "Gagal upload bukti");
    }

    mysqli_query(
        $conn,
        "UPDATE todos SET evidence_image='$nameEsc' WHERE id=$id AND user_id=$user_id"
    );
}

redirect_with_message("Index.php", "success", "Bukti berhasil diupload");
