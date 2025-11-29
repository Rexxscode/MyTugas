<?php
include "config.php";
session_start();

$id   = $_POST['id'];
$task = $_POST['task'];
$category = $_POST['category'];
$deadline = $_POST['deadline'];
$user_id = $_SESSION['user_id'];

// Hanya update task milik user yang login
mysqli_query($conn, 
    "UPDATE todos SET task='$task', category='$category', deadline='$deadline' 
     WHERE id=$id AND user_id=$user_id"
);

header("Location: index.php");
exit;
?>