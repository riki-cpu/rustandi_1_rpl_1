<?php
ob_start();
session_start();
include 'db/koneksi.php';

// Proteksi: Hanya Petugas yang bisa mengakses halaman ini
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Stok Alat | Petugas E-BORROW</title>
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

        /* TABLE */
        .content-box { background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; border-bottom: 2px solid var(--light-bg); }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); }
        
        /* STOK BADGE */
        .badge-stok {
            padding: 5px 12px; border-radius: 20px; font-weight: 700; font-size: 12px;
        }
        .stok-aman { background: var(--emerald-light); color: var(--emerald-primary); }
        .stok-kritis { background: #fff1f2; color: var(--danger); }

        .merk-label { 
            display: inline-block; background: #f3f4f6; color: #374151; 
            padding: 2px 8px; border-radius: 4px; font-size: 11px; margin-top: 5px;
        }

        .logout-btn { color: #f87171 !important; margin-top: 50px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php">Panel Utama</a>
        <a href="persetujuan_petugas.php">Persetujuan Pinjam</a>
        <a href="pengembalian_petugas.php">Konfirmasi Kembali</a>
        <a href="alat_data_petugas.php" class="active">Cek Stok Alat</a>
        <a href="laporan.php">Laporan Kerja</a>
        <a href="logout.php" class="logout-btn">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Pemantauan Inventaris Alat</h1>
            <p style="color: var(--text-muted); font-size: 14px;">Data ketersediaan barang di gudang saat ini.</p>
        </div>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kategori</th>
                        <th>Nama Alat & Merk</th>
                        <th>Sisa Stok</th>
                        <th>Status Gudang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT alat.*, kategori.nama_kategori 
                            FROM alat 
                            LEFT JOIN kategori ON alat.id_kategori = kategori.id_kategori 
                            ORDER BY alat.nama_alat ASC";
                    $query = mysqli_query($conn, $sql);
                    
                    while ($row = mysqli_fetch_array($query)) {
                        $stok = $row['stok'];
                        // Logika warna status
                        if($stok <= 0) {
                            $status_text = "HABIS";
                            $badge_class = "stok-kritis";
                        } elseif($stok <= 3) {
                            $status_text = "STOK MENIPIS";
                            $badge_class = "stok-kritis";
                        } else {
                            $status_text = "TERSEDIA";
                            $badge_class = "stok-aman";
                        }
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><span style="color: var(--emerald-primary); font-weight: 600; font-size: 12px;"><?= strtoupper($row['nama_kategori'] ?? 'UMUM'); ?></span></td>
                        <td>
                            <b style="display: block;"><?= $row['nama_alat']; ?></b>
                            <span class="merk-label"><?= $row['merk']; ?></span>
                        </td>
                        <td><b style="font-size: 16px;"><?= $stok; ?></b> <small>Unit</small></td>
                        <td>
                            <span class="badge-stok <?= $badge_class; ?>">
                                <?= $status_text; ?>
                            </span>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>