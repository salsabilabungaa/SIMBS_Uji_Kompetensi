<?php
// Memanggil file koneksi database
include 'koneksi.php';

// Memulai sesi (walaupun fitur register tidak memerlukan sesi, ini adalah praktik baik)
session_start();

$error_message = "";
$success_message = "";

// Cek apakah form sudah disubmit
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // --- VALIDASI SPESIFIKASI ---

    // 1. Validasi Panjang Password (minimal 8 karakter) [cite: 42]
    if (strlen($password) < 8) {
    $error_message = "Password harus mengandung minimal 8 karakter"; // [cite: 42]
}

    // 2. Validasi Duplikasi Username/Email [cite: 41]
    if (empty($error_message)) {
        // Query untuk mengecek apakah username atau email sudah terdaftar
        $check_query = "SELECT * FROM user WHERE username='$username' OR email='$email'";
        $check_result = mysqli_query($koneksi, $check_query);

       if (mysqli_num_rows($check_result) > 0) {
            // TAMBAHKAN TITIK KOMA (;) DI AKHIR BARIS INI
            $error_message = "Username atau email sudah terdaftar, gunakan yang lain";
        }
    }

    // --- PROSES PENYIMPANAN ---
    if (empty($error_message)) {
        // Enkripsi password sebelum disimpan (keamanan wajib)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Query untuk memasukkan data pengguna baru
        $insert_query = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

        if (mysqli_query($koneksi, $insert_query)) {
            $success_message = "Registrasi berhasil! Silakan Login.";
            // Anda bisa mengarahkan pengguna ke halaman login setelah registrasi sukses
            // header('Location: login.php');
            // exit;
        } else {
            $error_message = "Registrasi gagal: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register SIMBS</title>
    <style>
        .warning {
            color: red; /* Warna merah untuk warning */
            border: 1px solid red;
            padding: 10px;
            margin-bottom: 10px;
            background-color: #fdd;
        }
        .success {
            color: green;
            border: 1px solid green;
            padding: 10px;
            margin-bottom: 10px;
            background-color: #dfd;
        }
    </style>
</head>
<body>
    <h2>Registrasi Akun SIMBS</h2>

    <?php if (!empty($error_message)): ?>
        <div class="warning"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (!empty($success_message)): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Password (Min. 8 Karakter):</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit" name="register">Register</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</body>
</html>