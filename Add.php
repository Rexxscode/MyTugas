<?php
include "config.php";
session_start();

$task = $_POST['task'];
$cat  = $_POST['category'];
$dl   = $_POST['deadline'];
$uid  = $_SESSION['user_id'];

mysqli_query($conn, 
    "INSERT INTO todos (task, category, deadline, user_id) 
     VALUES ('$task', '$cat', '$dl', $uid)"
);

header("Location: index.php");
exit;
?>