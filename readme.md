📋 IDENTITAS
Nama: [Muhammad Ainun Najib]
NIM: [C2C023138]
Kelas: D
Mata Kuliah: IF2350073 - Keamanan Data dan Informasi (Praktikum)
Dosen Penguji: Dr. Dhendra Marutho, S.Kom., M.Kom
📂 Deskripsi Kerentanan (Vulnerable Folder)
Pada direktori /vulnerable, ditemukan beberapa celah keamanan kritikal:
1. SQL Injection (Auth Bypass): * Lokasi: login.php
Deskripsi :Input user digabungkan langsung ke query SQL menggunakan string concatenation. Penyerang dapat menggunakan payload ' OR '1'='1 untuk melewati proses autentikasi.
2. Stored Cross-Site Scripting (XSS):Lokasi: comment.php
Deskripsi: Aplikasi menyimpan dan menampilkan input komentar tanpa proses encoding. Penyerang dapat menyisipkan skrip JavaScript berbahaya untuk mencuri cookie atau memanipulasi tampilan (HTML Injection).
3. Local File Inclusion (LFI):Lokasi: viewer.php
Deskripsi Parameter ?page= tidak divalidasi, memungkinkan penyerang melakukan directory traversal (../) untuk membaca file sensitif seperti config.php.
4. Broken Authentication:
Deskripsi: Password disimpan dalam bentuk Plaintext dan tidak ada pembatasan percobaan login (Rate Limiting).
🛠️ Teknik Mitigasi 
(Secure Folder)Pada direktori /secure, langkah-langkah perlindungan berikut telah diterapkan:
1. PDO Prepared Statements: Menggunakan parameter terikat (?) untuk memisahkan logika SQL dari data pengguna. Ini menutup celah SQL Injection secara total.
2. Output Encoding (htmlspecialchars): Mengonversi karakter khusus HTML (<, >, ", ') menjadi entitas aman sebelum ditampilkan ke browser untuk mencegah eksekusi skrip XSS.
3. Whitelisting & Path Validation: * Menggunakan daftar putih (whitelist) untuk modul viewer.Menggunakan fungsi basename() untuk mencegah akses ke folder di luar direktori yang ditentukan.
4. Bcrypt Password Hashing: Menggunakan fungsi password_hash() untuk menyimpan password dalam bentuk hash acak yang kuat dan unik.Rate Limiting: Menambahkan fungsi sleep() untuk menghambat serangan Brute Force secara otomatis.
⚠️ Analisis Risiko SingkatAsetDampak KerentananTingkat RisikoDampak BisnisDatabaseKebocoran data kredensial user & admin.KritikalKehilangan kepercayaan pengguna & denda regulasi.ServerPenyerang dapat membaca file sistem via LFI.TinggiPengambilalihan kontrol server secara penuh.Sesi UserPencurian cookie sesi via XSS.SedangPembajakan akun pengguna (Account Takeover).