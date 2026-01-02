<?php 
$page_title = 'Preview - April Setup | Jasa Pembuatan Server Discord'; 
include 'includes/header.php';
include 'config/koneksi.php';

// Get all preview from database
$preview_query = mysqli_query($conn, "SELECT * FROM ulan_preview ORDER BY paket, urutan");
$packages = ['Basic' => [], 'Standar' => [], 'Elite' => [], 'Pro' => []];

while ($row = mysqli_fetch_assoc($preview_query)) {
    if (isset($packages[$row['paket']])) {
        $packages[$row['paket']][] = $row;
    }
}
?>

<!-- PREVIEW HERO -->
<section class="preview-hero">
    <div class="preview-hero-content">
        <h1>Galeri Preview Server Kami</h1>
        <p>Lihat inspirasi desain server Discord profesional dari project-project kami</p>
    </div>
</section>

<!-- PREVIEW SECTION -->
<section class="preview-section">
    <?php 
    $package_info = [
        'Basic' => '📦 Paket Basic|Desain dasar dengan struktur channel terorganisir',
        'Standar' => '⭐ Paket Standar|Desain menarik dengan bot integration dan role hierarchy',
        'Elite' => '🎨 Paket Elite|Full custom design sesuai kebutuhan unik komunitas Anda',
        'Pro' => '💎 Paket Pro|Desain custom eksklusif dengan advanced automation dan branding'
    ];

    foreach (['Basic', 'Standar', 'Elite', 'Pro'] as $pkg): 
        $info = explode('|', $package_info[$pkg]);
    ?>
    <div class="package-group">
        <h2 class="package-title"><?php echo $info[0]; ?></h2>
        <p class="package-desc"><?php echo $info[1]; ?></p>
        <div class="preview-grid">
            <?php 
            if (count($packages[$pkg]) > 0):
                foreach ($packages[$pkg] as $item):
            ?>
            <div class="preview-card">
                <div class="preview-image">
                    <img src="assets/<?php echo htmlspecialchars($item['gambar']); ?>" alt="<?php echo htmlspecialchars($item['judul']); ?>">
                </div>
                <div class="preview-overlay">
                    <p><?php echo htmlspecialchars($item['judul']); ?></p>
                </div>
            </div>
            <?php 
                endforeach;
            else:
            ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #999;">
                <p>Preview akan segera ditampilkan</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</section>

<!-- CTA SECTION -->
<section class="preview-cta">
    <div class="cta-content">
        <h2>Tertarik dengan Salah Satu Design?</h2>
        <p>Hubungi kami sekarang untuk konsultasi dan customization sesuai kebutuhan Anda</p>
        <div class="cta-buttons">
            <a href="reservasi.php" class="btn-primary">📝 Mulai Reservasi</a>
            <a href="layanan.php" class="btn-secondary">📋 Lihat Paket & Harga</a>
        </div>
    </div>
</section>

<!-- CSS STYLING -->
<style>
    /* PREVIEW HERO */
    .preview-hero {
        background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%);
        color: white;
        padding: 100px 20px;
        text-align: center;
        margin-top: 60px;
        position: relative;
    }

    .preview-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.2);
        pointer-events: none;
    }

    .preview-hero-content {
        position: relative;
        z-index: 2;
    }

    .preview-hero-content h1 {
        font-size: 48px;
        font-weight: 900;
        margin-bottom: 15px;
        color: #ffffff;
        text-shadow: 0 6px 20px rgba(0, 0, 0, 0.4), 0 3px 8px rgba(0, 0, 0, 0.3);
        letter-spacing: -0.5px;
    }

    .preview-hero-content p {
        font-size: 20px;
        color: #ffffff;
        text-shadow: 0 5px 15px rgba(0, 0, 0, 0.35);
        font-weight: 500;
    }

    /* PREVIEW SECTION */
    .preview-section {
        padding: 100px 20px;
        background: #ffffff;
    }

    .package-group {
        max-width: 1400px;
        margin: 0 auto 80px auto;
    }

    .package-title {
        font-size: 32px;
        color: #5549d9;
        margin-bottom: 10px;
        font-weight: 800;
        text-align: center;
        letter-spacing: -0.3px;
    }

    .package-desc {
        font-size: 16px;
        color: #444;
        text-align: center;
        margin-bottom: 40px;
        font-weight: 500;
    }

    /* PREVIEW GRID */
    .preview-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .preview-card {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
        transition: all 0.3s ease;
        cursor: pointer;
        aspect-ratio: 3/2;
    }

    .preview-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(99, 102, 241, 0.25);
    }

    .preview-image {
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .preview-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .preview-card:hover .preview-image img {
        transform: scale(1.08);
    }

    .preview-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(99, 102, 241, 0.95), transparent);
        padding: 30px 20px 20px 20px;
        transform: translateY(100%);
        transition: all 0.3s ease;
        display: flex;
        align-items: flex-end;
        justify-content: center;
    }

    .preview-card:hover .preview-overlay {
        transform: translateY(0);
    }

    .preview-overlay p {
        color: white;
        font-size: 16px;
        font-weight: 700;
    }

    /* CTA SECTION */
    .preview-cta {
        background: linear-gradient(135deg, #5549d9 0%, #6b22d9 100%);
        color: white;
        padding: 80px 20px;
        text-align: center;
        position: relative;
    }

    .preview-cta::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.18);
        pointer-events: none;
    }

    .cta-content {
        position: relative;
        z-index: 2;
    }

    .preview-cta h2 {
        font-size: 36px;
        margin-bottom: 15px;
        font-weight: 900;
        color: #ffffff;
        text-shadow: 0 6px 20px rgba(0, 0, 0, 0.4), 0 3px 8px rgba(0, 0, 0, 0.3);
        letter-spacing: -0.5px;
    }

    .preview-cta p {
        font-size: 18px;
        margin-bottom: 30px;
        color: #ffffff;
        text-shadow: 0 5px 15px rgba(0, 0, 0, 0.35);
        font-weight: 500;
    }

    .cta-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .preview-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .preview-card {
            aspect-ratio: 3/2;
        }
    }

    @media (max-width: 992px) {
        .preview-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .package-title {
            font-size: 28px;
        }
    }

    @media (max-width: 768px) {
        .preview-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .preview-hero-content h1 {
            font-size: 32px;
        }

        .preview-hero-content p {
            font-size: 16px;
        }

        .package-title {
            font-size: 24px;
        }

        .package-desc {
            font-size: 14px;
        }

        .preview-cta h2 {
            font-size: 28px;
        }

        .preview-section {
            padding: 60px 20px;
        }
    }

    @media (max-width: 480px) {
        .preview-grid {
            grid-template-columns: 1fr;
        }

        .package-title {
            font-size: 20px;
        }

        .preview-cta h2 {
            font-size: 24px;
        }

        .preview-cta p {
            font-size: 16px;
        }
    }
</style>

<?php include 'includes/footer.php'; ?>
</body>
</html>
