<?php
ob_start();
session_start();
include 'db/koneksi.php'; 

// Proteksi: Harus login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Fitur Hapus: Hanya untuk Admin
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM alat WHERE id_alat='$id'");
    header("location:alat_data.php?pesan=dihapus");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Alat | E-BORROW</title>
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
            --success: #00b894;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { display: flex; background-color: var(--light-bg); color: var(--text-main); min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { 
            width: 260px; background: var(--dark-sidebar); color: white; 
            position: fixed; height: 100%; padding-top: 20px;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar h2 { text-align: center; color: var(--purple-primary); margin-bottom: 40px; font-size: 24px; font-weight: 800; }
        .sidebar a { 
            display: block; padding: 15px 25px; color: #a4b0be; text-decoration: none; 
            font-size: 15px; transition: 0.3s; border-left: 4px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active { background: rgba(108, 92, 231, 0.1); color: white; border-left: 4px solid var(--purple-primary); }
        .sidebar a.active { background: var(--purple-primary); color: white; }

        /* MAIN CONTENT */
        .main { margin-left: 260px; width: 100%; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { font-size: 28px; font-weight: 700; }

        .btn-tambah {
            background: var(--purple-primary); color: white; padding: 10px 20px;
            border-radius: 8px; text-decoration: none; font-weight: 600; transition: 0.3s;
        }
        .btn-tambah:hover { background: var(--blue-secondary); transform: translateY(-2px); }

        /* TABLE */
        .content-box { background: var(--white); padding: 30px; border-radius: 16px; box-shadow: 0 10px 20px rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 13px; text-transform: uppercase; border-bottom: 2px solid var(--light-bg); }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); }
        
        /* STOK BADGE */
        .badge-stok {
            padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 12px;
        }
        .stok-ada { background: rgba(0, 184, 148, 0.1); color: var(--success); }
        .stok-habis { background: rgba(255, 118, 117, 0.1); color: var(--danger); }

        .kategori-label { color: var(--blue-secondary); font-size: 12px; font-weight: 600; display: block; margin-bottom: 4px; }

        .btn-action { text-decoration: none; font-size: 13px; font-weight: 600; margin-right: 10px; }
        .btn-edit { color: var(--blue-secondary); }
        .btn-delete { color: var(--danger); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php">Dashboard</a>
        <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="user_data.php">Manajemen User</a>
        <?php endif; ?>
        <a href="alat_data.php" class="active">Data Alat</a>
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php">Riwayat Pinjam</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" style="margin-top:50px; color:var(--danger)">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Inventaris Alat</h1>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="alat_tambah.php" class="btn-tambah">+ Tambah Alat</a>
            <?php endif; ?>
        </div>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Informasi Alat</th>
                        <th>Merk / Brand</th>
                        <th>Ketersediaan</th>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <th width="150">Opsi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT alat.*, kategori.nama_kategori 
                            FROM alat 
                            LEFT JOIN kategori ON alat.id_kategori = kategori.id_kategori 
                            ORDER BY id_alat DESC";
                    $query = mysqli_query($conn, $sql);
                    
                    while ($row = mysqli_fetch_array($query)) {
                        $stok = $row['stok'];
                        $stok_class = ($stok > 0) ? 'stok-ada' : 'stok-habis';
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <span class="kategori-label"><?= strtoupper($row['nama_kategori'] ?? 'UMUM'); ?></span>
                            <b style="font-size: 16px;"><?= $row['nama_alat']; ?></b>
                        </td>
                        <td><?= $row['merk']; ?></td>
                        <td>
                            <span class="badge-stok <?= $stok_class; ?>">
                                <?= $stok; ?> Unit Tersedia
                            </span>
                        </td>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <td>
                            <a href="alat_edit.php?id=<?= $row['id_alat']; ?>" class="btn-action btn-edit">Edit</a>
                            <a href="alat_data.php?hapus=<?= $row['id_alat']; ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Hapus alat ini dari inventaris?')">Hapus</a>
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