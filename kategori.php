<?php
session_start();
include 'koneksi.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.php");
    exit;
}

$username_login = $_SESSION['username'];
$error_message = "";
$success_message = "";
$edit_data = null; // Variabel untuk menyimpan data kategori yang akan diedit

// --- 1. PROSES TAMBAH DATA (CREATE) ---
if (isset($_POST['tambah_kategori'])) {
    $nama_kategori = $_POST['nama_kategori'];
    
    // Simple validasi
    if (empty($nama_kategori)) {
        $error_message = "Nama kategori tidak boleh kosong.";
    } else {
        $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";
        if (mysqli_query($koneksi, $query)) {
            $success_message = "Data kategori berhasil ditambahkan!";
        } else {
            $error_message = "Gagal menambah data: " . mysqli_error($koneksi);
        }
    }
}

// --- 2. PROSES HAPUS DATA (DELETE) ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id_kategori = $_GET['id'];
    $query = "DELETE FROM kategori WHERE id_kategori=$id_kategori";
    
    if (mysqli_query($koneksi, $query)) {
        $success_message = "Data kategori berhasil dihapus!";
        // Redirect untuk menghilangkan parameter GET dari URL
        header('Location: kategori.php');
        exit;
    } else {
        $error_message = "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}

// --- 3. PROSES AMBIL DATA UNTUK EDIT ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit' && isset($_GET['id'])) {
    $id_kategori = $_GET['id'];
    $query = "SELECT * FROM kategori WHERE id_kategori=$id_kategori";
    $result = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($result) == 1) {
        $edit_data = mysqli_fetch_assoc($result);
    } else {
        $error_message = "Data kategori tidak ditemukan.";
    }
}

// --- 4. PROSES UPDATE DATA (UPDATE) ---
if (isset($_POST['ubah_kategori'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_kategori = $_POST['nama_kategori'];
    
    if (empty($nama_kategori)) {
        $error_message = "Nama kategori tidak boleh kosong.";
    } else {
        $query = "UPDATE kategori SET nama_kategori='$nama_kategori' WHERE id_kategori=$id_kategori";
        if (mysqli_query($koneksi, $query)) {
            $success_message = "Data kategori berhasil diubah!";
            // Redirect untuk kembali ke tampilan utama
            header('Location: kategori.php');
            exit;
        } else {
            $error_message = "Gagal mengubah data: " . mysqli_error($koneksi);
        }
    }
}

// --- 5. LOGIKA TAMPIL DATA & PENCARIAN (READ & SEARCH) ---
$search_keyword = "";
$search_condition = "";

if (isset($_GET['keyword'])) {
    $search_keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    // Mencari data kategori sesuai kata kunci yang diinput
    $search_condition = " WHERE nama_kategori LIKE '%$search_keyword%'";
    $success_message = "Menampilkan hasil pencarian untuk: **" . htmlspecialchars($search_keyword) . "**";
}

$query_select = "SELECT * FROM kategori" . $search_condition . " ORDER BY nama_kategori ASC";
$data_kategori = mysqli_query($koneksi, $query_select);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Kategori Buku - SIMBS</title>
    <style>
        .warning { color: red; border: 1px solid red; padding: 10px; margin-bottom: 10px; background-color: #fdd; }
        .success { color: green; border: 1px solid green; padding: 10px; margin-bottom: 10px; background-color: #dfd; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <div style="background-color: #f0f0f0; padding: 10px; border-bottom: 2px solid #ccc;">
        <h3>Sistem Informasi Manajemen Buku Sederhana (SIMBS)</h3>
        <p>Selamat datang, **<?php echo htmlspecialchars($username_login); ?>** | <a href="logout.php">Logout</a></p>
        <hr>
        <a href="index.php">Dashboard</a> | 
        <a href="buku.php">Halaman Buku</a> | 
        <a href="kategori.php">Halaman Kategori Buku</a>
    </div>

    <h1>Halaman Kategori Buku</h1>

    <?php if (!empty($error_message)): ?>
        <div class="warning"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if (!empty($success_message)): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <h3><?php echo $edit_data ? 'Ubah' : 'Tambah'; ?> Data Kategori</h3>
    <form method="POST" action="kategori.php">
        <?php if ($edit_data): ?>
            <input type="hidden" name="id_kategori" value="<?php echo $edit_data['id_kategori']; ?>">
            <input type="hidden" name="ubah_kategori" value="1">
        <?php else: ?>
            <input type="hidden" name="tambah_kategori" value="1">
        <?php endif; ?>

        <label for="nama_kategori">Nama Kategori:</label>
        <input type="text" id="nama_kategori" name="nama_kategori" 
               value="<?php echo $edit_data ? htmlspecialchars($edit_data['nama_kategori']) : ''; ?>" required>
        
        <button type="submit"><?php echo $edit_data ? 'Simpan Perubahan' : 'Tambah Kategori'; ?></button>
        <?php if ($edit_data): ?>
            <a href="kategori.php">Batal</a>
        <?php endif; ?>
    </form>

    <hr>

    <h3>Cari Kategori</h3>
    <form method="GET" action="kategori.php">
        <input type="text" name="keyword" placeholder="Masukkan kata kunci" value="<?php echo htmlspecialchars($search_keyword); ?>">
        <button type="submit">Cari</button>
        <a href="kategori.php">Reset</a>
    </form>

    <h3>Data-Data Kategori</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($data_kategori)): 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                <td>
                    <a href="kategori.php?aksi=edit&id=<?php echo $row['id_kategori']; ?>">Ubah</a> |
                    <a href="kategori.php?aksi=hapus&id=<?php echo $row['id_kategori']; ?>" 
                       onclick="return confirm('Yakin ingin menghapus kategori ini?');">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (mysqli_num_rows($data_kategori) == 0): ?>
            <tr>
                <td colspan="3">Tidak ada data kategori yang ditemukan.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>