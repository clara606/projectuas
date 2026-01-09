<?php
require_once 'includes/functions.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = $_POST['nim'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE nim = ?");
    $stmt->execute([$nim]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nim'] = $user['nim'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];  // 'mahasiswa' atau 'admin'
        
        if ($user['role'] == 'admin') {
            redirect('admin/index.php');
        } else {
            redirect('dashboard.php');
        }
    } else {
        $error = "NIM atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Peminjaman Ruangan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <h1>Login Sistem Peminjaman Ruangan</h1>
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <p class="register-link">Mahasiswa baru? <a href="register.php">Daftar di sini</a></p>
            </form>
        </div>
    </div>
</body>
</html>