<!DOCTYPE html>
<html>
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register ToDoList</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            min-height: 100dvh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Poppins", sans-serif;
        }

        .register-card {
            width: 400px;
            border-radius: 18px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0px 10px 35px rgba(0,0,0,0.25);
            animation: fadeIn 0.8s ease-in-out;
        }

        .register-header {
            background: #4e73df;
            padding: 25px;
            text-align: center;
            color: white;
        }

        .register-header h3 {
            margin: 0;
            font-weight: 600;
        }

        .input-group-text {
            background: #f0f2f5;
            border: none;
        }

        .form-control {
            border-left: none;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: none;
        }

        button {
            background: #4e73df;
            border: none;
            font-weight: 500;
        }

        button:hover {
            background: #3b5cc8;
        }

        .card-body {
            padding: 28px 25px 40px 25px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ============================ */
        /* RESPONSIVE */
        /* ============================ */

        @media (max-width: 768px) {
            .register-card { width: 85%; }
        }

        @media (max-width: 480px) {
            body { padding: 0 10px; height: auto; }
            .register-card { width: 100%; margin: 40px 0; }
            .card-body { padding: 20px; }
            .register-header { padding: 20px; }
            .register-header h3 { font-size: 20px; }
            input.form-control { font-size: 14px; }
            button { font-size: 15px; }
        }

        @media (max-width: 360px) {
            .register-header h3 { font-size: 18px; }
        }
    </style>
</head>

<body>

<div class="register-card">
    <div class="register-header">
        <h3>Register</h3>
        <small style="opacity:0.8">Buat akun ToDoList</small>
    </div>

    <div class="card-body">

        <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-danger p-2 text-center">
            <?= $_GET['error'] ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="proses_register.php">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input id="pw" name="password" type="password" class="form-control" placeholder="Masukkan password" required>
                    <span class="input-group-text" style="cursor:pointer" id="showBtn">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
            </div>

            <button class="btn btn-primary w-100 mt-2">Register</button>

            <div class="text-center mt-3">
                Sudah punya akun?
                <a href="login.php">Login</a>
            </div>

        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.js"></script>

<script>
document.getElementById("showBtn").onclick = function () {
    let pw = document.getElementById("pw");
    pw.type = pw.type === "password" ? "text" : "password";
};
</script>

</body>
</html>
