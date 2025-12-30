<?php
session_start();
include "config.php";

$message = '';

// --- FORM LOGIN ---
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        session_regenerate_id(true); // keamanan session
        $_SESSION['login'] = $username;
        header("Location: dashboard.php"); // ganti sesuai halaman dashboard
        exit;
    } else {
        $message = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Arsip Surat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #ffffff, #f8f9fa);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 21, 138, 0.83);
    }
    .card-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }
    .logo {
        height: 45px;
    }
</style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 col-sm-10">
            <div class="card shadow-lg">
                <div class="card-header text-center bg-white text-black py-3 d-flex align-items-center justify-content-center gap-2">
                    <img src="download-removebg-preview (1).png" alt="Logo TVRI" class="logo">
                    <h4 class="m-0">Arsip Surat IT</h4>
                </div>
                <div class="card-body p-4">
                    <?php if($message != ''): ?>
                        <div class="alert alert-warning"><?= $message; ?></div>
                    <?php endif; ?>

                    <!-- FORM LOGIN -->
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-dark w-100 py-2">Login</button>
                    </form>

                </div>
                <div class="card-footer text-center text-muted small">
                    &copy; <?= date('Y'); ?> Arsip IT Perkantoran
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
