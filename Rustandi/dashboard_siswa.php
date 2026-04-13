<?php
ob_start();
session_start();
include 'db/koneksi.php';

// 1. PROTEKSI AKSES: Hanya Siswa/Peminjam
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'peminjam') {
    header("location:login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// 2. LOGIKA PINJAM: Masuk ke antrean 'proses'
if (isset($_GET['aksi']) && $_GET['aksi'] == 'ajukan') {
    $id_alat = mysqli_real_escape_string($conn, $_GET['id']);
    $tgl_pinjam = date('Y-m-d');
    
    // Cek apakah stok masih ada sebelum mengizinkan klik
    $cek_stok = mysqli_query($conn, "SELECT stok FROM alat WHERE id_alat='$id_alat'");
    $s = mysqli_fetch_assoc($cek_stok);

    if($s['stok'] > 0) {
        $input = mysqli_query($conn, "INSERT INTO peminjaman (id_user, id_alat, tanggal_pinjam, jumlah_pinjam, status) 
                                     VALUES ('$id_user', '$id_alat', '$tgl_pinjam', '1', 'proses')");
        header("location:dashboard_siswa.php?pesan=berhasil");
    } else {
        header("location:dashboard_siswa.php?pesan=habis");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Dashboard | E-BORROW</title>
    <style>
        :root {
            --blue-primary: #0984e3;
            --blue-light: #e1f5fe;
            --dark-text: #2d3436;
            --gray-text: #636e72;
            --white: #ffffff;
            --success: #00b894;
            --warning: #f1c40f;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f7ff; color: var(--dark-text); padding-bottom: 50px; }

        /* NAVBAR */
        .navbar { 
            background: var(--white); padding: 15px 50px; 
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky; top: 0; z-index: 1000;
        }
        .navbar h2 { color: var(--blue-primary); font-weight: 800; font-size: 20px; }
        .user-info { font-size: 14px; font-weight: 600; }
        .logout-link { color: #ff7675; text-decoration: none; margin-left: 20px; }

        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        .welcome-card {
            background: linear-gradient(135deg, var(--blue-primary), #6c5ce7);
            color: white; padding: 30px; border-radius: 20px; margin-bottom: 30px;
        }

        /* GRID LAYOUT */
        .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }

        /* TOOL LIST */
        .card { background: var(--white); border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .card h3 { margin-bottom: 20px; font-size: 18px; border-left: 4px solid var(--blue-primary); padding-left: 10px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; color: var(--gray-text); font-size: 12px; text-transform: uppercase; border-bottom: 1px solid #eee; }
        td { padding: 15px 12px; font-size: 14px; border-bottom: 1px solid #f9f9f9; }

        /* BUTTON PINJAM */
        .btn-pinjam {
            background: var(--blue-primary); color: white; padding: 6px 15px;
            border-radius: 6px; text-decoration: none; font-weight: 700; font-size: 12px;
            transition: 0.3s;
        }
        .btn-pinjam:hover { background: #0773c5; box-shadow: 0 4px 10px rgba(9, 132, 227, 0.3); }
        .btn-disabled { background: #dfe6e9; color: #b2bec3; cursor: not-allowed; pointer-events: none; }

        /* BADGES */
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 800; }
        .bg-proses { background: #fff9db; color: #f08c00; }
        .bg-pinjam { background: #e7f5ff; color: #1971c2; }
        .bg-kembali { background: #ebfbee; color: #2f9e44; }

        .alert { 
            padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 600;
            background: var(--blue-light); color: var(--blue-primary); 
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h2>E-BORROW</h2>
        <div class="user-info">
            Halo, <?= $_SESSION['nama_lengkap']; ?> (Siswa)
            <a href="logout.php" class="logout-link">Keluar</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-card">
            <h1>Selamat Datang di Inventaris Sekolah</h1>
            <p>Cari alat yang kamu butuhkan untuk praktik dan ajukan peminjaman dengan mudah.</p>
        </div>

        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil'): ?>
            <div class="alert">✅ Pengajuan berhasil! Silakan hubungi petugas di gudang untuk konfirmasi fisik.</div>
        <?php endif; ?>

        <div class="main-grid">
            <div class="card">
                <h3>Alat Tersedia</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Alat</th>
                            <th>Merk</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $alat = mysqli_query($conn, "SELECT * FROM alat WHERE stok > 0 ORDER BY nama_alat ASC");
                        while($a = mysqli_fetch_array($alat)):
                        ?>
                        <tr>
                            <td><b><?= $a['nama_alat']; ?></b></td>
                            <td><span style="color:var(--gray-text)"><?= $a['merk']; ?></span></td>
                            <td><b><?= $a['stok']; ?></b> <small>Unit</small></td>
                            <td>
                                <a href="dashboard_siswa.php?aksi=ajukan&id=<?= $a['id_alat']; ?>" 
                                   class="btn-pinjam" 
                                   onclick="return confirm('Ajukan pinjaman untuk alat ini?')">Pinjam</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h3>Status Pinjaman Saya</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Alat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $riwayat = mysqli_query($conn, "SELECT p.status, a.nama_alat 
                                                       FROM peminjaman p 
                                                       JOIN alat a ON p.id_alat = a.id_alat 
                                                       WHERE p.id_user = '$id_user' 
                                                       ORDER BY p.id_peminjaman DESC LIMIT 5");
                        
                        if(mysqli_num_rows($riwayat) == 0) echo "<tr><td colspan='2' style='color:#ccc; text-align:center;'>Belum ada riwayat.</td></tr>";

                        while($r = mysqli_fetch_array($riwayat)):
                            $st = $r['status'];
                            $class = ($st == 'proses') ? 'bg-proses' : (($st == 'pinjam') ? 'bg-pinjam' : 'bg-kembali');
                        ?>
                        <tr>
                            <td><?= $r['nama_alat']; ?></td>
                            <td><span class="badge <?= $class; ?>"><?= strtoupper($st); ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>