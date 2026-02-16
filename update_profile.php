<?php
require_once "bootstrap.php";
ensure_logged_in();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    app_redirect("Index.php");
}

verify_csrf_or_die($_POST['csrf_token'] ?? null);

$id = (int) $_SESSION['user_id'];
$username = trim($_POST['username'] ?? '');

if ($username === '') {
    redirect_with_message("Index.php", "error", "Username tidak boleh kosong");
}

if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
    redirect_with_message("Index.php", "error", "Username harus 3-30 karakter (huruf/angka/._-)");
}

$usernameEsc = mysqli_real_escape_string($conn, $username);

// 1. CEK DUPLIKAT USERNAME MILIK USER LAIN
$cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$usernameEsc' AND id!=$id");
if (mysqli_num_rows($cek) > 0) {
    redirect_with_message("Index.php", "error", "Username sudah digunakan");
}

// 2. HANDLE UPLOAD FOTO
$filename = null;

if (!empty($_FILES['profile_image']['name'])) {

    $tmp  = $_FILES['profile_image']['tmp_name'];
    $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowedExt, true)) {
        redirect_with_message("Index.php", "error", "Format gambar tidak didukung");
    }

    if ($_FILES['profile_image']['size'] > 5 * 1024 * 1024) {
        redirect_with_message("Index.php", "error", "Ukuran gambar maksimal 5MB");
    }

    $name = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['profile_image']['name']));

    // Simpan ke folder
    if (!move_uploaded_file($tmp, "uploads/profile/" . $name)) {
        redirect_with_message("Index.php", "error", "Gagal upload foto profil");
    }

    $filename = $name;
    $filenameEsc = mysqli_real_escape_string($conn, $filename);

    // Update foto ke database
    mysqli_query($conn, "UPDATE users SET profile_image='$filenameEsc' WHERE id=$id");

    // Update session foto
    $_SESSION['profile_image'] = $filename;
}

// 3. UPDATE USERNAME
mysqli_query($conn, "UPDATE users SET username='$usernameEsc' WHERE id=$id");

// 4. UPDATE SESSION USERNAME
$_SESSION['username'] = $username;

// 5. KEMBALI KE DASHBOARD
redirect_with_message("Index.php", "success", "Profil berhasil diperbarui");
?>
