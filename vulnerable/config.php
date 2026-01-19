<?php
// Konfigurasi Database Vulnerable
$db_host = 'localhost';
$db_user = 'root';
$db_pass = 'password';
$db_name = 'db_vulnerable';

// Koneksi menggunakan MySQLi prosedural
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("<div class='alert alert-danger'>Koneksi Database Gagal: " . mysqli_connect_error() . "</div>");
}

// Catatan: Sisi vulnerable menggunakan MySQLi karena sering kali 
// pengembang lupa melakukan escaping pada input string.