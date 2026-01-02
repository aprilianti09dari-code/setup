<?php 
include 'config/koneksi.php';
$page_title = 'Reservasi Jasa - April Setup';
include 'includes/header.php';

$success_message = '';
$error_message = '';

if (isset($_POST['nama'])) {
    // Validasi input
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $wa = mysqli_real_escape_string($conn, $_POST['wa']);
    $paket = mysqli_real_escape_string($conn, $_POST['paket']);
    $kebutuhan = mysqli_real_escape_string($conn, $_POST['kebutuhan']);
    $tanggal_mulai = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);
    $tanggal_selesai = mysqli_real_escape_string($conn, $_POST['tanggal_selesai']);
    $logo = '';
    
    // Handle file upload logo
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        // Buat folder uploads jika belum ada
        $upload_dir = 'assets/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $logo_name = basename($_FILES['logo']['name']);
        $logo_tmp = $_FILES['logo']['tmp_name'];
        $logo_path = $upload_dir . time() . '_' . $logo_name;
        
        if (move_uploaded_file($logo_tmp, $logo_path)) {
            $logo = $logo_path;
        }
    }
    
    // Cek input tidak kosong (logo boleh kosong)
    if (empty($nama) || empty($wa) || empty($paket) || empty($kebutuhan) || empty($tanggal_mulai) || empty($tanggal_selesai)) {
        $error_message = 'Semua field harus diisi! (kecuali logo)';
    } elseif (!preg_match('/^0[0-9]{9,12}$/', str_replace('-', '', $wa))) {
        $error_message = 'Nomor WhatsApp tidak valid! Gunakan format 08 (contoh: 081234567890)';
    } else {
        // Cek tanggal selesai minimal 2 hari setelah mulai
        $start = strtotime($tanggal_mulai);
        $end = strtotime($tanggal_selesai);
        $diff = ($end - $start) / (60 * 60 * 24);
        
        if ($diff < 2) {
            $error_message = 'Tanggal selesai harus minimal 2 hari setelah tanggal mulai!';
        } else {
            // Insert ke database
            $stmt = $conn->prepare("INSERT INTO ulan_reservasi (nama, wa, paket, kebutuhan, tanggal, tanggal_mulai, tanggal_selesai, logo, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu')");
            
            if (!$stmt) {
                $error_message = 'Database error: ' . $conn->error;
            } else {
                $today = date('Y-m-d');
                $stmt->bind_param("ssssssss", $nama, $wa, $paket, $kebutuhan, $today, $tanggal_mulai, $tanggal_selesai, $logo);
                
                if ($stmt->execute()) {
                    $success_message = '✅ Reservasi berhasil dikirim! Kami akan menghubungi Anda via WhatsApp. Cek status di tombol "📊 Cek Status" di navbar.';
                    $_POST = array();
                } else {
                    $error_message = 'Error: ' . $stmt->error;
                }
                $stmt->close();
            }
        }
    }
}

// Get paket from database
$paket_result = mysqli_query($conn, "SELECT * FROM ulan_layanan ORDER BY id ASC");
?>

<!-- HERO RESERVASI -->
<section class="reservasi-hero">
    <div class="reservasi-hero-content">
        <h1>📝 Reservasi Layanan Kami</h1>
        <p>Mulai transformasi server Discord Anda bersama tim profesional kami</p>
    </div>
</section>

<!-- FORM RESERVASI -->
<section class="reservasi-section">
    <div class="reservasi-container">
        <div class="reservasi-info">
            <h2>✨ Mengapa Memilih April Setup?</h2>
            <div class="info-list">
                <div class="info-item">
                    <div class="info-icon">⚡</div>
                    <div class="info-text">
                        <h4>Respons Cepat</h4>
                        <p>Kami merespons dalam 24 jam untuk setiap reservasi Anda</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">👥</div>
                    <div class="info-text">
                        <h4>Tim Profesional</h4>
                        <p>Bekerja dengan tim berpengalaman dengan track record terbaik</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">🎨</div>
                    <div class="info-text">
                        <h4>100% Custom</h4>
                        <p>Setiap detail disesuaikan sepenuhnya dengan kebutuhan Anda</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">💬</div>
                    <div class="info-text">
                        <h4>Support Penuh</h4>
                        <p>Dukungan teknis dan konsultasi tersedia sepanjang waktu</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="reservasi-form-box">
            <h2>Form Reservasi</h2>
            <p class="form-subtitle">Isi form untuk konsultasi gratis dan penawaran terbaik</p>

            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✓</span>
                    <div class="alert-content">
                        <h4>Berhasil!</h4>
                        <p><?php echo $success_message; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">✕</span>
                    <div class="alert-content">
                        <h4>Error!</h4>
                        <p><?php echo $error_message; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form method="post" class="form-reservasi" enctype="multipart/form-data" autocomplete="off">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="wa">Nomor WhatsApp</label>
                    <input type="text" id="wa" name="wa" placeholder="0812xxxx" required autocomplete="off">
                    <small style="color: #666; display: block; margin-top: 5px;">Format: 08 diikuti angka (contoh: 081234567890)</small>
                </div>

                <div class="form-group">
                    <label for="paket">Pilih Paket Layanan</label>
                    <select id="paket" name="paket" required>
                        <option value="">-- Pilih Paket --</option>
                        <?php while ($paket = mysqli_fetch_assoc($paket_result)): ?>
                            <option value="<?php echo htmlspecialchars($paket['nama']); ?>">
                                <?php echo htmlspecialchars($paket['nama']); ?> - Rp <?php echo number_format($paket['harga'], 0, ',', '.'); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="kebutuhan">Jelaskan Kebutuhan Server</label>
                    <textarea id="kebutuhan" name="kebutuhan" rows="8" required>Nama Server: 

Tujuan: (gaming/bisnis/komunitas) 

Warna: (warna atau hex) 

Notes: 
</textarea>
                </div>

                <div class="form-group">
                    <label for="logo">Logo Server <span style="color: #999;">(Opsional)</span></label>
                    <input type="file" id="logo" name="logo" accept="image/*" style="padding: 10px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                    <small style="color: #999;">Format: JPG, PNG, GIF (Max 5MB)</small>
                </div>

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai Pengerjaan</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" required onchange="updateMinDate()">
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Estimasi Tanggal Selesai <span style="color: #999;">(minimal 2 hari)</span></label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" required>
                </div>

                <button type="submit" class="btn-submit">
                    <span>🚀 Kirim Reservasi</span>
                    <span class="btn-icon">→</span>
                </button>

                <p class="form-note">💡 Kami akan menghubungi Anda dalam 24 jam via WhatsApp untuk konfirmasi dan diskusi detail paket</p>
            </form>

            <script>
                // Proteksi format textarea
                const kebutuhanTA = document.getElementById('kebutuhan');
                const formatLines = [
                    'Nama Server:',
                    'Tujuan: (gaming/bisnis/komunitas)',
                    'Warna: (warna atau hex)',
                    'Notes:'
                ];
                
                function restoreFormat() {
                    const value = kebutuhanTA.value;
                    let hasAllFormat = true;
                    
                    for (let line of formatLines) {
                        if (!value.includes(line)) {
                            hasAllFormat = false;
                            break;
                        }
                    }
                    
                    if (!hasAllFormat) {
                        kebutuhanTA.value = `Nama Server: 

Tujuan: (gaming/bisnis/komunitas) 

Warna: (warna atau hex) 

Notes: `;
                    }
                }
                
                kebutuhanTA.addEventListener('input', restoreFormat);
                kebutuhanTA.addEventListener('change', restoreFormat);
                kebutuhanTA.addEventListener('blur', restoreFormat);
                
                function updateMinDate() {
                    const tanggalMulai = document.getElementById('tanggal_mulai').value;
                    if (tanggalMulai) {
                        const mulai = new Date(tanggalMulai);
                        mulai.setDate(mulai.getDate() + 2);
                        
                        const year = mulai.getFullYear();
                        const month = String(mulai.getMonth() + 1).padStart(2, '0');
                        const day = String(mulai.getDate()).padStart(2, '0');
                        const minDate = `${year}-${month}-${day}`;
                        
                        document.getElementById('tanggal_selesai').min = minDate;
                        document.getElementById('tanggal_selesai').value = minDate;
                    }
                }
                
                // Set minimum date untuk tanggal mulai = hari ini
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('tanggal_mulai').min = today;
            </script>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
