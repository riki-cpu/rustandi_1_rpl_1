<?php
ob_start();
session_start();
include 'db/koneksi.php';

// 1. PROTEKSI AKSES: Hanya Petugas yang bisa masuk
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'petugas') {
    header("location:login.php");
    exit;
}

// 2. MESIN PROSES: Logika Konfirmasi Pengembalian
if (isset($_GET['aksi']) && $_GET['aksi'] == 'proses_kembali') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $tgl_kembali = date('Y-m-d');

    // Ambil data peminjaman untuk mengembalikan stok
    $cek_pinjam = mysqli_query($conn, "SELECT id_alat, jumlah_pinjam FROM peminjaman WHERE id_peminjaman='$id'");
    $data_p = mysqli_fetch_assoc($cek_pinjam);
    $id_alat = $data_p['id_alat'];
    $qty = $data_p['jumlah_pinjam'];

    // Update status jadi 'kembali', isi tanggal kembali, dan tambah stok alat lagi
    $update_status = mysqli_query($conn, "UPDATE peminjaman SET status='kembali', tanggal_kembali='$tgl_kembali' WHERE id_peminjaman='$id'");
    $update_stok = mysqli_query($conn, "UPDATE alat SET stok = stok + $qty WHERE id_alat='$id_alat'");
    
    if ($update_status && $update_stok) {
        header("location:pengembalian_petugas.php?pesan=berhasil");
    } else {
        header("location:pengembalian_petugas.php?pesan=gagal");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Kembali | Petugas E-BORROW</title>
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
            --blue: #3b82f6;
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
        .alert-success { background: var(--emerald-light); color: var(--emerald-primary); border: 1px solid #d1fae5; }

        /* TABLE */
        .content-box { background: var(--white); padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; border-bottom: 2px solid var(--light-bg); }
        td { padding: 15px; font-size: 14px; border-bottom: 1px solid var(--light-bg); vertical-align: middle; }
        
        .user-name { font-weight: 700; color: var(--text-main); }
        .tool-info { color: var(--blue); font-weight: 600; }

        .badge-pinjam { 
            background: #eff6ff; color: var(--blue); 
            padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; 
        }

        /* BUTTON */
        .btn-kembali { 
            background: var(--emerald-primary); color: white; 
            padding: 10px 18px; border-radius: 8px; text-decoration: none; 
            font-size: 13px; font-weight: 700; display: inline-block; transition: 0.2s;
        }
        .btn-kembali:hover { background: var(--emerald-dark); transform: translateY(-2px); }

        .logout-btn { color: #f87171 !important; margin-top: 50px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>E-BORROW</h2>
        <a href="dashboard_petugas.php">Panel Utama</a>
        <a href="persetujuan_petugas.php">Persetujuan Pinjam</a>
        <a href="pengembalian_petugas.php" class="active">Konfirmasi Kembali</a>
        <a href="alat_data_petugas.php">Cek Stok Alat</a>
        <a href="laporan.php">Laporan Kerja</a>
        <a href="logout.php" class="logout-btn">Keluar</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Konfirmasi Pengembalian</h1>
            <p style="color: var(--text-muted);">Daftar siswa yang sedang membawa alat. Klik konfirmasi jika barang sudah dikembalikan.</p>
        </div>

        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil'): ?>
            <div class="alert alert-success">Barang telah diterima! Stok alat otomatis bertambah kembali.</div>
        <?php endif; ?>

        <div class="content-box">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat & Merk</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th width="200">Tindakan Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Hanya menampilkan yang statusnya 'pinjam'
                    $sql = "SELECT p.*, u.nama_lengkap, a.nama_alat, a.merk 
                            FROM peminjaman p 
                            JOIN users u ON p.id_user = u.id_user 
                            JOIN alat a ON p.id_alat = a.id_alat 
                            WHERE p.status = 'pinjam'
                            ORDER BY p.tanggal_pinjam ASC";
                    $query = mysqli_query($conn, $sql);
                    
                    if(mysqli_num_rows($query) == 0) {
                        echo "<tr><td colspan='5' align='center' style='padding:50px; color:#9ca3af;'>Semua barang sudah aman di gudang.</td></tr>";
                    }

                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td class="user-name"><?= $row['nama_lengkap']; ?></td>
                        <td>
                            <span class="tool-info"><?= $row['nama_alat']; ?></span><br>
                            <small style="color: var(--text-muted);"><?= $row['merk']; ?> (<?= $row['jumlah_pinjam']; ?> Unit)</small>
                        </td>
                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?></td>
                        <td><span class="badge-pinjam">SEDANG DIPINJAM</span></td>
                        <td>
                            <a href="pengembalian_petugas.php?aksi=proses_kembali&id=<?= $row['id_peminjaman']; ?>" 
                               class="btn-kembali" 
                               onclick="return confirm('Apakah Anda sudah mengecek kondisi barang dan menerimanya?')">Terima Barang</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>