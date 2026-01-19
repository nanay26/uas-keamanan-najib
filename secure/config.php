<?php
// secure/config.php
$host = "localhost";
$db   = "db_secure"; 
$user = "root";
$pass = "password"; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mode Error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil berupa array associative
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Native prepared statements
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Information Disclosure Prevention: Sembunyikan pesan error asli
     error_log($e->getMessage()); // Simpan di log server, jangan tampilkan di browser
     die("Koneksi database gagal secara aman."); 
}
?>
}