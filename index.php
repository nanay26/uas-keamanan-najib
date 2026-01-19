<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberSecurity Lab v2.0</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f6; }
        .hero { background: #0f172a; color: white; padding: 80px 0; border-bottom: 5px solid #3b82f6; }
        .card { border: none; border-radius: 12px; transition: all 0.3s ease; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .btn-lab { border-radius: 8px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-status { font-size: 0.75rem; padding: 5px 12px; border-radius: 20px; }
    </style>
</head>
<body>

<div class="hero shadow-lg">
    <div class="container text-center">
        <i class="fas fa-shield-halved fa-4x mb-4 text-primary"></i>
        <h1 class="fw-800 display-4">Penetration Testing Lab</h1>
        <p class="lead opacity-75">Simulasi Kerentanan Web & Implementasi Mitigasi Keamanan Modern</p>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-danger text-white rounded-circle p-2 me-3"><i class="fas fa-bug fa-fw"></i></div>
                <h3 class="mb-0">Vulnerable Environment</h3>
            </div>
            
            <div class="card mb-3 border-start border-danger border-5 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Broken Authentication</h5>
                        <p class="text-muted small mb-0">Plaintext password & No Rate Limiting</p>
                    </div>
                    <a href="vulnerable/login.php" class="btn btn-outline-danger btn-lab">Launch <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>

            <div class="card mb-3 border-start border-danger border-5 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Stored XSS</h5>
                        <p class="text-muted small mb-0">Unsanitized User Input in Comments</p>
                    </div>
                    <a href="vulnerable/comment.php" class="btn btn-outline-danger btn-lab">Launch <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>

            <div class="card mb-3 border-start border-danger border-5 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Local File Inclusion</h5>
                        <p class="text-muted small mb-0">Insecure File Handling (?page=...)</p>
                    </div>
                    <a href="vulnerable/viewer.php" class="btn btn-outline-danger btn-lab">Launch <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-success text-white rounded-circle p-2 me-3"><i class="fas fa-lock fa-fw"></i></div>
                <h3 class="mb-0">Secure Environment</h3>
            </div>

            <div class="card mb-3 border-start border-success border-5 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Hardened Auth</h5>
                        <p class="text-muted small mb-0">Bcrypt Hashing & 2s Rate Limiting</p>
                    </div>
                    <a href="secure/login.php" class="btn btn-success btn-lab shadow-sm">Protect <i class="fas fa-shield-check ms-2"></i></a>
                </div>
            </div>

            <div class="card mb-3 border-start border-success border-5 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Sanitized Input</h5>
                        <p class="text-muted small mb-0">Output Encoding & XSS Prevention</p>
                    </div>
                    <a href="secure/comment.php" class="btn btn-success btn-lab shadow-sm">Protect <i class="fas fa-shield-check ms-2"></i></a>
                </div>
            </div>

            <div class="card mb-3 border-start border-success border-5 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Secure File Access</h5>
                        <p class="text-muted small mb-0">Strict Path Whitelisting</p>
                    </div>
                    <a href="secure/viewer.php" class="btn btn-success btn-lab shadow-sm">Protect <i class="fas fa-shield-check ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center text-muted py-4 border-top">
    <small>Security Simulation Lab &copy; 2024 - UAS Keamanan Informasi</small>
</footer>

</body>
</html>