<?php
require_once "bootstrap.php";

if (!empty($_SESSION['user_id'])) {
    app_redirect("Index.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_die($_POST['csrf_token'] ?? null, "Login.php");

    $u = trim($_POST['username'] ?? '');
    $p = trim($_POST['password'] ?? '');

    if ($u === '' || $p === '') {
        redirect_with_message("Login.php", "error", "Username dan password wajib diisi");
    }

    $uEsc = mysqli_real_escape_string($conn, $u);
    $cek = mysqli_query($conn, "SELECT id, username, password, profile_image FROM users WHERE username='$uEsc' LIMIT 1");
    $row = mysqli_fetch_assoc($cek);

    if (!$row) {
        redirect_with_message("Login.php", "error", "Username atau password salah");
    }

    $dbPassword = (string) ($row['password'] ?? '');
    $isValid = false;

    if (password_get_info($dbPassword)['algo'] !== 0) {
        $isValid = password_verify($p, $dbPassword);
    } else {
        $isValid = hash_equals($dbPassword, $p);
        if ($isValid) {
            $newHash = password_hash($p, PASSWORD_DEFAULT);
            $newHashEsc = mysqli_real_escape_string($conn, $newHash);
            $uid = (int) $row['id'];
            mysqli_query($conn, "UPDATE users SET password='$newHashEsc' WHERE id=$uid");
        }
    }

    if (!$isValid) {
        redirect_with_message("Login.php", "error", "Username atau password salah");
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['profile_image'] = $row['profile_image'] ?? null;

    redirect_with_message("Index.php", "success", "Login berhasil. Selamat datang kembali");
}

$message = $_GET['message'] ?? '';
$type = $_GET['type'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - MyTugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #06b6d4;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --radius: 16px;
            --shadow: 0 20px 40px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Manrope', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Background Animation */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
            animation: float 6s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            transition: var(--transition);
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }

        .login-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 40px 30px 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 10s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .BOLD {
            color: #E6F1FF;
        }
        .logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 1;
        }

        .login-header h1 {
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 1.8rem;
            position: relative;
            z-index: 1;
        }

        .login-header p {
            opacity: 0.9;
            font-size: 0.95rem;
            position: relative;
            z-index: 1;
        }

        .card-body {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .input-group {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            transition: var(--transition);
            border: 2px solid #e2e8f0;
        }

        .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .input-group-text {
            background: #f8fafc;
            border: none;
            padding: 12px 16px;
            color: var(--gray);
            transition: var(--transition);
        }

        .input-group:focus-within .input-group-text {
            color: var(--primary);
            background: #f1f5f9;
        }

        .form-control {
            border: none;
            padding: 12px 16px;
            background: #ffffff;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            box-shadow: none;
            background: #fefefe;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .password-toggle {
            background: transparent;
            border: none;
            color: var(--gray);
            padding: 12px 16px;
            cursor: pointer;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary);
            background: #f1f5f9;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 14px 20px;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 12px;
            transition: var(--transition);
            width: 100%;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            color: var(--gray);
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }

        .register-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .register-link a:hover {
            color: var(--primary-dark);
        }

        .register-link a:hover::after {
            width: 100%;
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 12px 16px;
            margin-bottom: 1.5rem;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .features {
            display: flex;
            justify-content: space-around;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }

        .feature {
            text-align: center;
            color: var(--gray);
        }

        .feature i {
            font-size: 1.5rem;
            margin-bottom: 8px;
            color: var(--primary);
        }

        .feature span {
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                max-width: 400px;
            }
            
            .login-header {
                padding: 30px 25px 25px;
            }
            
            .card-body {
                padding: 30px 25px;
            }
            
            .logo {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
                align-items: flex-start;
                min-height: 100dvh;
            }
            
            .login-container {
                max-width: 100%;
                margin-top: 40px;
            }
            
            .login-header {
                padding: 25px 20px 20px;
            }
            
            .card-body {
                padding: 25px 20px;
            }
            
            .logo {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
            
            .login-header h1 {
                font-size: 1.5rem;
            }
            
            .features {
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 360px) {
            .login-header {
                padding: 20px 15px 15px;
            }
            
            .card-body {
                padding: 20px 15px;
            }
            
            .form-control, .input-group-text, .password-toggle {
                padding: 10px 12px;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .login-card {
                background: rgba(30, 41, 59, 0.95);
                color: #e2e8f0;
            }
            
            .form-label {
                color: #e2e8f0;
            }
            
            .input-group {
                border-color: #475569;
            }
            
            .input-group-text {
                background: #1e293b;
                color: #94a3b8;
            }
            
            .form-control {
                background: #1e293b;
                color: #e2e8f0;
            }
            
            .form-control::placeholder {
                color: #64748b;
            }
            
            .register-link {
                color: #94a3b8;
            }
            
            .features {
                border-top-color: #475569;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h1>Selamat Datang di <span class="BOLD">MyTugas</span></h1>
                <p>Masuk ke akun <span class="BOLD">MyTugas</span> Anda</p>
            </div>

            <div class="card-body">
                <?php if ($message !== ''): ?>
                <div class="alert alert-<?= $type === 'success' ? 'success' : ($type === 'warning' ? 'warning' : 'danger') ?> d-flex align-items-center" role="alert">
                    <i class="bi <?= $type === 'success' ? 'bi-check-circle-fill' : ($type === 'warning' ? 'bi-exclamation-circle-fill' : 'bi-exclamation-triangle-fill') ?> me-2"></i>
                    <div><?= e($message) ?></div>
                </div>
                <?php endif; ?>

                <form method="POST" id="loginForm">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-person"></i>
                            Nama Pengguna
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>
                            <input 
                                type="text" 
                                name="username" 
                                class="form-control"
                                placeholder="Masukkan nama pengguna"
                                value="<?= e($_POST['username'] ?? '') ?>"
                                required
                                autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-shield-lock"></i>
                            Kata Sandi
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input 
                                id="passwordInput"
                                type="password" 
                                name="password" 
                                class="form-control"
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password">
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Masuk
                    </button>

                    <div class="register-link">
                        Belum punya akun?
                        <a href="Register.php">Daftar di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordToggle = document.getElementById('passwordToggle');
            const passwordInput = document.getElementById('passwordInput');
            const loginForm = document.getElementById('loginForm');

            // Password visibility toggle
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Update icon
                const icon = this.querySelector('i');
                icon.className = type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
            });

            // Form submission animation
            loginForm.addEventListener('submit', function(e) {
                const btn = this.querySelector('.btn-login');
                btn.innerHTML = '<i class="bi bi-arrow-repeat spinner"></i> Memproses...';
                btn.disabled = true;
            });

            // Add focus effects
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });

            // Auto-focus username field
            document.querySelector('input[name="username"]')?.focus();
        });
    </script>
</body>
</html>
