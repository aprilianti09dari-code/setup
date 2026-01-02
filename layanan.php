<?php 
include 'config/koneksi.php';
$page_title = 'Layanan - April Setup';
include 'includes/header.php';

// Get layanan dari database
$result = mysqli_query($conn, "SELECT * FROM ulan_layanan ORDER BY id ASC");
?>

<!-- PAKET HARGA -->
<section class="paket-section">
    <div class="paket-header">
        <h2>Paket Layanan Kami</h2>
        <p>Pilih paket yang sesuai dengan kebutuhan dan budget Anda</p>
    </div>

    <div class="paket-container">
        <?php while ($layanan = mysqli_fetch_assoc($result)):
            $fitur = json_decode($layanan['fitur'], true);
            $is_popular = $layanan['is_popular'] ? true : false;
        ?>
        <div class="paket-card <?php echo $is_popular ? 'featured' : ''; ?>">
            <div class="paket-badge <?php echo $is_popular ? 'popular' : ''; ?>">
                <?php echo $is_popular ? 'TERPOPULER' : strtoupper($layanan['nama']); ?>
            </div>
            <h3><?php echo htmlspecialchars($layanan['nama']); ?></h3>
            <div class="paket-price">
                <span class="price">Rp <?php echo number_format($layanan['harga']/1000, 0, ',', '.'); ?>K</span>
                <span class="period">/project</span>
            </div>
            <ul class="paket-features">
                <?php if (is_array($fitur)):
                    foreach ($fitur as $f):
                ?>
                <li>✓ <?php echo htmlspecialchars($f); ?></li>
                <?php
                    endforeach;
                endif;
                ?>
            </ul>
            <a href="reservasi.php" class="paket-btn">Pilih Paket</a>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
