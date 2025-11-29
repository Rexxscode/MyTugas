<?php
include "config.php";
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$id = $_POST['id'];
$user_id = $_SESSION['user_id'];

// ambil status sekarang
$q = mysqli_query($conn, "SELECT status FROM todos WHERE id=$id");
$data = mysqli_fetch_assoc($q);
$newStatus = ($data['status'] == 1) ? 0 : 1;

// Hanya toggle status task milik user yang login
mysqli_query($conn, 
    "UPDATE todos SET status = NOT status WHERE id=$id AND user_id=$user_id"
);

header("Location: index.php");
exit;
?>
