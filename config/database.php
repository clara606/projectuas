<?php
// Database configuration
$host = 'localhost';           // Host database (biasanya localhost)
$dbname = 'peminjaman_ruangan'; // Nama database
$username = 'root';            // Username database (default XAMPP/WAMP: root)
$password = '';                // Password database (default XAMPP/WAMP: kosong)

// Untuk MAMP di Mac, mungkin password 'root'
// $password = 'root';

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Set timezone to Indonesia
    $pdo->exec("SET time_zone = '+07:00'");
    
    // echo "Database connected successfully!";
    
} catch(PDOException $e) {
    // Jika database belum ada, buat otomatis (untuk development)
    if ($e->getCode() == 1049) { // Error: database doesn't exist
        try {
            // Koneksi tanpa database dulu
            $pdo_temp = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
            $pdo_temp->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Buat database
            $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo_temp->exec("USE $dbname");
            
            // Sekarang koneksi ke database yang baru dibuat
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Buat tabel-tabel
            createTables($pdo);
            
            // Insert admin pertama
            createAdminUser($pdo);
            
            // echo "Database created and connected successfully!";
            
        } catch(PDOException $e2) {
            die("Failed to create database: " . $e2->getMessage());
        }
    } else {
        // Tampilkan error lainnya
        die("Database connection failed: " . $e->getMessage());
    }
}

/**
 * Fungsi untuk membuat tabel-tabel database
 */
function createTables($pdo) {
    // SQL untuk membuat tabel users
    $sql_users = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nim VARCHAR(20) UNIQUE NOT NULL,
        nama VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('mahasiswa', 'admin') DEFAULT 'mahasiswa',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_nim (nim),
        INDEX idx_role (role)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // SQL untuk membuat tabel peminjaman
    $sql_peminjaman = "CREATE TABLE IF NOT EXISTS peminjaman (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        ruangan ENUM('H.1 Auditorium', 'galeri') NOT NULL,
        tanggal_peminjaman DATE NOT NULL,
        jam_mulai TIME NOT NULL,
        jam_selesai TIME NOT NULL,
        keperluan TEXT NOT NULL,
        surat_peminjaman VARCHAR(255),
        status ENUM('proses', 'disetujui', 'ditolak') DEFAULT 'proses',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_tanggal (tanggal_peminjaman),
        INDEX idx_status (status),
        INDEX idx_ruangan (ruangan),
        INDEX idx_user (user_id),
        CONSTRAINT chk_jam CHECK (jam_selesai > jam_mulai)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    try {
        // Eksekusi pembuatan tabel
        $pdo->exec($sql_users);
        $pdo->exec($sql_peminjaman);
        
        // echo "Tables created successfully!";
        
    } catch(PDOException $e) {
        die("Failed to create tables: " . $e->getMessage());
    }
}

/**
 * Fungsi untuk membuat user admin pertama
 */
function createAdminUser($pdo) {
    // Cek apakah admin sudah ada
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE nim = 'admin001'");
    $stmt->execute();
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        // Password: admin123 (sudah di-hash)
        $hashed_password = '$2y$10$N9qo8uLOickgx2ZMRZoMy.MrqK0QpY6lO7xKR4Q6JZJgX8jQ8cB/W';
        
        $stmt = $pdo->prepare("INSERT INTO users (nim, nama, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin001', 'Administrator Sistem', $hashed_password, 'admin']);
        
        // Insert contoh mahasiswa untuk testing
        $mahasiswa_password = password_hash('mahasiswa123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (nim, nama, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['20210001', 'Budi Santoso', $mahasiswa_password, 'mahasiswa']);
        $stmt->execute(['20210002', 'Siti Rahayu', $mahasiswa_password, 'mahasiswa']);
        
        // Insert contoh peminjaman untuk testing
        $stmt = $pdo->prepare("
            INSERT INTO peminjaman (user_id, ruangan, tanggal_peminjaman, jam_mulai, jam_selesai, keperluan, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([2, 'auditorium', date('Y-m-d', strtotime('+1 day')), '08:00', '10:00', 'Seminar Kampus', 'disetujui']);
        $stmt->execute([3, 'galeri', date('Y-m-d', strtotime('+2 days')), '13:00', '15:00', 'Pameran Seni', 'proses']);
        
        // echo "Admin user created successfully!";
    }
}



?>