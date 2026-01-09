<?php
require_once 'includes/functions.php';

// Hanya mahasiswa yang bisa akses dashboard ini
if (!isLoggedIn() || !isMahasiswa()) {
    redirect('index.php');
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Sistem Peminjaman Ruangan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Sistem Peminjaman Ruangan Kampus</h1>
            <p>Selamat datang, <?php echo $_SESSION['nama']; ?> (NIM: <?php echo $_SESSION['nim']; ?>) - <strong>Mahasiswa</strong></p>
        </header>
        
        <nav class="sidebar">
            <ul>
                <li><a href="dashboard.php">Beranda</a></li>
                <li><a href="?page=peminjaman">Ambil Peminjaman</a></li>
                <li><a href="?page=riwayat">Lihat Riwayat</a></li>
                <li><a href="?page=kalender">Lihat Kalender</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            
            switch ($page) {
                case 'peminjaman':
                    include 'pages/peminjaman.php';
                    break;
                case 'riwayat':
                    include 'pages/riwayat.php';
                    break;
                case 'kalender':
                    include 'pages/kalender.php';
                    break;
                default:
                    include 'pages/home.php';
                    break;
            }
            ?>
        </main>
    </div>
</body>
</html>