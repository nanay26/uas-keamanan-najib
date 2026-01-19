<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Secure Resource Access | SECURE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; }
        .secure-container { background: white; border-radius: 12px; border-left: 6px solid #198754; padding: 30px; }
        .nav-pills .nav-link.active { background-color: #198754; }
        .code-block { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 20px; font-family: 'Segoe UI', sans-serif; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="secure-container shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-success mb-0"><i class="fas fa-user-shield me-2"></i> Resource Manager</h3>
                        <p class="text-muted mb-0">Sistem akses file dengan proteksi Whitelisting</p>
                    </div>
                    <a href="../index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-home me-1"></i> Dashboard</a>
                </div>

                <ul class="nav nav-pills mb-4 border-bottom pb-3">
                    <li class="nav-link"><span class="text-muted me-3 fw-bold">WHITELIST:</span></li>
                    <li class="nav-item me-2">
                        <a class="nav-link <?= ($_GET['page'] ?? '') == 'welcome.php' ? 'active' : '' ?>" href="?page=welcome.php">Welcome</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($_GET['page'] ?? '') == 'about.php' ? 'active' : '' ?>" href="?page=about.php">About Us</a>
                    </li>
                </ul>

                <div class="code-block shadow-sm">
                    <?php
                    // MITIGASI: Whitelist Array
                    $allowed_pages = ['file1.txt', 'file2.txt'];
                    $page = $_GET['page'] ?? 'welcome.php';

                    if (in_array($page, $allowed_pages)) {
                        echo "<h6 class='text-success fw-bold'><i class='fas fa-check-circle me-1'></i> Verified Source: $page</h6><hr>";
                        include($page);
                    } else {
                        // Respon jika terjadi percobaan LFI
                        echo "
                        <div class='text-center py-4'>
                            <i class='fas fa-shield-virus fa-4x text-danger mb-3'></i>
                            <h4 class='text-danger'>Akses Ditolak (403 Forbidden)</h4>
                            <p class='text-muted'>Upaya akses file di luar direktori yang diizinkan telah diblokir dan dicatat oleh sistem keamanan.</p>
                            <code class='bg-danger-subtle p-2 rounded text-danger'>Attempted Path: " . htmlspecialchars($page) . "</code>
                        </div>";
                    }
                    ?>
                </div>
            </div>
            
            <div class="alert alert-success d-flex align-items-center border-0 shadow-sm">
                <i class="fas fa-shield-check fa-lg me-3"></i>
                <div>
                    <strong>Keamanan Aktif:</strong> Fungsi <code>in_array()</code> memastikan hanya file statis yang diizinkan yang dapat dimuat ke dalam memori aplikasi.
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>