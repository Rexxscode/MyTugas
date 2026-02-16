<?php
require_once "bootstrap.php";
ensure_logged_in();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    app_redirect("Index.php");
}

verify_csrf_or_die($_POST['csrf_token'] ?? null);

$task = trim($_POST['task'] ?? '');
$cat = trim($_POST['category'] ?? 'Umum');
$deadline = trim($_POST['deadline'] ?? '');
$uid = (int) $_SESSION['user_id'];

$allowedCategories = ['Umum', 'Sekolah', 'Pekerjaan', 'Private'];
if (!in_array($cat, $allowedCategories, true)) {
    $cat = 'Umum';
}

if ($task === '') {
    redirect_with_message("Index.php", "error", "Tugas tidak boleh kosong");
}

if ($deadline !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline)) {
    redirect_with_message("Index.php", "error", "Format deadline tidak valid");
}

$taskEsc = mysqli_real_escape_string($conn, $task);
$catEsc = mysqli_real_escape_string($conn, $cat);
$deadlineSql = "NULL";

if ($deadline !== '') {
    $deadlineEsc = mysqli_real_escape_string($conn, $deadline);
    $deadlineSql = "'$deadlineEsc'";
}

mysqli_query(
    $conn,
    "INSERT INTO todos (task, category, deadline, user_id) VALUES ('$taskEsc', '$catEsc', $deadlineSql, $uid)"
);

redirect_with_message("Index.php", "success", "Tugas berhasil ditambahkan");
?>
