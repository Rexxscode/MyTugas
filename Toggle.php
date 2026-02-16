<?php
require_once "bootstrap.php";
ensure_logged_in();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    app_redirect("Index.php");
}

verify_csrf_or_die($_POST['csrf_token'] ?? null);

$id = (int) ($_POST['id'] ?? 0);
$user_id = (int) $_SESSION['user_id'];

if ($id > 0) {
    mysqli_query(
        $conn,
        "UPDATE todos SET status = IF(status=1, 0, 1) WHERE id=$id AND user_id=$user_id"
    );
}

redirect_with_message("Index.php", "success", "Status tugas diperbarui");
?>
