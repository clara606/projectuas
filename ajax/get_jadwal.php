<?php
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    die(json_encode(['error' => 'Not authenticated']));
}

if (isset($_GET['tanggal'])) {
    $tanggal = $_GET['tanggal'];
    
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.nama 
            FROM peminjaman p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.tanggal_peminjaman = ? 
            AND p.status = 'disetujui'
            ORDER BY p.jam_mulai
        ");
        $stmt->execute([$tanggal]);
        $jadwal = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($jadwal);
        
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'No date specified']);
}
?>  