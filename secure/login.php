<?php 
require_once 'config.php'; 
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Proteksi Brute Force: Jeda waktu buatan
    sleep(1); 
    
    $user_input = $_POST['username'] ?? '';
    $pass_input = $_POST['password'] ?? '';

    try {
        // 2. Mitigasi SQL Injection: Menggunakan Prepared Statements
        // Kita hanya mengambil password (hash) berdasarkan username
        $stmt = $pdo->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->execute([$user_input]);
        $db_user = $stmt->fetch();

        // 3. Mitigasi Password Exposure: Verifikasi Bcrypt Hash
        if ($db_user && password_verify($pass_input, $db_user['password'])) {
            $message = "<div class='alert alert-success'>Login Berhasil secara Secure!</div>";
        } else {
            // Pesan dibuat sama (Generic Error) agar penyerang tidak tahu 
            // apakah username atau password yang salah
            $message = "<div class='alert alert-danger'>Username atau password salah.</div>";
        }
    } catch (Exception $e) {
        $message = "<div class='alert alert-warning'>Terjadi gangguan sistem.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Secure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0fdf4; } /* Hijau sangat muda */
        .card { border-radius: 15px; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-success">
                    <h4 class="text-success text-center mb-4">Secure Authentication</h4>
                    
                    <?= $message ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <button class="btn btn-success w-100 py-2 fw-bold">Login Secure</button>
                    </form>
                    
                    <div class="mt-4 pt-2 border-top text-center">
                        <a href="../index.php" class="text-decoration-none small text-muted"> Kembali ke Beranda</a>
                    </div>
                </div>
                
                <div class="mt-3 small text-muted text-center italic">
                    <i class="fas fa-shield-alt"></i> Dilindungi dengan Prepared Statements & Bcrypt
                </div>
            </div>
        </div>
    </div>
</body>
</html>