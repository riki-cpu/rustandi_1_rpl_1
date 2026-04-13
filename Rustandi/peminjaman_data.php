<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi Halaman: Harus login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Fitur Hapus Transaksi: Hanya Admin yang bisa hapus log
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id_peminjaman='$id'");
    header("location:peminjaman_data.php?pesan=dihapus");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman | E-BORROW</title>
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
            --warning: #fdcb6e;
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

        /* TABLE */
        .content-box { background: var(--white); padding: 30px; border-radius: 16px; box-shadow: 0 10px 20px rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 13px; text-transform: uppercase; border-bottom: 2px solid var(--light-bg); }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); }
        
        /* STATUS BADGE */
        .badge {
            padding: 5px 12px; border-radius: 6px; font-weight: 700; font-size: 11px; text-transform: uppercase;
        }
        .status-pinjam { background: rgba(108, 92, 231, 0.1); color: var(--purple-primary); }
        .status-kembali { background: rgba(0, 184, 148, 0.1); color: var(--success); }
        .status-proses { background: rgba(253, 203, 110, 0.1); color: #e17055; }
        .status-tolak { background: rgba(255, 118, 117, 0.1); color: var(--danger); }

        .user-name { font-weight: 700; color: var(--text-main); display: block; }
        .tool-name { color: var(--blue-secondary); font-weight: 600; }

        .btn-delete { color: var(--danger); text-decoration: none; font-weight: 600; font-size: 13px; }
        .btn-delete:hover { text-decoration: underline; }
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
        <a href="kategori_data.php">Kategori Alat</a>
        <a href="peminjaman_data.php" class="active">Riwayat Pinjam</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" style="margin-top:50px; color:var(--danger)">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Riwayat Peminjaman</h1>
        </div>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Peminjam</th>
                        <th>Alat & Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <th width="100">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT p.*, u.nama_lengkap, a.nama_alat 
                            FROM peminjaman p 
                            JOIN users u ON p.id_user = u.id_user 
                            JOIN alat a ON p.id_alat = a.id_alat 
                            ORDER BY p.id_peminjaman DESC";
                    $query = mysqli_query($conn, $sql);
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='6' align='center' style='padding:40px; color:#ccc;'>Belum ada riwayat transaksi.</td></tr>";
                    }

                    while ($row = mysqli_fetch_array($query)) {
                        $status = $row['status'];
                        // Tentukan class badge berdasarkan status
                        $badge_class = "status-proses"; // default
                        if($status == 'pinjam') $badge_class = "status-pinjam";
                        if($status == 'kembali') $badge_class = "status-kembali";
                        if($status == 'ditolak') $badge_class = "status-tolak";
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <span class="user-name"><?= $row['nama_lengkap']; ?></span>
                        </td>
                        <td>
                            <span class="tool-name"><?= $row['nama_alat']; ?></span>
                            <small style="color: var(--text-muted);"> (<?= $row['jumlah_pinjam']; ?> Unit)</small>
                        </td>
                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td>
                            <span class="badge <?= $badge_class; ?>">
                                <?= $status; ?>
                            </span>
                        </td>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <td>
                            <a href="peminjaman_data.php?hapus=<?= $row['id_peminjaman']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Hapus permanen log transaksi ini?')">Hapus</a>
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