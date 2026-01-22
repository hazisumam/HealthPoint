<?php
// login.php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Website Kesehatan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark"
     style="background: linear-gradient(90deg, #0d47a1, #1565c0, #1e88e5);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-heartbeat me-2"></i>HealthPoint
        </a>
    </div>
</nav>

<!-- LOGIN -->
<section class="d-flex justify-content-center align-items-center" style="min-height:90vh;">
    <div class="card shadow border-0" style="max-width:420px;width:100%;">
        <div class="card-body p-4">

            <div class="text-center mb-4">
                <i class="fas fa-user-circle fa-3x text-primary mb-2"></i>
                <h4 class="fw-bold">Login Akun</h4>
                <p class="text-muted">Masuk untuk mengakses layanan kesehatan</p>
            </div>

            <form action="proses_login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Masukkan username" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </button>
            </form>

            <div class="text-center mt-3">
                <small>Belum punya akun?
                    <a href="register.php"
                       class="fw-semibold text-decoration-none text-primary">
                        Daftar
                    </a>
                </small>
            </div>

            <div class="text-center mt-2">
                <a href="index.php" class="text-muted small text-decoration-none">
                    ← Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
