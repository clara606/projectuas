<?php
// pages/riwayat.php

// Handle update status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $peminjaman_id = $_POST['peminjaman_id'];
    $new_status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE peminjaman SET status = ? WHERE id = ? AND user_id = ? AND status = 'proses'");
    if ($stmt->execute([$new_status, $peminjaman_id, $_SESSION['user_id']])) {
        $success = "Status berhasil diubah!";
        echo "<meta http-equiv='refresh' content='2'>";
    } else {
        $error = "Gagal mengubah status!";
    }
}

// Get user's bookings
$stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE user_id = ? ORDER BY tanggal_peminjaman DESC");
$stmt->execute([$_SESSION['user_id']]);
$peminjamans = $stmt->fetchAll();

// Stats
$total = count($peminjamans);
$stats = ['proses' => 0, 'disetujui' => 0, 'ditolak' => 0, 'dibatalkan' => 0];
foreach ($peminjamans as $p) {
    $stats[$p['status']]++;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .riwayat-container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h2 {
            color: #1a237e;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }
        
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        
        .main-table {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th {
            background-color: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-proses { background: #fff3cd; color: #856404; }
        .status-disetujui { background: #d4edda; color: #155724; }
        .status-ditolak { background: #f8d7da; color: #721c24; }
        .status-dibatalkan { background: #e2e3e5; color: #383d41; }
        
        .btn-ubah-status, .btn-view-details {
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }
        
        .btn-ubah-status {
            background-color: #007bff;
            color: white;
        }
        
        .btn-ubah-status:hover {
            background-color: #0056b3;
            transform: translateY(-1px);
        }
        
        .btn-view-details {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-view-details:hover {
            background-color: #545b62;
        }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 20px;
        }
        
        .modal-content {
            background: white;
            border-radius: 8px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            animation: modalAppear 0.3s ease;
        }
        
        @keyframes modalAppear {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            background: #007bff;
            color: white;
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            margin: 0;
            font-size: 18px;
        }
        
        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .modal-close:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        
        .form-select, .form-textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .form-textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .modal-footer {
            padding: 15px 20px;
            background: #f8f9fa;
            border-radius: 0 0 8px 8px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .btn-batal, .btn-submit {
            padding: 8px 16px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }
        
        .btn-batal {
            background: #6c757d;
            color: white;
        }
        
        .btn-batal:hover {
            background: #545b62;
        }
        
        .btn-submit {
            background: #28a745;
            color: white;
        }
        
        .btn-submit:hover {
            background: #218838;
        }
        
        .btn-submit:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="riwayat-container">
        <h2><i class="fas fa-history"></i> Riwayat Peminjaman</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total; ?></div>
                <div class="stat-label">Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['proses']; ?></div>
                <div class="stat-label">Proses</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['disetujui']; ?></div>
                <div class="stat-label">Disetujui</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['ditolak']; ?></div>
                <div class="stat-label">Ditolak</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['dibatalkan']; ?></div>
                <div class="stat-label">Dibatalkan</div>
            </div>
        </div>
        
        <div class="main-table">
            <h3>Data Peminjaman Anda</h3>
            <?php if (empty($peminjamans)): ?>
                <p style="text-align: center; padding: 20px; color: #666;">
                    <i class="fas fa-inbox"></i> Tidak ada riwayat peminjaman.
                </p>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Ruangan</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Keperluan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($peminjamans as $index => $p): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($p['ruangan'] ?: 'Belum dipilih'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($p['tanggal_peminjaman'])); ?></td>
                                <td><?php echo date('H:i', strtotime($p['jam_mulai'])) . ' - ' . date('H:i', strtotime($p['jam_selesai'])); ?></td>
                                <td><?php echo htmlspecialchars($p['keperluan']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $p['status']; ?>">
                                        <?php 
                                        $statusLabels = [
                                            'proses' => 'Proses',
                                            'disetujui' => 'Disetujui', 
                                            'ditolak' => 'Ditolak',
                                            'dibatalkan' => 'Dibatalkan'
                                        ];
                                        echo $statusLabels[$p['status']];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($p['status'] == 'proses'): ?>
                                        <button class="btn-ubah-status" 
                                                onclick="openModal(<?php echo $p['id']; ?>, '<?php echo htmlspecialchars($p['ruangan'] ?: 'Belum dipilih', ENT_QUOTES); ?>')">
                                            <i class="fas fa-edit"></i> Ubah Status
                                        </button>
                                    <?php else: ?>
                                        <button class="btn-view-details" 
                                                onclick="viewDetails(<?php echo $p['id']; ?>)">
                                            <i class="fas fa-eye"></i> Lihat
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Modal -->
    <div class="modal-overlay" id="modalKelola">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-cog"></i> Kelola Peminjaman</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" id="statusForm">
                <div class="modal-body">
                    <input type="hidden" name="update_status" value="1">
                    <input type="hidden" name="peminjaman_id" id="modalPeminjamanId">
                    
                    <div class="form-group">
                        <label>Peminjaman:</label>
                        <div style="background: #f8f9fa; padding: 10px; border-radius: 4px; border: 1px solid #ddd;">
                            <strong id="modalRuanganInfo">-</strong>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="modalStatus">Ubah Status ke:</label>
                        <select name="status" id="modalStatus" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="dibatalkan">Dibatalkan</option>
                            <option value="proses">Tetap Proses</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="modalKeterangan">Catatan (opsional):</label>
                        <textarea name="keterangan" id="modalKeterangan" class="form-textarea" 
                                  placeholder="Alasan perubahan status..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-batal" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-submit" id="submitBtn" disabled>Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    // Simple modal functions
    function openModal(id, ruangan) {
        console.log('Opening modal for ID:', id, 'Ruangan:', ruangan);
        
        document.getElementById('modalPeminjamanId').value = id;
        document.getElementById('modalRuanganInfo').textContent = ruangan;
        document.getElementById('modalStatus').value = '';
        document.getElementById('modalKelola').style.display = 'flex';
        document.getElementById('submitBtn').disabled = true;
    }
    
    function closeModal() {
        document.getElementById('modalKelola').style.display = 'none';
    }
    
    function viewDetails(id) {
        alert('Detail untuk peminjaman ID: ' + id + '\nFitur detail akan ditampilkan di sini.');
    }
    
    // Enable submit button when status is selected
    document.getElementById('modalStatus').addEventListener('change', function() {
        document.getElementById('submitBtn').disabled = !this.value;
    });
    
    // Close modal when clicking outside
    document.getElementById('modalKelola').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
    
    // Form submission
    document.getElementById('statusForm').addEventListener('submit', function(e) {
        if (!document.getElementById('modalStatus').value) {
            e.preventDefault();
            alert('Pilih status terlebih dahulu!');
            return;
        }
        
        // Show loading
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        btn.disabled = true;
    });
    
    // Debug
    console.log('Script loaded successfully');
    console.log('openModal function exists:', typeof openModal === 'function');
    
    // Add click event to all buttons
    document.addEventListener('DOMContentLoaded', function() {
        const buttons = document.querySelectorAll('.btn-ubah-status');
        console.log('Found', buttons.length, 'Ubah Status buttons');
        
        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                console.log('Button clicked!');
            });
        });
    });
    </script>
</body>
</html>