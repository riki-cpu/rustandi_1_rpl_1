<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi Halaman: Hanya Admin yang boleh masuk
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("location:login.php");
    exit;
}

// Logika Hapus User
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");
    header("location:user_data.php?pesan=terhapus");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User | E-BORROW</title>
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
            background: var(--blue-secondary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-tambah:hover { opacity: 0.9; transform: translateY(-2px); }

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
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); vertical-align: middle; }
        
        /* ROLE BADGES */
        .badge {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge-admin { background: rgba(108, 92, 231, 0.1); color: var(--purple-primary); }
        .badge-petugas { background: rgba(9, 132, 227, 0.1); color: var(--blue-secondary); }
        .badge-siswa { background: rgba(45, 52, 54, 0.1); color: var(--text-main); }

        /* ACTIONS */
        .btn-action {
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-right: 10px;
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
        <a href="user_data.php" class="active">Manajemen User</a>
        <a href="alat_data.php">Data Alat</a>
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php">Riwayat Pinjam</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" class="logout-btn">Keluar Sistem</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Daftar Pengguna</h1>
            <a href="user_tambah.php" class="btn-tambah">+ Tambah User Baru</a>
        </div>

        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'terhapus'): ?>
            <div style="background: #ffeaa7; color: #d63031; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                Data user berhasil dihapus dari sistem.
            </div>
        <?php endif; ?>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>No. Telepon</th>
                        <th>Role / Akses</th>
                        <th width="150">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC");
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='6' align='center' style='padding:40px; color:#ccc;'>Belum ada data user.</td></tr>";
                    }

                    while ($row = mysqli_fetch_array($query)) {
                        $role = $row['role'];
                        $badge_class = "badge-" . $role;
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><code style="background: #eee; padding: 2px 5px; border-radius: 4px;"><?= $row['username']; ?></code></td>
                        <td style="font-weight: 600;"><?= $row['nama_lengkap']; ?></td>
                        <td><?= $row['no_telepon'] ?: '-'; ?></td>
                        <td>
                            <span class="badge <?= $badge_class; ?>">
                                <?= strtoupper($role); ?>
                            </span>
                        </td>
                        <td>
                            <a href="user_edit.php?id=<?= $row['id_user']; ?>" class="btn-action btn-edit">Edit</a>
                            <a href="user_data.php?hapus=<?= $row['id_user']; ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>