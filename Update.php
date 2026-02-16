<?php
require_once "bootstrap.php";
ensure_logged_in();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    app_redirect("Index.php");
}

verify_csrf_or_die($_POST['csrf_token'] ?? null);

$id = (int) ($_POST['id'] ?? 0);
$task = trim($_POST['task'] ?? '');
$category = trim($_POST['category'] ?? '');
$deadline = trim($_POST['deadline'] ?? '');
$user_id = (int) $_SESSION['user_id'];

$allowedCategories = ['Umum', 'Sekolah', 'Pekerjaan', 'Private'];
if (!in_array($category, $allowedCategories, true)) {
    $category = 'Umum';
}

if ($id <= 0 || $task === '') {
    redirect_with_message("Index.php", "error", "Data tugas tidak valid");
}

if ($deadline !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline)) {
    redirect_with_message("Index.php", "error", "Format deadline tidak valid");
}

$taskEsc = mysqli_real_escape_string($conn, $task);
$categoryEsc = mysqli_real_escape_string($conn, $category);
$deadlineSql = "NULL";
if ($deadline !== '') {
    $deadlineEsc = mysqli_real_escape_string($conn, $deadline);
    $deadlineSql = "'$deadlineEsc'";
}

mysqli_query(
    $conn,
    "UPDATE todos SET task='$taskEsc', category='$categoryEsc', deadline=$deadlineSql WHERE id=$id AND user_id=$user_id"
);

redirect_with_message("Index.php", "success", "Tugas berhasil diperbarui");
?>
