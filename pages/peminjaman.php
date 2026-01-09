<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ruangan = $_POST['ruangan'];
    $tanggal_peminjaman = $_POST['tanggal_peminjaman'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $keperluan = $_POST['keperluan'];
    
    // Inisialisasi variabel error
    $errors = [];
    
    // Validasi jam
    if ($jam_mulai >= $jam_selesai) {
        $errors[] = "Jam selesai harus setelah jam mulai!";
    }
    
    // Validasi tanggal
    $today = date('Y-m-d');
    if ($tanggal_peminjaman < $today) {
        $errors[] = "Tanggal peminjaman tidak boleh di masa lalu!";
    }
    
    // Validasi file upload
    $surat_peminjaman = null;
    if (isset($_FILES['surat_peminjaman']) && $_FILES['surat_peminjaman']['error'] == 0) {
        $file = $_FILES['surat_peminjaman'];
        
        // Validasi file type
        $file_type = $file['type'];
        if ($file_type != 'application/pdf') {
            $errors[] = "Hanya file PDF yang diperbolehkan!";
        } else {
            // Validasi file size (max 2MB)
            $file_size = $file['size'] / 1024 / 1024; // MB
            if ($file_size > 2) {
                $errors[] = "Ukuran file maksimal 2MB!";
            } else {
                // Pastikan folder uploads ada
                $target_dir = "uploads/";
                
                // Buat folder jika belum ada
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0755, true);
                }
                
                // Cek apakah folder bisa ditulisi
                if (!is_writable($target_dir)) {
                    $errors[] = "Folder uploads tidak bisa ditulisi!";
                } else {
                    $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', basename($file["name"]));
                    $target_file = $target_dir . $file_name;
                    
                    // Coba upload file
                    if (move_uploaded_file($file["tmp_name"], $target_file)) {
                        $surat_peminjaman = $file_name;
                    } else {
                        $errors[] = "Gagal mengupload file! Error: " . $file["error"];
                    }
                }
            }
        }
    } else {
        $errors[] = "Surat peminjaman wajib diupload! Error code: " . $_FILES['surat_peminjaman']['error'];
    }
    
    // Jika tidak ada error, lanjutkan proses
    if (empty($errors)) {
        // Cek ketersediaan ruangan
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count 
            FROM peminjaman 
            WHERE ruangan = ? 
            AND tanggal_peminjaman = ? 
            AND status IN ('proses', 'disetujui')
            AND (
                (jam_mulai <= ? AND jam_selesai > ?) OR
                (jam_mulai < ? AND jam_selesai >= ?) OR
                (jam_mulai >= ? AND jam_selesai <= ?)
            )
        ");
        $stmt->execute([
            $ruangan, $tanggal_peminjaman, 
            $jam_mulai, $jam_mulai, 
            $jam_selesai, $jam_selesai,
            $jam_mulai, $jam_selesai
        ]);
        $result = $stmt->fetch();
        
        if ($result['count'] > 0) {
            $errors[] = "Ruangan sudah dipinjam pada jam tersebut!";
        } else {
            // Simpan ke database
            $stmt = $pdo->prepare("
                INSERT INTO peminjaman 
                (user_id, ruangan, tanggal_peminjaman, jam_mulai, jam_selesai, keperluan, surat_peminjaman) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            try {
                if ($stmt->execute([$user_id, $ruangan, $tanggal_peminjaman, $jam_mulai, $jam_selesai, $keperluan, $surat_peminjaman])) {
                    $success = "Peminjaman berhasil diajukan! Status: Proses. Tunggu konfirmasi admin.";
                } else {
                    $errors[] = "Gagal menyimpan ke database!";
                }
            } catch (PDOException $e) {
                $errors[] = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="card">
    <h2>Ajukan Peminjaman Ruangan</h2>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
            <br>
            <a href="?page=riwayat" class="btn btn-sm btn-primary mt-2">Lihat Riwayat</a>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="ruangan">Ruangan</label>
            <select id="ruangan" name="ruangan" required>
                <option value="">Pilih Ruangan</option>
                <option value="H 7 Auditorium">H 7 Auditorium</option>
                <option value="H 1 Gallery">H 1 Gallery</option>
                <option value="H 1 Meeting Room">H 1 Meeting Room</option>
                
            </select>
        </div>
        
        <div class="form-group">
            <label for="tanggal_peminjaman">Tanggal Peminjaman</label>
            <input type="date" id="tanggal_peminjaman" name="tanggal_peminjaman" 
                   min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="jam_mulai">Jam Mulai</label>
                <input type="time" id="jam_mulai" name="jam_mulai" required>
            </div>
            
            <div class="form-group">
                <label for="jam_selesai">Jam Selesai</label>
                <input type="time" id="jam_selesai" name="jam_selesai" required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="keperluan">Keperluan</label>
            <textarea id="keperluan" name="keperluan" rows="4" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="surat_peminjaman">Surat Peminjaman (PDF)</label>
            <input type="file" id="surat_peminjaman" name="surat_peminjaman" accept=".pdf" required>
            <small>File PDF maksimal 2MB. Folder uploads: <?php echo is_writable('uploads/') ? '✅ Bisa ditulisi' : '❌ Tidak bisa ditulisi'; ?></small>
        </div>
        
        <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
    </form>
</div>