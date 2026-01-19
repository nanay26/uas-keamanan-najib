<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Komentar Secure | Proteksi XSS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 border-success shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="text-success fw-bold"><i class="fas fa-user-shield me-2"></i> Diskusi Terproteksi (Anti-XSS)</h5>
                <span class="badge bg-success">SECURE MODE</span>
            </div>

            <form method="POST" class="mb-4">
                <label class="form-label small fw-bold text-muted">Tulis Komentar:</label>
                <textarea name="comment" class="form-control mb-2" rows="3" placeholder="Coba masukkan script <script>alert(1)</script> di sini..." required></textarea>
                <button class="btn btn-success w-100 fw-bold">Kirim Aman</button>
            </form>

            <div class="mt-3">
                <h6 class="fw-bold text-muted small border-bottom pb-2">Komentar Terbaru:</h6>
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $comment = $_POST['comment'];
                    // 1. MITIGASI INPUT: Prepared Statements (Mencegah SQLi)
                    $stmt = $pdo->prepare("INSERT INTO comments (body) VALUES (?)");
                    $stmt->execute([$comment]);
                    echo "<div class='alert alert-success py-2 small'>Komentar berhasil diproses dengan aman.</div>";
                }

                $stmt = $pdo->query("SELECT body FROM comments ORDER BY id DESC");
                while ($row = $stmt->fetch()) {
                    // 2. MITIGASI OUTPUT: htmlspecialchars (Mencegah XSS)
                    // Fungsi ini mengubah < menjadi &lt; dan > menjadi &gt;
                    echo "<div class='alert alert-info border-info shadow-sm'>" . htmlspecialchars($row['body'], ENT_QUOTES, 'UTF-8') . "</div>";
                }
                ?>
            </div>
            <div class="mt-4 text-center">
                <a href="../index.php" class="text-decoration-none small text-muted"> Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>