<?php
session_start();
include "config.php";

$id = $_SESSION['user_id'];
$username = trim($_POST['username']);

// 1. CEK DUPLIKAT USERNAME MILIK USER LAIN
$cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' AND id!='$id'");
if (mysqli_num_rows($cek) > 0) {
    die("Username sudah digunakan user lain.");
}

// 2. HANDLE UPLOAD FOTO
$filename = null;

if (!empty($_FILES['profile_image']['name'])) {

    $tmp  = $_FILES['profile_image']['tmp_name'];
    $name = time() . "_" . basename($_FILES['profile_image']['name']);

    // Simpan ke folder
    move_uploaded_file($tmp, "uploads/profile/" . $name);

    $filename = $name;

    // Update foto ke database
    mysqli_query($conn, "UPDATE users SET profile_image='$filename' WHERE id=$id");

    // Update session foto
    $_SESSION['profile_image'] = $filename;
}

// 3. UPDATE USERNAME
mysqli_query($conn, "UPDATE users SET username='$username' WHERE id=$id");

// 4. UPDATE SESSION USERNAME
$_SESSION['username'] = $username;

// 5. KEMBALI KE DASHBOARD
header("Location: index.php");
exit;
?>
