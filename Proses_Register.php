<?php
require_once "bootstrap.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_die($_POST['csrf_token'] ?? null, "Register.php");

    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');

    if ($u === "" || $p === "") {
        redirect_with_message("Register.php", "error", "Harap isi semua field");
    }

    if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $u)) {
        redirect_with_message("Register.php", "error", "Username harus 3-30 karakter (huruf/angka/._-)");
    }

    if (strlen($p) < 6) {
        redirect_with_message("Register.php", "error", "Password minimal 6 karakter");
    }

    $uEsc = mysqli_real_escape_string($conn, $u);
    $pHash = password_hash($p, PASSWORD_DEFAULT);
    $pEsc = mysqli_real_escape_string($conn, $pHash);

    // Cek username apakah sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$uEsc'");
    if (mysqli_num_rows($cek) > 0) {
        redirect_with_message("Register.php", "error", "Username sudah digunakan");
    }

    // Simpan user baru
    mysqli_query($conn, "
        INSERT INTO users (username, password, profile_image)
        VALUES ('$uEsc', '$pEsc', NULL)
    ");

    // Ambil ID user yang baru dibuat
    $newId = mysqli_insert_id($conn);

    // Buat session (AUTO LOGIN setelah register)
    $_SESSION['user_id'] = $newId;
    $_SESSION['username'] = $uEsc;
    $_SESSION['profile_image'] = null;

    // Masuk ke index
    redirect_with_message("Index.php", "success", "Akun berhasil dibuat");
}

app_redirect("Register.php");
?>
