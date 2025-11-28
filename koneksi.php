<?php
// Pengaturan Koneksi Database
$host = "localhost";
$user = "root"; // Sesuaikan jika Anda punya username lain
$pass = ""; // Sesuaikan jika Anda punya password
$db = "simbs"; // Nama database

// Membuat Koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if (!$koneksi) {
    // Jika koneksi gagal, hentikan program dan tampilkan pesan error
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengatur charset (opsional)
mysqli_set_charset($koneksi, "utf8");
?>