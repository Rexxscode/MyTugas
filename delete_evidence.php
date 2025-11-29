<?php
session_start();
include "config.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// ambil nama file
$q = mysqli_query($conn, "SELECT evidence_image FROM todos WHERE id=$id");
$data = mysqli_fetch_assoc($q);

// jika ada file, hapus fisiknya
if ($data && $data['evidence_image']) {
    $file = "uploads/evidence/" . $data['evidence_image'];
    if (file_exists($file)) {
        unlink($file);
    }
}

// hapus dari database
mysqli_query($conn, "UPDATE todos SET evidence_image=NULL WHERE id=$id");

header("Location: index.php");
exit;
?>
