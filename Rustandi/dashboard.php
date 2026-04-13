<?php 
session_start();
include 'db/koneksi.php';

// Proteksi Halaman: Jika bukan admin, lempar ke login
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("location:login.php");
    exit;
}

// Ambil Data Statistik
$res_alat    = mysqli_query($conn, "SELECT COUNT(*) AS total FROM alat");
$data_alat   = mysqli_fetch_assoc($res_alat);

$res_pinjam  = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='pinjam'");
$data_pinjam = mysqli_fetch_assoc($res_pinjam);

$res_user    = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$data_user   = mysqli_fetch_assoc($res_user);

$res_proses  = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='proses'");
$data_proses = mysqli_fetch_assoc($res_proses);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | E-BORROW</title>
    <style>
        :root {
            --purple-primary: #6c5ce7;
            --blue-secondary: #0984e3;
            --dark-sidebar: #1e272e;
            --light-bg: #f5f6fa;
            --white: #ffffff;
            --text-main: #2d3436;
            --text-muted: #636e72;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        
        body { display: flex; background-color: var(--light-bg); color: var(--text-main); min-height: 100vh; }

        /* SIDEBAR STYLING */
        .sidebar { 
            width: 260px; 
            background: var(--dark-sidebar); 
            color: white; 
            position: fixed; 
            height: 100%; 
            padding-top: 20px;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            z-index: 100;
        }
        
        .sidebar h2 { 
            text-align: center; 
            color: var(--purple-primary); 
            margin-bottom: 40px; 
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .sidebar a { 
            display: block; 
            padding: 15px 25px; 
            color: #a4b0be; 
            text-decoration: none; 
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover, .sidebar a.active { 
            background: rgba(108, 92, 231, 0.1);
            color: white; 
            border-left: 4px solid var(--purple-primary);
        }

        .sidebar a.active {
            background: var(--purple-primary);
            color: white;
        }

        /* MAIN CONTENT STYLING */
        .main { margin-left: 260px; width: 100%; padding: 40px; }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h1 { font-size: 28px; font-weight: 700; }
        .header .user-info { color: var(--text-muted); font-weight: 500; }

        /* STATS CARDS */
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 25px; 
            margin-bottom: 40px; 
        }

        .stat-card { 
            background: var(--white); 
            padding: 25px; 
            border-radius: 16px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
            border-bottom: 4px solid var(--purple-primary);
            transition: transform 0.3s ease;
        }

        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 { font-size: 13px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .stat-card p { font-size: 32px; font-weight: 800; color: var(--text-main); }
        
        /* TABLE STYLING */
        .content-box { 
            background: var(--white); 
            padding: 30px; 
            border-radius: 16px; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.03); 
        }

        .content-box h3 { margin-bottom: 25px; font-size: 18px; display: flex; align-items: center; }
        .content-box h3::before { content: ''; width: 4px; height: 18px; background: var(--blue-secondary); margin-right: 12px; border-radius: 2px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 14px; border-bottom: 2px solid var(--light-bg); }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        
        .bg-purple { background: rgba(108, 92, 231, 0.1); color: var(--purple-primary); }
        .bg-blue { background: rgba(9, 132, 227, 0.1); color: var(--blue-secondary); }

        .logout-btn { color: #ff7675 !important; margin-top: 50px; }
        .logout-btn:hover { background: rgba(255, 118, 117, 0.1) !important; border-left-color: #ff7675 !important; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="user_data.php">Manajemen User</a>
        <a href="alat_data.php">Data Alat</a>
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php">Riwayat Pinjam</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" class="logout-btn">Keluar Sistem</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Ringkasan Statistik</h1>
            <div class="user-info">
                Selamat Datang, <b><?= $_SESSION['nama_lengkap']; ?></b> (Admin)
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Alat</h3>
                <p><?= $data_alat['total']; ?></p>
            </div>
            <div class="stat-card" style="border-bottom-color: var(--blue-secondary);">
                <h3>Sedang Dipinjam</h3>
                <p><?= $data_pinjam['total']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Pengguna</h3>
                <p><?= $data_user['total']; ?></p>
            </div>
            <div class="stat-card" style="border-bottom-color: #fdcb6e;">
                <h3>Menunggu Approval</h3>
                <p><?= $data_proses['total']; ?></p>
            </div>
        </div>

        <div class="content-box">
            <h3>Aktivitas Peminjaman Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat 
                                                 FROM peminjaman p 
                                                 JOIN users u ON p.id_user = u.id_user 
                                                 JOIN alat a ON p.id_alat = a.id_alat 
                                                 ORDER BY p.id_peminjaman DESC LIMIT 5");
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='4' align='center' style='color:#ccc; padding:30px;'>Belum ada aktivitas.</td></tr>";
                    }

                    while($row = mysqli_fetch_array($query)): 
                        $status = $row['status'];
                        $badge_color = ($status == 'pinjam') ? 'bg-purple' : 'bg-blue';
                    ?>
                    <tr>
                        <td style="font-weight: 600; color: var(--text-main);"><?= $row['nama_lengkap']; ?></td>
                        <td><?= $row['nama_alat']; ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td>
                            <span class="status-badge <?= $badge_color; ?>">
                                <?= $status; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>