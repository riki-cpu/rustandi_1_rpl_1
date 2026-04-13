<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi Akses
if (!isset($_SESSION['username'])) { 
    header("location:login.php"); 
    exit; 
}

$role = $_SESSION['role'];

// Tangkap tanggal dari form jika ada
$tgl_mulai   = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman | E-BORROW</title>
    <style>
        :root {
            --admin-color: #1a237e;
            --petugas-color: #064e3b;
            --accent: #10b981;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }
        body { display: flex; background-color: #f8fafc; min-height: 100vh; }

        /* SIDEBAR DYNAMIC COLOR */
        .sidebar { 
            width: 260px; 
            background: <?php echo ($role == 'admin') ? 'var(--admin-color)' : 'var(--petugas-color)'; ?>; 
            color: white; position: fixed; height: 100%; padding-top: 20px; 
        }
        .sidebar h2 { text-align: center; margin-bottom: 40px; font-size: 22px; font-weight: 800; }
        .sidebar a { display: block; padding: 15px 25px; color: #cbd5e1; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); color: white; }

        /* MAIN CONTENT */
        .main { margin-left: 260px; width: 100%; padding: 40px; }
        
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin-bottom: 25px; }
        .card h3 { margin-bottom: 20px; color: #334155; }

        /* FORM FILTER */
        .filter-group { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .form-control { display: flex; flex-direction: column; gap: 5px; }
        .form-control label { font-size: 12px; font-weight: 600; color: #64748b; }
        input[type="date"] { padding: 10px; border: 1px solid #e2e8f0; border-radius: 6px; outline: none; }
        
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 14px; transition: 0.2s; }
        .btn-filter { background: #3b82f6; color: white; }
        .btn-print { background: #64748b; color: white; text-decoration: none; display: inline-block; }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f1f5f9; text-align: left; padding: 12px; font-size: 12px; color: #475569; text-transform: uppercase; }
        td { padding: 15px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        .badge { padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .bg-pinjam { background: #fffbeb; color: #92400e; }
        .bg-kembali { background: #ecfdf5; color: #065f46; }

        /* PRINT STYLE */
        @media print {
            .sidebar, .btn-group, .filter-card, .no-print { display: none !important; }
            .main { margin-left: 0; padding: 0; width: 100%; }
            body { background: white; }
            .card { box-shadow: none; border: none; }
            .print-header { display: block !important; text-align: center; margin-bottom: 30px; }
        }
        .print-header { display: none; }
    </style>
</head>
<body>

    <div class="sidebar no-print">
        <h2>E-BORROW</h2>
        <?php if($role == 'admin'): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="user_data.php">Manajemen User</a>
            <a href="alat_data.php">Data Alat</a>
            <a href="kategori_data.php">Kategori Alat</a>
            <a href="peminjaman_data.php">Data Peminjaman</a>
            <a href="pengembalian_data.php">Data Pengembalian</a>
        <?php else: ?>
            <a href="dashboard_petugas.php">Panel Utama</a>
            <a href="persetujuan_petugas.php">Persetujuan Pinjam</a>
            <a href="pengembalian_petugas.php">Konfirmasi Kembali</a>
            <a href="alat_data_petugas.php">Cek Stok Alat</a>
        <?php endif; ?>
        <a href="laporan.php" style="background: rgba(255,255,255,0.1);">Laporan</a>
        <a href="logout.php" style="color: #f87171; margin-top: 20px;">Keluar</a>
    </div>

    <div class="main">
        <div class="no-print">
            <h1 style="margin-bottom: 20px;">Laporan Peminjaman</h1>
        </div>

        <div class="card filter-card no-print">
            <form action="" method="GET" class="filter-group">
                <div class="form-control">
                    <label>TANGGAL MULAI</label>
                    <input type="date" name="tgl_mulai" value="<?= $tgl_mulai ?>" required>
                </div>
                <div class="form-control">
                    <label>TANGGAL SELESAI</label>
                    <input type="date" name="tgl_selesai" value="<?= $tgl_selesai ?>" required>
                </div>
                <button type="submit" class="btn btn-filter">Filter Data</button>
                <?php if($tgl_mulai && $tgl_selesai): ?>
                    <a href="javascript:window.print()" class="btn btn-print">Cetak PDF / Print</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <div class="print-header">
                <h1>LAPORAN PEMINJAMAN ALAT</h1>
                <p>Periode: <?= date('d M Y', strtotime($tgl_mulai)) ?> s/d <?= date('d M Y', strtotime($tgl_selesai)) ?></p>
                <hr style="margin: 20px 0;">
            </div>

            <?php if($tgl_mulai && $tgl_selesai): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tgl Pinjam</th>
                        <th>Nama Peminjam</th>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT p.*, u.nama_lengkap, a.nama_alat 
                                               FROM peminjaman p 
                                               JOIN users u ON p.id_user = u.id_user 
                                               JOIN alat a ON p.id_alat = a.id_alat 
                                               WHERE p.tanggal_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                                               ORDER BY p.tanggal_pinjam ASC");
                    
                    if(mysqli_num_rows($sql) == 0) {
                        echo "<tr><td colspan='6' align='center' style='padding:30px;'>Data tidak ditemukan pada rentang tanggal ini.</td></tr>";
                    }

                    while($d = mysqli_fetch_array($sql)):
                        $st_class = ($d['status'] == 'pinjam') ? 'bg-pinjam' : 'bg-kembali';
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= date('d/m/Y', strtotime($d['tanggal_pinjam'])); ?></td>
                        <td><b><?= $d['nama_lengkap']; ?></b></td>
                        <td><?= $d['nama_alat']; ?></td>
                        <td><?= $d['jumlah_pinjam']; ?> Unit</td>
                        <td><span class="badge <?= $st_class ?>"><?= strtoupper($d['status']); ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div style="margin-top: 50px; display: none;" class="print-header">
                <div style="float: right; text-align: center; width: 200px;">
                    <p>Cimahi, <?= date('d F Y') ?></p>
                    <p>Mengetahui,</p>
                    <br><br><br>
                    <p><b>( ________________ )</b></p>
                    <p><?= ucfirst($role) ?> Inventaris</p>
                </div>
                <div style="clear: both;"></div>
            </div>

            <?php else: ?>
                <p style="text-align: center; color: #64748b; padding: 20px;">Silakan pilih tanggal mulai dan selesai untuk menampilkan laporan.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>