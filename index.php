<?php
// Memastikan sesi dimulai
session_start();
include 'koneksi.php'; // Panggil koneksi

// Cek apakah pengguna sudah login, jika tidak, tendang ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.php");
    exit;
}

// Ambil username dari sesi untuk ditampilkan di navbar
$username_login = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard SIMBS</title>
</head>
<body>

    <div style="background-color: #f0f0f0; padding: 10px; border-bottom: 2px solid #ccc;">
        <h3>Sistem Informasi Manajemen Buku Sederhana (SIMBS)</h3>
        <p>Selamat datang, **<?php echo htmlspecialchars($username_login); ?>** | <a href="logout.php">Logout</a></p>
        <hr>
        <a href="index.php">Dashboard</a> | 
        <a href="buku.php">Halaman Buku</a> [cite: 9] | 
        <a href="kategori.php">Halaman Kategori Buku</a> [cite: 10]
    </div>

    <h1>Selamat Datang, <?php echo htmlspecialchars($username_login); ?>!</h1>
    <p>Anda telah berhasil masuk ke Sistem Informasi Manajemen Buku Sederhana (SIMBS).</p>
    
    <h3>Menu Utama:</h3>
    <ul>
        <li><a href="kategori.php">Kelola Data Kategori Buku</a></li>
        <li><a href="buku.php">Kelola Data Buku</a></li>
    </ul>

</body>
</html>