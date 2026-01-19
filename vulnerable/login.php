<?php
// Pastikan file db.php sudah benar namanya agar tidak muncul Warning di atas form
include 'config.php'; 
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // RENTAN: SQL Injection
    $sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $message = "<div class='alert alert-success mt-3'>Selamat Datang! Anda berhasil bypass login.</div>";
    } else {
        $message = "<div class='alert alert-danger mt-3'>Kredensial salah atau user tidak ditemukan.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Login Rentan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #fff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-container { max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #ff4d4d; border-radius: 8px; }
        .header-title { color: #ff4d4d; font-weight: bold; border-bottom: 2px solid #ff4d4d; padding-bottom: 10px; margin-bottom: 20px; text-transform: uppercase; }
        .form-label { font-weight: bold; color: #cc0000; margin-bottom: 5px; }
        .btn-login { background-color: #ff4d4d; color: white; border: none; padding: 8px 25px; border-radius: 5px; font-weight: bold; }
        .btn-login:hover { background-color: #cc0000; color: white; }
        
        /* Box Keterangan Kerentanan sesuai Gambar */
        .vulnerability-box { 
            border: 1px dashed #ff4d4d; 
            background-color: #fff5f5; 
            padding: 20px; 
            margin-top: 30px; 
            border-radius: 5px;
            font-size: 0.9rem;
        }
        .vulnerability-box h6 { color: #cc0000; font-weight: bold; margin-bottom: 15px; }
        .vulnerability-box ul { padding-left: 20px; }
        .vulnerability-box li { margin-bottom: 5px; }
        .payload-hint { background-color: #ffe6e6; padding: 2px 5px; border-radius: 3px; color: #cc0000; font-family: monospace; }
        .back-link { color: #ff4d4d; text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="container">
    <div class="login-container shadow-sm">
        <div class="header-title d-flex align-items-center">
            <i class="fas fa-key me-3"></i> SISTEM LOGIN RENTAN
        </div>

        <h5 class="mb-4 text-danger fw-bold">Form Login</h5>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username:</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password:</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-login">Login</button>
        </form>

        <?= $message ?>

        <div class="vulnerability-box">
            <h6><i class="fas fa-exclamation-triangle me-2"></i> KERENTANAN: BRUTE FORCE ATTACK</h6>
            <p>Sistem ini rentan terhadap serangan brute force karena:</p>
            <ul>
                <li>Tidak ada <b>rate limiting</b></li>
                <li>Password disimpan <b>plaintext</b> di database</li>
                <li>Tidak ada <b>lockout account</b> setelah percobaan gagal</li>
                <li>Rentan <b>SQL Injection</b></li>
            </ul>
            
            <p class="mb-1"><b>Akun untuk Testing:</b></p>
            <ul class="mb-3">
                <li>Username: <span class="text-secondary">admin</span> | Password: <span class="text-secondary">admin123</span></li>
                <li>Username: <span class="text-secondary">user1</span> | Password: <span class="text-secondary">password123</span></li>
            </ul>

            <p class="mb-1"><b>Coba SQL Injection:</b></p>
            <p class="mb-0">Username: <span class="payload-hint">' OR '1'='1</span></p>
            <p>Password: <span class="payload-hint">apa saja</span></p>
        </div>

        <div class="mt-4">
            <a href="../index.php" class="back-link"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
        </div>
    </div>
</div>

</body>
</html>