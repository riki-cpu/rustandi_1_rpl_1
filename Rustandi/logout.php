<?php
session_start(); // Memulai session agar bisa dihapus

// Menghapus semua variabel session
$_SESSION = array();

// Jika ingin menghapus session secara total dari server
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Menghancurkan session
session_destroy();

// Mengarahkan kembali ke halaman login dengan pesan sukses
echo "<script>
    alert('Anda telah berhasil keluar.');
    window.location.href = 'login.php';
</script>";
exit;
?>