<?php
session_start();
include 'db/koneksi.php';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['id_user']      = $data['id_user'];
        $_SESSION['username']     = $data['username'];
        $_SESSION['nama_lengkap']  = $data['nama_lengkap'];
        $_SESSION['role']          = $data['role'];

        if ($data['role'] == 'admin') { header("location:dashboard.php"); exit; } 
        else if ($data['role'] == 'petugas') { header("location:dashboard_petugas.php"); exit; } 
        else { header("location:dashboard_siswa.php"); exit; }
    } else {
        echo "<script>alert('Username atau Password Salah!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login E-BORROW</title>
    <style>
        :root {
            --purple: #6c5ce7;
            --blue: #0984e3;
            --dark: #1e272e;
        }
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: linear-gradient(135deg, var(--dark) 0%, #2f3640 100%); 
            display: flex; justify-content: center; align-items: center; 
            height: 100vh; margin: 0; 
        }
        .login-card { 
            background: white; padding: 40px; border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.5); width: 340px; 
            border-top: 6px solid var(--purple);
        }
        .login-card h2 { text-align: center; color: var(--dark); margin-bottom: 10px; font-weight: 800; }
        .login-card p { text-align: center; color: #7f8c8d; font-size: 14px; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; color: var(--dark); margin-bottom: 8px; font-weight: 600; }
        .form-group input { 
            width: 100%; padding: 12px; border: 2px solid #eee; 
            border-radius: 10px; box-sizing: border-box; transition: 0.3s;
        }
        .form-group input:focus { border-color: var(--blue); outline: none; }
        .btn-login { 
            width: 100%; padding: 12px; 
            background: linear-gradient(to right, var(--purple), var(--blue)); 
            border: none; color: white; border-radius: 10px; 
            cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s;
        }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(108, 92, 231, 0.4); }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>E-BORROW</h2>
        <p>Silahkan masuk ke akun anda</p>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn-login">MASUK SEKARANG</button>
        </form>
    </div>
</body>
</html>