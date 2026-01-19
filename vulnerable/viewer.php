<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>System Explorer | VULNERABLE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .file-window { background: #1e1e1e; color: #d4d4d4; border-radius: 0 0 8px 8px; font-family: 'Consolas', monospace; min-height: 300px; padding: 20px; overflow: auto; }
        .file-header { background: #333; color: #fff; border-radius: 8px 8px 0 0; padding: 10px 20px; border-bottom: 2px solid #dc3545; }
        .sidebar-link { text-decoration: none; color: #444; display: block; padding: 8px 12px; border-radius: 5px; transition: 0.2s; }
        .sidebar-link:hover { background: #f8d7da; color: #dc3545; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-uppercase small text-muted">Quick Access</h6>
                    <a href="?page=welcome.php" class="sidebar-link mb-1"><i class="far fa-file-alt me-2 text-danger"></i> Welcome.php</a>
                    <a href="?page=about.php" class="sidebar-link"><i class="far fa-file-alt me-2 text-danger"></i> About.php</a>
                    <hr>
                    <p class="small text-muted"><i class="fas fa-info-circle me-1"></i> <strong>Tips:</strong> Coba bypass directory dengan <code>?page=../index.php</code></p>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Lab</a></li>
                    <li class="breadcrumb-item active">Insecure Viewer</li>
                </ol>
            </nav>

            <div class="file-header d-flex justify-content-between align-items-center shadow-sm">
                <span><i class="fas fa-folder-open me-2 text-warning"></i> Index of /vulnerable/pages/</span>
                <span class="badge bg-danger">VULNERABLE LFI</span>
            </div>
            <div class="file-window shadow">
                <?php
// MITIGASI LFI: Menentukan daftar file yang boleh diakses (Whitelist)
$allowed_pages = ['file1.txt', 'file2.txt'];
$page = $_GET['page'] ?? 'welcome.php';

// Menghapus jalur direktori untuk mencegah Directory Traversal (../)
$safe_page = basename($page);

echo "<div class='file-window shadow'>";
if (in_array($safe_page, $allowed_pages)) {
    if (file_exists($safe_page)) {
        include($safe_page);
    } else {
        echo "File tidak ditemukan.";
    }
} else {
    // Jika user mencoba akses ?page=config.php, maka akan ditolak
    echo "<span class='text-danger'>Akses Ditolak: Anda tidak memiliki izin mengakses file ini!</span>";
}
echo "</div>";
?>
            </div>
            
            <div class="mt-3 text-end text-muted small">
                Status: <span class="text-danger"><i class="fas fa-unlock me-1"></i> System Unprotected</span>
            </div>
        </div>
    </div>
</div>

</body>
</html>