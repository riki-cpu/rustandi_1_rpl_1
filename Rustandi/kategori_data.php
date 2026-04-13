<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi Halaman: Admin & Petugas boleh melihat, tapi hanya Admin yang bisa hapus
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Logika Hapus Kategori (Hanya Admin)
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    // Cek apakah ada alat yang masih menggunakan kategori ini sebelum dihapus
    $cek_alat = mysqli_query($conn, "SELECT * FROM alat WHERE id_kategori='$id'");
    if(mysqli_num_rows($cek_alat) > 0) {
        header("location:kategori_data.php?pesan=gagal_hapus");
    } else {
        mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori='$id'");
        header("location:kategori_data.php?pesan=terhapus");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Alat | E-BORROW</title>
    <style>
        :root {
            --purple-primary: #6c5ce7;
            --blue-secondary: #0984e3;
            --dark-sidebar: #1e272e;
            --light-bg: #f5f6fa;
            --white: #ffffff;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --danger: #ff7675;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        
        body { display: flex; background-color: var(--light-bg); color: var(--text-main); min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { 
            width: 260px; 
            background: var(--dark-sidebar); 
            color: white; 
            position: fixed; 
            height: 100%; 
            padding-top: 20px;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar h2 { 
            text-align: center; 
            color: var(--purple-primary); 
            margin-bottom: 40px; 
            font-size: 24px;
            font-weight: 800;
        }

        .sidebar a { 
            display: block; 
            padding: 15px 25px; 
            color: #a4b0be; 
            text-decoration: none; 
            font-size: 15px;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover, .sidebar a.active { 
            background: rgba(108, 92, 231, 0.1);
            color: white; 
            border-left: 4px solid var(--purple-primary);
        }

        .sidebar a.active { background: var(--purple-primary); color: white; }

        /* MAIN CONTENT */
        .main { margin-left: 260px; width: 100%; padding: 40px; }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 { font-size: 28px; font-weight: 700; }

        .btn-tambah {
            background: var(--purple-primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-tambah:hover { background: var(--blue-secondary); transform: translateY(-2px); }

        /* TABLE CONTAINER */
        .content-box { 
            background: var(--white); 
            padding: 30px; 
            border-radius: 16px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.03); 
        }

        table { width: 100%; border-collapse: collapse; }
        th { 
            text-align: left; 
            padding: 15px; 
            color: var(--text-muted); 
            font-size: 13px; 
            text-transform: uppercase;
            border-bottom: 2px solid var(--light-bg); 
        }
        td { padding: 15px; font-size: 15px; border-bottom: 1px solid var(--light-bg); vertical-align: middle; }
        
        /* ALERT */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .alert-success { background: rgba(0, 184, 148, 0.1); color: #00b894; }
        .alert-danger { background: rgba(255, 118, 117, 0.1); color: var(--danger); }

        /* ACTIONS */
        .btn-action {
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-right: 15px;
        }
        .btn-edit { color: var(--blue-secondary); }
        .btn-delete { color: var(--danger); }

        .logout-btn { color: var(--danger) !important; margin-top: 50px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php">Dashboard</a>
        <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="user_data.php">Manajemen User</a>
        <?php endif; ?>
        <a href="alat_data.php">Data Alat</a>
        <a href="kategori_data.php" class="active">Kategori Alat</a>
        <a href="peminjaman_data.php">Riwayat Pinjam</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" class="logout-btn">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Kategori Alat</h1>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="kategori_tambah.php" class="btn-tambah">+ Kategori Baru</a>
            <?php endif; ?>
        </div>

        <?php if(isset($_GET['pesan'])): ?>
            <?php if($_GET['pesan'] == 'terhapus'): ?>
                <div class="alert alert-success">Kategori berhasil dihapus.</div>
            <?php elseif($_GET['pesan'] == 'gagal_hapus'): ?>
                <div class="alert alert-danger">Gagal hapus! Kategori masih digunakan oleh beberapa alat.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th>Nama Kategori</th>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <th width="150">Opsi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='3' align='center' style='padding:40px; color:#ccc;'>Belum ada kategori.</td></tr>";
                    }

                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><b style="color: var(--text-main);"><?= $row['nama_kategori']; ?></b></td>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <td>
                            <a href="kategori_edit.php?id=<?= $row['id_kategori']; ?>" class="btn-action btn-edit">Edit</a>
                            <a href="kategori_data.php?hapus=<?= $row['id_kategori']; ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Menghapus kategori ini mungkin mempengaruhi data alat. Lanjutkan?')">Hapus</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>