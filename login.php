<?php
// Memulai sesi PHP untuk manajemen login
session_start();

// Memanggil file koneksi database
include 'koneksi.php';

$error_message = "";

// Cek apakah form login sudah disubmit
if (isset($_POST['login'])) {
    $username_input = $_POST['username'];
    $password_input = $_POST['password'];

    // 1. Query untuk mencari user berdasarkan username
    $query = "SELECT id_user, username, password FROM user WHERE username = ?";
    
    // Menggunakan prepared statement untuk keamanan
    if ($stmt = mysqli_prepare($koneksi, $query)) {
        mysqli_stmt_bind_param($stmt, "s", $username_input);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // 2. Cek apakah user ditemukan
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            $hashed_password = $user['password'];

            // 3. Verifikasi Password
            if (password_verify($password_input, $hashed_password)) {
                
                // Login Berhasil
                
                // Set session untuk menandai pengguna sudah login
                $_SESSION['loggedin'] = TRUE;
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username']; // Menyimpan username yang sedang login
                
                // Arahkan ke halaman utama (misalnya index.php atau buku.php)
                header("Location: index.php");
                exit;

            } else {
                // Password salah
                $error_message = "Salah password"; // Sesuai spesifikasi
            }
        } else {
            // Username tidak ditemukan
            $error_message = "Username salah"; // Sesuai spesifikasi
        }
        mysqli_stmt_close($stmt);
    } else {
        $error_message = "Terjadi kesalahan pada query.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login SIMBS</title>
    <style>
        .warning {
            color: red; /* Warna merah untuk warning */
            border: 1px solid red;
            padding: 10px;
            margin-bottom: 10px;
            background-color: #fdd;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Login SIMBS</h2>

    <?php if (!empty($error_message)): ?>
        <div class="warning"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Kata Sandi:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Register di sini</a></p>
</body>
</html>