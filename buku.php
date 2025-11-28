<?php
session_start();
include 'koneksi.php';

// Cek autentikasi
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.php");
    exit;
}

$username_login = $_SESSION['username'];
$error_message = "";
$success_message = "";
$edit_data = null; 

// --- PENGATURAN PAGINASI ---
$limit = 5; // Batas data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// --- 1. PROSES TAMBAH DATA (CREATE) ---
if (isset($_POST['tambah_buku'])) {
    $judul_buku = $_POST['judul_buku'];
    $id_kategori = $_POST['id_kategori'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    
    if (empty($judul_buku) || empty($id_kategori)) {
        $error_message = "Judul dan Kategori wajib diisi.";
    } else {
        // Kolom tanggal_input diisi otomatis oleh CURRENT_TIMESTAMP di database
        $query = "INSERT INTO buku (judul_buku, id_kategori, penulis, penerbit, tahun_terbit) 
                  VALUES ('$judul_buku', '$id_kategori', '$penulis', '$penerbit', '$tahun_terbit')";
        
        if (mysqli_query($koneksi, $query)) {
            $success_message = "Data buku berhasil ditambahkan!";
        } else {
            $error_message = "Gagal menambah data: " . mysqli_error($koneksi);
        }
    }
}

// --- 2. PROSES HAPUS DATA (DELETE) ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id_buku = $_GET['id'];
    $query = "DELETE FROM buku WHERE id_buku=$id_buku";
    
    if (mysqli_query($koneksi, $query)) {
        $success_message = "Data buku berhasil dihapus!";
        header('Location: buku.php?page=' . $page);
        exit;
    } else {
        $error_message = "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}

// --- 3. PROSES AMBIL DATA UNTUK EDIT ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'edit' && isset($_GET['id'])) {
    $id_buku = $_GET['id'];
    $query = "SELECT * FROM buku WHERE id_buku=$id_buku";
    $result = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($result) == 1) {
        $edit_data = mysqli_fetch_assoc($result);
    } else {
        $error_message = "Data buku tidak ditemukan.";
    }
}

// --- 4. PROSES UPDATE DATA (UPDATE) ---
if (isset($_POST['ubah_buku'])) {
    $id_buku = $_POST['id_buku'];
    $judul_buku = $_POST['judul_buku'];
    $id_kategori = $_POST['id_kategori'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    
    if (empty($judul_buku) || empty($id_kategori)) {
        $error_message = "Judul dan Kategori wajib diisi.";
    } else {
        $query = "UPDATE buku SET 
                    judul_buku='$judul_buku', 
                    id_kategori='$id_kategori', 
                    penulis='$penulis', 
                    penerbit='$penerbit', 
                    tahun_terbit='$tahun_terbit' 
                  WHERE id_buku=$id_buku";
        
        if (mysqli_query($koneksi, $query)) {
            $success_message = "Data buku berhasil diubah!";
            header('Location: buku.php?page=' . $page);
            exit;
        } else {
            $error_message = "Gagal mengubah data: " . mysqli_error($koneksi);
        }
    }
}

// --- LOGIKA TAMPIL DATA (READ) & PAGINASI ---
// Hitung total data
$total_rows_query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku");
$total_rows = mysqli_fetch_assoc($total_rows_query)['total'];
$total_pages = ceil($total_rows / $limit);

// Ambil data buku, diurutkan berdasarkan tanggal_input terbaru [cite: 28] dan paginasi [cite: 29]
$query_select = "SELECT b.*, k.nama_kategori 
                 FROM buku b 
                 INNER JOIN kategori k ON b.id_kategori = k.id_kategori
                 ORDER BY b.tanggal_input DESC 
                 LIMIT $start, $limit";
                 
$data_buku = mysqli_query($koneksi, $query_select);

// Ambil semua data kategori untuk dropdown form
$data_kategori_dropdown = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Buku - SIMBS</title>
    <style>
        .warning { color: red; border: 1px solid red; padding: 10px; margin-bottom: 10px; background-color: #fdd; }
        .success { color: green; border: 1px solid green; padding: 10px; margin-bottom: 10px; background-color: #dfd; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .pagination a { padding: 5px 10px; border: 1px solid #ccc; margin: 0 2px; text-decoration: none; }
        .pagination strong { padding: 5px 10px; border: 1px solid #ccc; background-color: #ddd; margin: 0 2px; }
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

    <h1>Halaman Buku</h1>

    <?php if (!empty($error_message)): ?>
        <div class="warning"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if (!empty($success_message)): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <h3><?php echo $edit_data ? 'Ubah' : 'Tambah'; ?> Data Buku</h3>
    <form method="POST" action="buku.php?page=<?php echo $page; ?>">
        <?php if ($edit_data): ?>
            <input type="hidden" name="id_buku" value="<?php echo $edit_data['id_buku']; ?>">
            <input type="hidden" name="ubah_buku" value="1">
        <?php else: ?>
            <input type="hidden" name="tambah_buku" value="1">
        <?php endif; ?>

        <label for="judul_buku">Judul Buku:</label>
        <input type="text" id="judul_buku" name="judul_buku" 
               value="<?php echo $edit_data ? htmlspecialchars($edit_data['judul_buku']) : ''; ?>" required><br><br>

        <label for="id_kategori">Kategori:</label>
        <select id="id_kategori" name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php 
            // Loop untuk menampilkan kategori di dropdown
            mysqli_data_seek($data_kategori_dropdown, 0); // Reset pointer
            while($kat = mysqli_fetch_assoc($data_kategori_dropdown)): 
                $selected = ($edit_data && $edit_data['id_kategori'] == $kat['id_kategori']) ? 'selected' : '';
            ?>
            <option value="<?php echo $kat['id_kategori']; ?>" <?php echo $selected; ?>>
                <?php echo htmlspecialchars($kat['nama_kategori']); ?>
            </option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="penulis">Penulis:</label>
        <input type="text" id="penulis" name="penulis" 
               value="<?php echo $edit_data ? htmlspecialchars($edit_data['penulis']) : ''; ?>"><br><br>

        <label for="penerbit">Penerbit:</label>
        <input type="text" id="penerbit" name="penerbit" 
               value="<?php echo $edit_data ? htmlspecialchars($edit_data['penerbit']) : ''; ?>"><br><br>

        <label for="tahun_terbit">Tahun Terbit:</label>
        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="<?php echo date('Y'); ?>"
               value="<?php echo $edit_data ? htmlspecialchars($edit_data['tahun_terbit']) : ''; ?>"><br><br>
        
        <button type="submit"><?php echo $edit_data ? 'Simpan Perubahan' : 'Tambah Buku'; ?></button>
        <?php if ($edit_data): ?>
            <a href="buku.php?page=<?php echo $page; ?>">Batal</a>
        <?php endif; ?>
    </form>

    <hr>

    <h3>Data-Data Buku</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Tanggal Input</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = $start + 1;
            while($row = mysqli_fetch_assoc($data_buku)): 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['judul_buku']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                <td><?php echo htmlspecialchars($row['tahun_terbit']); ?></td>
                <td><?php echo date('d-m-Y H:i:s', strtotime($row['tanggal_input'])); ?></td>
                <td>
                    <a href="buku.php?aksi=edit&id=<?php echo $row['id_buku']; ?>&page=<?php echo $page; ?>">Ubah</a> |
                    <a href="buku.php?aksi=hapus&id=<?php echo $row['id_buku']; ?>&page=<?php echo $page; ?>" 
                       onclick="return confirm('Yakin ingin menghapus buku ini?');">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (mysqli_num_rows($data_buku) == 0 && $total_rows > 0): ?>
            <tr>
                <td colspan="8">Halaman ini kosong. Silakan kembali ke halaman sebelumnya.</td>
            </tr>
            <?php elseif (mysqli_num_rows($data_buku) == 0): ?>
            <tr>
                <td colspan="8">Tidak ada data buku yang ditemukan.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="pagination">
        <?php if ($total_pages > 1): ?>
            <?php if ($page > 1): ?>
                <a href="buku.php?page=<?php echo $page - 1; ?>">Previous</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                    <strong><?php echo $i; ?></strong>
                <?php else: ?>
                    <a href="buku.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="buku.php?page=<?php echo $page + 1; ?>">Next</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

</body>
</html>