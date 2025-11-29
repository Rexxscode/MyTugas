<?php
include "config.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $u = trim($_POST['username']);
    $p = trim($_POST['password']);

    if ($u === "" || $p === "") {
        header("Location: register.php?error=Harap isi semua field");
        exit;
    }

    // Cek username apakah sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$u'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: register.php?error=Username sudah digunakan");
        exit;
    }

    // Simpan user baru
    mysqli_query($conn, "
        INSERT INTO users (username, password, profile_image)
        VALUES ('$u', '$p', NULL)
    ");

    // Ambil ID user yang baru dibuat
    $newId = mysqli_insert_id($conn);

    // Buat session (AUTO LOGIN setelah register)
    $_SESSION['user_id'] = $newId;
    $_SESSION['username'] = $u;
    $_SESSION['profile_image'] = null;

    // Masuk ke index
    header("Location: index.php");
    exit;
}
?>
