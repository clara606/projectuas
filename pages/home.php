<div class="card">
    <h2>Selamat Datang</h2>
    
    <p>Halo, <strong><?php echo $_SESSION['nama']; ?></strong> (NIM: <?php echo $_SESSION['nim']; ?>)</p>
    
    <?php
    // Hitung statistik peminjaman
    $stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM peminjaman WHERE user_id = ? GROUP BY status");
    $stmt->execute([$user_id]);
    $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $status_counts = ['proses' => 0, 'disetujui' => 0, 'ditolak' => 0];
    foreach ($stats as $stat) {
        $status_counts[$stat['status']] = $stat['count'];
    }
    ?>
    
    <div class="stats">
        <h3>Statistik Peminjaman</h3>
        <div class="stats-grid">
            <div class="stat-box proses">
                <div class="stat-label">Menunggu</div>
                <div class="stat-number"><?php echo $status_counts['proses']; ?></div>
            </div>
            
            <div class="stat-box approved">
                <div class="stat-label">Disetujui</div>
                <div class="stat-number"><?php echo $status_counts['disetujui']; ?></div>
            </div>
            
            <div class="stat-box rejected">
                <div class="stat-label">Ditolak</div>
                <div class="stat-number"><?php echo $status_counts['ditolak']; ?></div>
            </div>
        </div>
    </div>
    
    <div class="recent-peminjaman">
        <h3>Peminjaman Terbaru</h3>
        
        <?php
        $stmt = $pdo->prepare("SELECT * FROM peminjaman WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
        $stmt->execute([$user_id]);
        $recent = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <?php if (empty($recent)): ?>
            <div class="no-data">
                <p>Belum ada peminjaman. <a href="?page=peminjaman">Ajukan peminjaman pertama</a></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $p): ?>
                        <tr>
                            <td><?php echo getRoomDisplayName($p['ruangan']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($p['tanggal_peminjaman'])); ?></td>
                            <td><?php echo substr($p['jam_mulai'], 0, 5); ?>-<?php echo substr($p['jam_selesai'], 0, 5); ?></td>
                            <td>
                                <?php if ($p['status'] == 'proses'): ?>
                                    <span class="badge badge-warning">Proses</span>
                                <?php elseif ($p['status'] == 'disetujui'): ?>
                                    <span class="badge badge-success">Disetujui</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div style="text-align: right; margin-top: 10px;">
                <a href="?page=riwayat" class="btn btn-sm btn-secondary">Lihat Semua</a>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="quick-actions">
        <h3>Menu Cepat</h3>
        <div class="action-buttons">
            <a href="?page=peminjaman" class="btn btn-primary">Ajukan Peminjaman</a>
            <a href="?page=riwayat" class="btn btn-secondary">Lihat Riwayat</a>
            <a href="?page=kalender" class="btn btn-secondary">Lihat Kalender</a>
        </div>
    </div>
    
    <div class="info-box">
        <h4>Informasi Penting</h4>
        <ul>
            <li>Isi form peminjaman dengan benar</li>
            <li>Upload surat PDF (maks. 2MB)</li>
            <li>Proses maksimal 2x24 jam</li>
            <li>Bisa batalkan jika status masih "Proses"</li>
            <li>Cek kalender untuk jadwal tersedia</li>
        </ul>
    </div>
</div>

<style>
/* Tambahan style untuk home.php */
.stats-grid {
    display: flex;
    gap: 15px;
    margin: 15px 0;
}

.stat-box {
    flex: 1;
    padding: 15px;
    border-radius: 5px;
    text-align: center;
}

.stat-box.proses {
    background: #fff3cd;
    border-left: 4px solid #f39c12;
}

.stat-box.approved {
    background: #d4edda;
    border-left: 4px solid #28a745;
}

.stat-box.rejected {
    background: #f8d7da;
    border-left: 4px solid #dc3545;
}

.stat-label {
    font-weight: bold;
    margin-bottom: 5px;
    font-size: 14px;
}

.stat-number {
    font-size: 24px;
    font-weight: bold;
}

.recent-peminjaman {
    margin: 20px 0;
}

.no-data {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    text-align: center;
    color: #6c757d;
}

.quick-actions {
    margin: 20px 0;
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

.info-box {
    background: #e8f4fd;
    padding: 15px;
    border-radius: 5px;
    border-left: 4px solid #3498db;
    margin-top: 20px;
}

.info-box h4 {
    margin-top: 0;
    color: #2c3e50;
}

.info-box ul {
    margin: 10px 0 0 0;
    padding-left: 20px;
}

.info-box li {
    margin-bottom: 5px;
    color: #34495e;
}

.badge {
    padding: 4px 8px;
    border-radius: 3px;
    font-size: 12px;
    font-weight: bold;
    color: white;
}

.badge-warning {
    background: #f39c12;
}

.badge-success {
    background: #27ae60;
}

.badge-danger {
    background: #e74c3c;
}

@media (max-width: 768px) {
    .stats-grid {
        flex-direction: column;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        width: 100%;
    }
}
</style>