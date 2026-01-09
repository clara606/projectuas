<?php
$current_month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$month_name = date('F Y', strtotime($current_month));
$prev_month = date('Y-m', strtotime('-1 month', strtotime($current_month . '-01')));
$next_month = date('Y-m', strtotime('+1 month', strtotime($current_month . '-01')));
?>

<div class="card">
    <h2>Kalender Peminjaman</h2>
    
    <!-- Navigasi Bulan -->
    <div style="text-align: center; margin: 20px 0;">
        <a href="?page=kalender&month=<?php echo $prev_month; ?>" class="btn btn-sm btn-secondary">
            &larr; Sebelumnya
        </a>
        
        <span style="display: inline-block; padding: 10px 20px; background: #3498db; color: white; border-radius: 5px; margin: 0 10px;">
            <?php echo $month_name; ?>
        </span>
        
        <a href="?page=kalender&month=<?php echo $next_month; ?>" class="btn btn-sm btn-secondary">
            Berikutnya &rarr;
        </a>
    </div>
    
    <!-- Tabel Kalender -->
    <?php
    // Buat kalender
    $first_day = date('N', strtotime($current_month . '-01'));
    $days_in_month = date('t', strtotime($current_month . '-01'));
    ?>
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <thead>
                <tr style="background: #3498db; color: white;">
                    <th style="padding: 10px; text-align: center; border: 1px solid #2980b9;">Sen</th>
                    <th style="padding: 10px; text-align: center; border: 1px solid #2980b9;">Sel</th>
                    <th style="padding: 10px; text-align: center; border: 1px solid #2980b9;">Rab</th>
                    <th style="padding: 10px; text-align: center; border: 1px solid #2980b9;">Kam</th>
                    <th style="padding: 10px; text-align: center; border: 1px solid #2980b9;">Jum</th>
                    <th style="padding: 10px; text-align: center; border: 1px solid #2980b9;">Sab</th>
                    <th style="padding: 10px; text-align: center; border: 1px solid #2980b9;">Min</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $day = 1;
                for ($week = 0; $week < 6; $week++):
                ?>
                    <tr>
                        <?php
                        for ($weekday = 1; $weekday <= 7; $weekday++):
                            $current_date = $current_month . '-' . sprintf('%02d', $day);
                            $is_today = $current_date == date('Y-m-d');
                            
                            if (($week == 0 && $weekday < $first_day) || $day > $days_in_month):
                        ?>
                                <td style="padding: 10px; border: 1px solid #ddd; text-align: center; background: #f8f9fa; min-height: 80px;">
                                    &nbsp;
                                </td>
                            <?php else: ?>
                                <td style="padding: 10px; border: 1px solid #ddd; text-align: center; <?php echo $is_today ? 'background: #e3f2fd;' : ''; ?>">
                                    <div style="font-weight: bold; margin-bottom: 5px;">
                                        <?php echo $day; ?>
                                    </div>
                                    
                                    <?php
                                    // Cek jadwal untuk tanggal ini
                                    $stmt = $pdo->prepare("
                                        SELECT COUNT(*) as count 
                                        FROM peminjaman 
                                        WHERE tanggal_peminjaman = ? 
                                        AND status = 'disetujui'
                                    ");
                                    $stmt->execute([$current_date]);
                                    $count = $stmt->fetchColumn();
                                    
                                    if ($count > 0):
                                    ?>
                                        <div style="font-size: 11px; color: #27ae60; cursor: pointer;" 
                                             onclick="showJadwal('<?php echo $current_date; ?>')">
                                            <?php echo $count; ?> peminjaman
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <?php $day++; ?>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </tr>
                    <?php if ($day > $days_in_month) break; ?>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Legenda -->
    <div style="margin-top: 20px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
        <p style="margin: 0; font-size: 14px; color: #666;">
            <span style="display: inline-block; width: 15px; height: 15px; background: #e3f2fd; border: 1px solid #3498db; margin-right: 5px;"></span>
            Hari ini
            <span style="margin-left: 20px; display: inline-block; width: 15px; height: 15px; background: #d4edda; border: 1px solid #28a745; margin-right: 5px;"></span>
            Ada peminjaman (klik untuk detail)
        </p>
    </div>
    
    <!-- Daftar Peminjaman Bulan Ini -->
    <div style="margin-top: 30px;">
        <h3>Daftar Peminjaman Bulan <?php echo $month_name; ?></h3>
        
        <?php
        $stmt = $pdo->prepare("
            SELECT p.*, u.nama 
            FROM peminjaman p 
            JOIN users u ON p.user_id = u.id 
            WHERE MONTH(p.tanggal_peminjaman) = MONTH(?) 
            AND YEAR(p.tanggal_peminjaman) = YEAR(?)
            AND p.status = 'disetujui'
            ORDER BY p.tanggal_peminjaman, p.jam_mulai
        ");
        $stmt->execute([$current_month . '-01', $current_month . '-01']);
        $peminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <?php if (empty($peminjaman)): ?>
            <p style="text-align: center; color: #666; padding: 20px; background: #f8f9fa; border-radius: 5px;">
                Tidak ada peminjaman yang disetujui bulan ini.
            </p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <thead>
                        <tr style="background: #3498db; color: white;">
                            <th style="padding: 12px; text-align: left;">No</th>
                            <th style="padding: 12px; text-align: left;">Tanggal</th>
                            <th style="padding: 12px; text-align: left;">Ruangan</th>
                            <th style="padding: 12px; text-align: left;">Jam</th>
                            <th style="padding: 12px; text-align: left;">Kegiatan</th>
                            <th style="padding: 12px; text-align: left;">Peminjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($peminjaman as $p): ?>
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?php echo $no++; ?></td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <?php echo date('d-m-Y', strtotime($p['tanggal_peminjaman'])); ?>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <span style="background: #e3f2fd; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                    <?php echo getRoomDisplayName($p['ruangan']); ?>
                                </span>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <span style="background: #d4edda; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                    <?php echo substr($p['jam_mulai'], 0, 5); ?>-<?php echo substr($p['jam_selesai'], 0, 5); ?>
                                </span>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <div style="max-width: 250px;">
                                    <strong><?php echo $p['keperluan']; ?></strong>
                                </div>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <?php echo $p['nama']; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal untuk menampilkan detail jadwal -->
<div id="jadwalModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="background: white; width: 90%; max-width: 800px; max-height: 80vh; margin: 10% auto; padding: 20px; border-radius: 5px; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 id="modalTitle" style="margin: 0;">Detail Jadwal</h3>
            <button onclick="closeModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">
                &times;
            </button>
        </div>
        
        <div id="jadwalDetail">
            <!-- Konten jadwal akan dimuat di sini -->
        </div>
        
        <div style="text-align: right; margin-top: 20px;">
            <button onclick="closeModal()" style="padding: 8px 20px; background: #95a5a6; color: white; border: none; border-radius: 3px; cursor: pointer;">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
// Fungsi untuk menampilkan detail jadwal
function showJadwal(tanggal) {
    // Format tanggal untuk judul
    const date = new Date(tanggal);
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const formattedDate = date.toLocaleDateString('id-ID', options);
    
    // Set judul modal
    document.getElementById('modalTitle').textContent = 'Jadwal ' + formattedDate;
    
    // Fetch data dari server
    fetch(`ajax/get_jadwal.php?tanggal=${tanggal}`)
        .then(response => response.json())
        .then(data => {
            const jadwalDetail = document.getElementById('jadwalDetail');
            
            if (data.length === 0) {
                jadwalDetail.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">Tidak ada jadwal peminjaman untuk tanggal ini.</p>';
            } else {
                let html = '<div style="display: flex; flex-direction: column; gap: 15px;">';
                
                data.forEach((jadwal, index) => {
                    html += `
                        <div style="padding: 15px; border: 1px solid #ddd; border-radius: 5px; background: #f8f9fa;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <div>
                                    <strong style="color: #2c3e50; font-size: 16px;">${getRoomDisplayName(jadwal.ruangan)}</strong>
                                    <span style="margin-left: 10px; font-size: 14px; color: #666;">
                                        ${jadwal.jam_mulai.substring(0, 5)} - ${jadwal.jam_selesai.substring(0, 5)}
                                    </span>
                                </div>
                                <span style="background: #27ae60; color: white; padding: 4px 10px; border-radius: 3px; font-size: 12px;">
                                    Disetujui
                                </span>
                            </div>
                            
                            <div style="margin-bottom: 10px;">
                                <strong>Peminjam:</strong> ${jadwal.nama}
                            </div>
                            
                            <div>
                                <strong>Kegiatan:</strong> 
                                <p style="margin: 5px 0 0 0; color: #555;">${jadwal.keperluan}</p>
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                jadwalDetail.innerHTML = html;
            }
            
            // Tampilkan modal
            document.getElementById('jadwalModal').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('jadwalDetail').innerHTML = '<p style="color: #e74c3c; text-align: center;">Gagal memuat data jadwal.</p>';
            document.getElementById('jadwalModal').style.display = 'block';
        });
}

// Fungsi untuk mendapatkan nama ruangan
function getRoomDisplayName(room) {
    const roomNames = {
        'auditorium': 'Auditorium',
        'galeri': 'Galeri',
        'lab_komputer': 'Lab Komputer',
        'ruang_rapat': 'Ruang Rapat'
    };
    return roomNames[room] || room;
}

// Fungsi untuk menutup modal
function closeModal() {
    document.getElementById('jadwalModal').style.display = 'none';
}

// Tutup modal saat klik di luar
window.addEventListener('click', function(event) {
    const modal = document.getElementById('jadwalModal');
    if (event.target === modal) {
        closeModal();
    }
});
</script><?php