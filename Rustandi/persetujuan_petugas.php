<?php
ob_start();
session_start();
include 'db/koneksi.php';

// 1. PROTEKSI AKSES: Hanya Petugas yang bisa masuk
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}

// 2. MESIN PROSES: Logika Setujui atau Tolak
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $aksi = $_GET['aksi'];

    if ($aksi == 'setuju') {
        // Ambil data peminjaman untuk cek jumlah yang diminta
        $cek_pinjam = mysqli_query($conn, "SELECT id_alat, jumlah_pinjam FROM peminjaman WHERE id_peminjaman='$id'");
        $data_p = mysqli_fetch_assoc($cek_pinjam);
        $id_alat = $data_p['id_alat'];
        $qty = $data_p['jumlah_pinjam'];

        // Update status jadi 'pinjam' dan potong stok alat
        mysqli_query($conn, "UPDATE peminjaman SET status='pinjam' WHERE id_peminjaman='$id'");
        mysqli_query($conn, "UPDATE alat SET stok = stok - $qty WHERE id_alat='$id_alat'");
        
        header("location:persetujuan_petugas.php?pesan=disetujui");
    } elseif ($aksi == 'tolak') {
        // Update status jadi 'ditolak'
        mysqli_query($conn, "UPDATE peminjaman SET status='ditolak' WHERE id_peminjaman='$id'");
        header("location:persetujuan_petugas.php?pesan=ditolak");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Pinjam | Petugas E-BORROW</title>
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
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; background-color: var(--light-bg); color: var(--text-main); min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { 
            width: 260px; background: var(--dark-sidebar); color: white; 
            position: fixed; height: 100%; padding-top: 20px;
        }
        .sidebar h2 { text-align: center; color: var(--emerald-primary); margin-bottom: 40px; font-size: 22px; font-weight: 800; }
        .sidebar a { 
            display: block; padding: 14px 25px; color: #9ca3af; text-decoration: none; 
            font-size: 14px; transition: 0.3s; border-left: 4px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active { background: rgba(16, 185, 129, 0.1); color: white; border-left: 4px solid var(--emerald-primary); }
        .sidebar a.active { background: var(--emerald-primary); color: white; }

        /* MAIN CONTENT */
        .main { margin-left: 260px; width: 100%; padding: 40px; }
        .header { margin-bottom: 30px; }
        .header h1 { font-size: 26px; font-weight: 700; color: var(--emerald-dark); }

        /* ALERT */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 600; }
        .alert-success { background: var(--emerald-light); color: var(--emerald-primary); }
        .alert-danger { background: #fef2f2; color: var(--danger); }

        /* TABLE */
        .content-box { background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; border-bottom: 2px solid var(--light-bg); }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); vertical-align: middle; }
        
        .user-info b { display: block; color: var(--text-main); font-size: 15px; }
        .user-info span { font-size: 12px; color: var(--text-muted); }

        /* BUTTONS */
        .btn-group { display: flex; gap: 10px; }
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 700; transition: 0.2s; }
        .btn-setuju { background: var(--emerald-primary); color: white; }
        .btn-setuju:hover { background: var(--emerald-dark); }
        .btn-tolak { background: #fee2e2; color: var(--danger); }
        .btn-tolak:hover { background: var(--danger); color: white; }

        .badge-proses { background: #fffbeb; color: var(--warning); padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php">Panel Utama</a>
        <a href="persetujuan_petugas.php" class="active">Persetujuan Pinjam</a>
        <a href="pengembalian_petugas.php">Konfirmasi Kembali</a>
        <a href="alat_data_petugas.php">Cek Stok Alat</a>
        <a href="laporan.php">Laporan Kerja</a>
        <a href="logout.php" style="margin-top:50px; color:#f87171">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Persetujuan Peminjaman</h1>
            <p style="color: var(--text-muted);">Verifikasi permintaan alat dari siswa di bawah ini.</p>
        </div>

        <?php if(isset($_GET['pesan'])): ?>
            <?php if($_GET['pesan'] == 'disetujui'): ?>
                <div class="alert alert-success">Permintaan berhasil disetujui. Stok alat telah otomatis berkurang.</div>
            <?php elseif($_GET['pesan'] == 'ditolak'): ?>
                <div class="alert alert-danger">Permintaan peminjaman telah ditolak.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat & Qty</th>
                        <th>Tanggal Ajuan</th>
                        <th>Status</th>
                        <th>Opsi Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.*, u.nama_lengkap, a.nama_alat, a.merk 
                            FROM peminjaman p 
                            JOIN users u ON p.id_user = u.id_user 
                            JOIN alat a ON p.id_alat = a.id_alat 
                            WHERE p.status = 'proses'
                            ORDER BY p.id_peminjaman ASC";
                    $query = mysqli_query($conn, $sql);
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='5' align='center' style='padding:50px; color:#9ca3af;'>Tidak ada permintaan menunggu saat ini.</td></tr>";
                    }

                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td class="user-info">
                            <b><?= $row['nama_lengkap']; ?></b>
                            <span>Siswa / Peminjam</span>
                        </td>
                        <td>
                            <b style="color: var(--emerald-dark);"><?= $row['nama_alat']; ?></b><br>
                            <small><?= $row['merk']; ?> (<?= $row['jumlah_pinjam']; ?> Unit)</small>
                        </td>
                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td><span class="badge-proses">PENDING</span></td>
                        <td>
                            <div class="btn-group">
                                <a href="persetujuan_petugas.php?aksi=setuju&id=<?= $row['id_peminjaman']; ?>" 
                                   class="btn btn-setuju" 
                                   onclick="return confirm('Setujui peminjaman alat ini?')">Setujui</a>
                                
                                <a href="persetujuan_petugas.php?aksi=tolak&id=<?= $row['id_peminjaman']; ?>" 
                                   class="btn btn-tolak" 
                                   onclick="return confirm('Tolak permintaan pinjaman?')">Tolak</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>