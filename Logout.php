<?php
require_once "bootstrap.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    app_redirect("Index.php");
}

verify_csrf_or_die($_POST['csrf_token'] ?? null, "Index.php");

session_unset();
session_destroy();
redirect_with_message("Login.php", "success", "Anda berhasil logout");
?>
