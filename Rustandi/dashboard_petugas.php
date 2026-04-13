<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi: Hanya Petugas yang bisa mengakses halaman ini
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}

// Statistik Cepat untuk Petugas
$res_aktif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='pinjam'");
$data_aktif = mysqli_fetch_assoc($res_aktif);

$res_request = mysqli_query($conn, "SELECT COUNT(*) AS total FROM peminjaman WHERE status='proses'");
$data_request = mysqli_fetch_assoc($res_request);

$res_alat = mysqli_query($conn, "SELECT COUNT(*) AS total FROM alat");
$data_alat = mysqli_fetch_assoc($res_alat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Dashboard | E-BORROW</title>
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-primary: #10b981;
            --emerald-light: #ecfdf5;
            --dark-sidebar: #111827;
            --light-bg: #f9fafb;
            --white: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }
        
        body { display: flex; background-color: var(--light-bg); color: var(--text-main); min-height: 100vh; }

        /* SIDEBAR PETUGAS */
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
            color: var(--emerald-primary); 
            margin-bottom: 40px; 
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .sidebar a { 
            display: block; 
            padding: 14px 25px; 
            color: #9ca3af; 
            text-decoration: none; 
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover, .sidebar a.active { 
            background: rgba(16, 185, 129, 0.1);
            color: white; 
            border-left: 4px solid var(--emerald-primary);
        }

        .sidebar a.active { background: var(--emerald-primary); color: white; }

        /* MAIN CONTENT */
        .main { margin-left: 260px; width: 100%; padding: 40px; }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .header h1 { font-size: 26px; font-weight: 700; color: var(--emerald-dark); }
        .header .user-badge { 
            background: var(--emerald-light); 
            color: var(--emerald-dark);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* STATS CARDS */
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 
            gap: 20px; 
            margin-bottom: 40px; 
        }

        .stat-card { 
            background: var(--white); 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 5px;
            background: var(--emerald-primary);
        }

        .stat-card h3 { font-size: 12px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 8px; }
        .stat-card p { font-size: 28px; font-weight: 800; color: var(--text-main); }
        
        /* RECENT ACTIVITY TABLE */
        .content-box { 
            background: var(--white); 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); 
        }

        .content-box h3 { margin-bottom: 20px; font-size: 16px; color: var(--emerald-dark); }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; border-bottom: 1px solid #edf2f7; }
        td { padding: 15px 12px; font-size: 14px; border-bottom: 1px solid #edf2f7; }
        
        .badge-status {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }
        .bg-warning { background: #fffbeb; color: #b45309; } /* Untuk status proses */

        .logout-btn { color: #f87171 !important; margin-top: 40px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php" class="active">Panel Utama</a>
        <a href="persetujuan_petugas.php">Persetujuan Pinjam</a>
        <a href="pengembalian_petugas.php">Konfirmasi Kembali</a>
        <a href="alat_data.php">Cek Stok Alat</a>
        <a href="laporan.php">Laporan Kerja</a>
        <a href="logout.php" class="logout-btn">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Ringkasan Tugas Hari Ini</h1>
            <div class="user-badge">
                Petugas: <?= $_SESSION['nama_lengkap']; ?>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Permintaan Baru</h3>
                <p><?= $data_request['total']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Alat Sedang Dipinjam</h3>
                <p><?= $data_aktif['total']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Inventaris</h3>
                <p><?= $data_alat['total']; ?></p>
            </div>
        </div>

        <div class="content-box">
            <h3>Peminjaman Yang Perlu Disetujui</h3>
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Tgl Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat 
                                                 FROM peminjaman p 
                                                 JOIN users u ON p.id_user = u.id_user 
                                                 JOIN alat a ON p.id_alat = a.id_alat 
                                                 WHERE p.status = 'proses'
                                                 ORDER BY p.id_peminjaman DESC LIMIT 5");
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='4' align='center' style='color:#9ca3af; padding:20px;'>Tidak ada permintaan menunggu.</td></tr>";
                    }

                    while($row = mysqli_fetch_array($query)): 
                    ?>
                    <tr>
                        <td><b style="color:var(--text-main);"><?= $row['nama_lengkap']; ?></b></td>
                        <td><?= $row['nama_alat']; ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td>
                            <span class="badge-status bg-warning">MENUNGGU</span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>