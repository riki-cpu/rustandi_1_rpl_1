<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi Halaman: Harus login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Fitur Hapus Riwayat: Hanya Admin
if (isset($_GET['hapus']) && $_SESSION['role'] == 'admin') {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id_peminjaman='$id'");
    header("location:pengembalian_data.php?pesan=terhapus");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengembalian | E-BORROW</title>
    <style>
        :root {
            --purple-primary: #6c5ce7;
            --blue-secondary: #0984e3;
            --dark-sidebar: #1e272e;
            --light-bg: #f5f6fa;
            --white: #ffffff;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --success: #00b894;
            --danger: #ff7675;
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
        .header { margin-bottom: 30px; }
        .header h1 { font-size: 28px; font-weight: 700; }

        /* TABLE */
        .content-box { background: var(--white); padding: 30px; border-radius: 16px; box-shadow: 0 10px 20px rgba(0,0,0,0.03); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 13px; text-transform: uppercase; border-bottom: 2px solid var(--light-bg); }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); }
        
        .badge-kembali {
            padding: 5px 12px; border-radius: 6px; font-weight: 700; font-size: 11px;
            background: rgba(0, 184, 148, 0.1); color: var(--success);
        }

        .text-bold { font-weight: 700; color: var(--text-main); }
        .text-blue { color: var(--blue-secondary); font-weight: 600; }
        
        .btn-delete { color: var(--danger); text-decoration: none; font-size: 13px; font-weight: 600; }
        .btn-delete:hover { text-decoration: underline; }

        .alert { background: rgba(0, 184, 148, 0.1); color: var(--success); padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600; }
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
        <a href="peminjaman_data.php">Riwayat Pinjam</a>
        <a href="pengembalian_data.php" class="active">Data Kembali</a>
        <a href="laporan.php">Cetak Laporan</a>
        <a href="logout.php" style="margin-top:50px; color:var(--danger)">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Riwayat Pengembalian</h1>
        </div>

        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'terhapus'): ?>
            <div class="alert">Data riwayat berhasil dihapus.</div>
        <?php endif; ?>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Peminjam</th>
                        <th>Alat yang Dikembalikan</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <th width="80">Aksi</th>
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
                            WHERE p.status = 'kembali'
                            ORDER BY p.tanggal_kembali DESC";
                    $query = mysqli_query($conn, $sql);
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='7' align='center' style='padding:40px; color:#ccc;'>Belum ada data pengembalian selesai.</td></tr>";
                    }

                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><span class="text-bold"><?= $row['nama_lengkap']; ?></span></td>
                        <td>
                            <span class="text-blue"><?= $row['nama_alat']; ?></span>
                            <small>(<?= $row['jumlah_pinjam']; ?> Unit)</small>
                        </td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td><b style="color: var(--text-main);"><?= date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></b></td>
                        <td>
                            <span class="badge-kembali">SELESAI</span>
                        </td>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                        <td>
                            <a href="pengembalian_data.php?hapus=<?= $row['id_peminjaman']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Hapus permanen riwayat pengembalian ini?')">Hapus</a>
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