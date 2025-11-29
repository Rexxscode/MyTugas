<?php
include "config.php";
session_start();

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Hanya hapus task milik user yang login
mysqli_query($conn, "DELETE FROM todos WHERE id=$id AND user_id=$user_id");

header("Location: index.php");
exit;
?>