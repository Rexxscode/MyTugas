<?php
include "config.php";

$id = $_POST['id'];

// Pastikan file ada
if (!empty($_FILES['evidence']['name'])) {

    $tmp  = $_FILES['evidence']['tmp_name'];
    $name = time() . "_" . basename($_FILES['evidence']['name']);

    move_uploaded_file($tmp, "uploads/evidence/" . $name);

    mysqli_query($conn, "
        UPDATE todos 
        SET evidence_image='$name' 
        WHERE id=$id
    ");
}

header("Location: index.php");
exit;
