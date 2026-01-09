<?php
session_start();
require_once('config/database.php');

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';  // Update di sini
}

function isMahasiswa() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'mahasiswa';  // Tambah fungsi baru
}

function redirect($page) {
    header("Location: $page");
    exit();
}

// Daftar ruangan yang tersedia
function getAvailableRooms() {
    return ['H.1 Auditorium', 'H.1 Gallery', 'H.1 Meeting Room'];
}

function getRoomDisplayName($room) {
    $names = [
        'auditorium' => 'Auditorium',
        'galeri' => 'Galeri'
    ];
    return $names[$room] ?? ucfirst($room);
}

function getPeminjamanByUser($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.nama 
        FROM peminjaman p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.user_id = ? 
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getJadwalPeminjaman($tanggal) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, u.nama 
        FROM peminjaman p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.tanggal_peminjaman = ? AND p.status = 'disetujui'
        ORDER BY p.jam_mulai
    ");
    $stmt->execute([$tanggal]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>