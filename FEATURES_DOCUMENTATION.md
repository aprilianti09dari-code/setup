# 📚 April Setup - Complete Features Documentation

## Daftar Isi
1. [Homepage](#-homepage)
2. [Layanan/Packages](#-layananpackages)
3. [Profil (About Us)](#-profil-about-us)
4. [Preview Gallery](#-preview-gallery)
5. [Reservasi (Booking)](#-reservasi-booking)
6. [Admin Panel](#-admin-panel)
7. [Database & Backend](#-database--backend)

---

# 🏠 Homepage

## File: `index.php`

**Fungsi:** Halaman utama website yang menampilkan overview produk/layanan

### Fitur yang Ada:
- Hero banner dengan call-to-action
- Daftar paket layanan singkat
- Testimonial dari klien
- Contact/footer info
- Navigation bar

### Cara Memodifikasi:

#### 1. Ubah Hero Title & Description
```php
// Cari di index.php (biasanya di awal):
<h1>April Setup</h1>
<p>Jasa Pembuatan Server Discord Professional</p>

// Edit text-nya sesuai kebutuhan
<h1>Nama Baru Anda</h1>
<p>Deskripsi baru Anda</p>
```

#### 2. Ubah Logo/Branding
```php
// Di section header atau logo area:
<img src="assets/logo.png" alt="Logo">

// Ganti file gambar di folder assets/
// Upload file baru dengan nama sama: logo.png
```

#### 3. Tambah Bagian Baru
Struktur umum section di index.php:
```php
<!-- BAGIAN BARU -->
<section class="section-name" style="padding: 100px 20px;">
    <div class="container">
        <h2>Judul Section</h2>
        <p>Deskripsi</p>
    </div>
</section>

<style>
    .section-name {
        background: #f0f0f0; /* Ubah warna background */
    }
</style>
```

---

# 💼 Layanan/Packages

## File: `layanan.php`

**Fungsi:** Menampilkan semua paket layanan yang ditawarkan dengan detail harga dan fitur

### Struktur Data:
Data paket disimpan di database table `ulan_layanan`:
```sql
-- Fields:
- id (primary key)
- nama (nama paket)
- deskripsi (penjelasan singkat)
- harga (harga dalam Rp)
- fitur (daftar fitur dalam JSON atau text)
- is_popular (boolean, package populer atau tidak)
```

### Cara Kerja:
```php
// Di layanan.php, biasanya ada:
$layanan_query = mysqli_query($conn, "SELECT * FROM ulan_layanan ORDER BY harga");

// Looping untuk tampilkan setiap paket:
while ($layanan = mysqli_fetch_assoc($layanan_query)) {
    echo "
    <div class='card'>
        <h3>" . $layanan['nama'] . "</h3>
        <p>" . $layanan['deskripsi'] . "</p>
        <p class='price'>Rp " . number_format($layanan['harga']) . "</p>
    </div>";
}
```

### Cara Memodifikasi:

#### 1. Tambah Paket Baru (Via Admin)
- Login ke admin: `http://localhost/Wulandari/admin/`
- Klik menu "💼 Layanan"
- Klik tombol "Tambah Paket Baru"
- Isi form:
  - Nama Paket (contoh: "Paket Premium")
  - Deskripsi singkat
  - Harga
  - Daftar fitur (pisah dengan ; atau enter)
  - Centang "Popular" jika paket populer
- Klik "Simpan"

#### 2. Edit Paket Existing
- Di admin panel Layanan
- Klik tombol "Edit" di paket yang ingin diubah
- Ubah data sesuai kebutuhan
- Klik "Update"

#### 3. Hapus Paket
- Di admin panel Layanan
- Klik tombol "Hapus"
- Konfirmasi penghapusan

#### 4. Ubah Tampilan di Frontend (CSS)

File yang handle styling: `css/style.css`

```css
/* Cari section .paket-card atau .layanan-card */
.layanan-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.layanan-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

/* Ubah warna background, padding, shadow sesuai keinginan */
```

---

# ⭐ Profil (About Us)

## File: `profil.php`

**Fungsi:** Halaman tentang perusahaan, misi, visi, team, dan musik branding

### Fitur Utama:

#### 1. **Musik Branding Section**
- Layout: Side-by-side (musik player + foto)
- File musik: `/assets/lagu wulan.mp3`
- Foto: `/assets/st5.jpg`

Struktur HTML:
```php
<section class="profil-musik">
    <div class="musik-container">
        <div class="musik-content">
            <div class="musik-player">
                <h4>🎵 Running Up That Hill</h4>
                <audio controls>
                    <source src="assets/lagu wulan.mp3" type="audio/mpeg">
                </audio>
            </div>
            <div class="musik-image">
                <img src="assets/st5.jpg" alt="Stranger Things">
            </div>
        </div>
    </div>
</section>
```

**Cara Edit:**
```php
// 1. Ubah title musik
<h4>🎵 Nama Musik Baru</h4>

// 2. Ubah deskripsi
<p>Deskripsi baru tentang musik</p>

// 3. Ganti file musik
// Upload file baru ke /assets/ dengan format .mp3
// Ubah path di <source src="assets/nama-file-baru.mp3">

// 4. Ganti foto
// Upload foto baru ke /assets/
// Ubah <img src="assets/foto-baru.jpg">
```

#### 2. **Layanan Kami Section (Kiri)**
Menampilkan 7 layanan utama dalam bullet list.

```php
<ul class="service-list-vmn">
    <li>📋 Setup & Konfigurasi Server Discord Profesional</li>
    <li>🎨 Custom Design Channel, Role, dan Emoji</li>
    <!-- dst -->
</ul>
```

**Cara Edit Layanan:**
```php
// Ubah list items di section "LAYANAN KAMI"
// Ganti emoji atau text sesuai kebutuhan
<li>🆕 Layanan Baru Anda</li>
```

#### 3. **Visi Misi Nilai Section (Kanan)**
3 box berisi Misi, Visi, dan Nilai perusahaan.

```php
<div class="profil-item-vmn">
    <div class="profil-icon">🎯</div>
    <h4>Misi Kami</h4>
    <p>Text misi perusahaan...</p>
</div>
```

**Cara Edit:**
```php
// 1. Ubah icon (emoji)
<div class="profil-icon">🆕</div>

// 2. Ubah judul
<h4>Misi Baru</h4>

// 3. Ubah deskripsi
<p>Deskripsi misi baru yang lebih rinci...</p>
```

#### 4. **Team Section**
Menampilkan team members dengan avatar dan role.

```php
<div class="team-member">
    <div class="member-avatar">👨‍💻</div>
    <h4>Wulandari</h4>
    <p class="member-role">Lead Developer</p>
    <p class="member-bio">Deskripsi singkat...</p>
</div>
```

**Cara Tambah Member Baru:**
```php
// Copy-paste template di atas
// Ubah emoji avatar, nama, role, dan bio
// Tambahkan di bawah team member yang ada

<div class="team-member">
    <div class="member-avatar">👩‍🔧</div>
    <h4>Nama Baru</h4>
    <p class="member-role">Role Baru</p>
    <p class="member-bio">Bio singkat team member...</p>
</div>
```

#### 5. **Video Section**
Embedded YouTube videos menampilkan tutorial setup.

```php
<div class="video-card">
    <div class="video-container">
        <iframe width="100%" height="315" 
            src="https://www.youtube.com/embed/VIDEO_ID"
            frameborder="0" allowfullscreen></iframe>
    </div>
    <h4>Judul Video</h4>
    <p>Deskripsi video...</p>
</div>
```

**Cara Ganti Video:**
1. Buka YouTube, cari video yang ingin di-embed
2. Klik "Share" → "Embed"
3. Copy video ID dari embed code
4. Ganti `VIDEO_ID` di `src="https://www.youtube.com/embed/VIDEO_ID"`

Contoh:
```php
// Dari: https://www.youtube.com/watch?v=dQw4w9WgXcQ
// Video ID: dQw4w9WgXcQ

<iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ"></iframe>
```

#### 6. **Testimoni Section**
Ulasan dari klien dengan rating bintang.

```php
<div class="testimonial-card">
    <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
    <p class="testimonial-text">"Ulasan klien..."</p>
    <div class="testimonial-author">
        <p class="author-name">Nama Klien</p>
        <p class="author-role">Role/Posisi</p>
    </div>
</div>
```

**Cara Tambah Testimoni:**
```php
// Tambahkan div testimonial-card baru di section testimonial
<div class="testimonial-card">
    <div class="testimonial-stars">⭐⭐⭐⭐⭐</div>
    <p class="testimonial-text">"Ulasan klien yang bagus..."</p>
    <div class="testimonial-author">
        <p class="author-name">Nama Klien</p>
        <p class="author-role">CEO/Manager/etc</p>
    </div>
</div>
```

#### 7. **Statistik Section**
3 cards menampilkan achievement metrics.

```php
<div class="stat-card stat-card-1">
    <div class="stat-icon">🖥️</div>
    <div class="stat-content">
        <div class="stat-number">45+</div>
        <div class="stat-label">Server Dibuat</div>
        <p class="stat-desc">Deskripsi...</p>
    </div>
</div>
```

**Cara Edit Statistik:**
```php
// 1. Ubah icon
<div class="stat-icon">🆕</div>

// 2. Ubah angka
<div class="stat-number">999+</div>

// 3. Ubah label
<div class="stat-label">Judul Baru</div>

// 4. Ubah deskripsi
<p class="stat-desc">Deskripsi statistik...</p>
```

### Styling Profil

File CSS: `css/style.css`

Section styling:
```css
/* Musik section */
.profil-musik {
    padding: 100px 20px;
    background: linear-gradient(135deg, rgba(85, 73, 217, 0.05)...);
}

.musik-content {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 40px;
}

/* Visi Misi Nilai */
.profil-item-vmn {
    background: #f8f6ff;
    padding: 25px;
    border-radius: 12px;
}

/* Ubah warna, padding, layout sesuai keinginan */
```

---

# 🎨 Preview Gallery

## File: `preview.php`

**Fungsi:** Menampilkan galeri preview server Discord dalam grid berdasarkan paket

### Cara Kerja:

Data preview disimpan di table `ulan_preview`:
```sql
Fields:
- id
- paket (Basic, Standar, Premium, Custom)
- judul (nama preview)
- deskripsi
- gambar (filename)
- urutan (untuk sorting)
```

### Struktur Halaman:
```php
<!-- Hero section -->
<section class="preview-hero">
    <h1>Galeri Preview Server Kami</h1>
    <p>Lihat inspirasi desain server Discord profesional</p>
</section>

<!-- Preview Grid per Package -->
<?php foreach (['Basic', 'Standar', 'Premium', 'Custom'] as $paket): ?>
    <div class="package-group">
        <h2><?php echo $paket; ?></h2>
        <div class="preview-grid">
            <!-- Cards ditampilkan dari database -->
        </div>
    </div>
<?php endforeach; ?>
```

### Cara Memodifikasi:

#### 1. Tambah Preview Baru (Via Admin)
- Login admin
- Klik "📸 Preview Server"
- Klik "Tambah Preview"
- Isi:
  - Pilih Paket (Basic/Standar/Premium/Custom)
  - Judul preview
  - Deskripsi (opsional)
  - Upload gambar
  - Tentukan urutan
- Submit

#### 2. Edit Preview (Via Admin)
- Di admin Preview, klik "✏️ Edit"
- Modal akan terbuka
- Edit data sesuai kebutuhan
- Jika upload gambar baru, ada tool CROPPER untuk crop image
- Klik "✅ Simpan Perubahan"

**Penjelasan Cropper Tool:**
```javascript
// File: admin/preview.php (JS section)
// Cropper adalah tool untuk crop/resize image sebelum upload

// Cara pakai:
1. Upload gambar
2. Akan muncul modal cropper
3. Drag untuk select area yang ingin ditampilkan
4. Adjust ukuran sesuai kebutuhan
5. Klik "Crop & Upload"
```

#### 3. Hapus Preview
- Di admin, klik "🗑️ Hapus"
- Konfirmasi

#### 4. Ubah Layout Grid

File: `preview.php` (bagian CSS)
```css
.preview-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 kolom */
    gap: 30px; /* Jarak antar card */
}

/* Ubah angka 3 untuk jumlah kolom berbeda:
   - repeat(2, 1fr) = 2 kolom
   - repeat(4, 1fr) = 4 kolom
   - repeat(5, 1fr) = 5 kolom
*/

.preview-card {
    aspect-ratio: 3/2; /* Rasio lebar:tinggi */
    border-radius: 12px;
    overflow: hidden;
}

/* Ubah aspect-ratio untuk rasio berbeda:
   - 16/9 = landscape
   - 4/3 = medium
   - 3/2 = sedikit landscape
   - 1/1 = square
*/
```

---

# 📝 Reservasi (Booking)

## File: `reservasi.php`

**Fungsi:** Form untuk klien mengisi reservasi layanan

### Fitur:
- Form input dengan validasi
- Upload logo (opsional)
- Pilih tanggal mulai dan selesai
- Simpan ke database
- Show success/error message

### Struktur Form:

```php
<form method="post" class="form-reservasi" enctype="multipart/form-data" autocomplete="off">
    
    <!-- Input Nama -->
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    
    <!-- Input WA (dengan validasi format) -->
    <input type="text" name="wa" placeholder="62812xxxxx atau 0812xxxxx" required>
    
    <!-- Select Paket (dari database) -->
    <select name="paket" required>
        <option value="">-- Pilih Paket --</option>
        <?php while($p = mysqli_fetch_assoc($paket_result)): ?>
            <option value="<?php echo $p['nama']; ?>">
                <?php echo $p['nama']; ?> - Rp <?php echo number_format($p['harga']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    
    <!-- Textarea Kebutuhan -->
    <textarea name="kebutuhan" rows="8" required>
    Format template untuk diisi klien...
    </textarea>
    
    <!-- File Upload Logo (Opsional) -->
    <input type="file" name="logo" accept="image/*">
    
    <!-- Date Input -->
    <input type="date" name="tanggal_mulai" required>
    <input type="date" name="tanggal_selesai" required>
    
    <button type="submit">🚀 Kirim Reservasi</button>
</form>
```

### Backend Processing:

```php
// File: reservasi.php (PHP bagian atas)

if (isset($_POST['nama'])) {
    // 1. Ambil data dari form
    $nama = $_POST['nama'];
    $wa = $_POST['wa'];
    $paket = $_POST['paket'];
    $kebutuhan = $_POST['kebutuhan'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    
    // 2. Handle file upload logo
    $logo_path = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $filename = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], 'assets/uploads/' . $filename);
        $logo_path = 'assets/uploads/' . $filename;
    }
    
    // 3. Validasi input
    if (empty($nama) || empty($wa) || empty($paket)) {
        $error = "Semua field harus diisi!";
    } elseif (!preg_match('/^(\+62|0)[0-9]{9,12}$/', str_replace('-', '', $wa))) {
        $error = "Format WhatsApp tidak valid!";
    } else {
        // 4. Cek tanggal selesai >= 2 hari dari mulai
        $start = strtotime($tanggal_mulai);
        $end = strtotime($tanggal_selesai);
        $diff = ($end - $start) / (60 * 60 * 24);
        
        if ($diff < 2) {
            $error = "Tanggal selesai minimal 2 hari setelah mulai!";
        } else {
            // 5. Insert ke database
            $stmt = $conn->prepare(
                "INSERT INTO ulan_reservasi 
                (nama, wa, paket, kebutuhan, tanggal, tanggal_mulai, tanggal_selesai, logo, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Menunggu')"
            );
            
            $today = date('Y-m-d');
            $stmt->bind_param(
                "ssssssss", 
                $nama, $wa, $paket, $kebutuhan, $today, $tanggal_mulai, $tanggal_selesai, $logo_path
            );
            
            if ($stmt->execute()) {
                $success = "✅ Reservasi berhasil dikirim!";
            } else {
                $error = "Error: " . $stmt->error;
            }
        }
    }
}
```

### Cara Memodifikasi Form:

#### 1. Tambah Field Baru
```php
<!-- Contoh: Tambah field budget -->
<div class="form-group">
    <label for="budget">Budget</label>
    <input type="number" id="budget" name="budget" placeholder="Budget dalam Rp" required>
</div>

// Jangan lupa tambahkan di bagian PHP:
$budget = $_POST['budget'] ?? '';

// Dan di query INSERT:
// Tambahkan "budget" di VALUES dan bind_param
```

#### 2. Ubah Validasi
```php
// Contoh: Ubah validasi WA format
// Baris ini:
elseif (!preg_match('/^(\+62|0)[0-9]{9,12}$/', str_replace('-', '', $wa)))

// Bisa diubah sesuai format yang diinginkan
// Contoh untuk email:
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
```

#### 3. Ubah Template Kebutuhan
```php
// Di textarea kebutuhan, ubah template:
<textarea name="kebutuhan" rows="8" required>
Nama Server: [isi di sini]
Tujuan: [gaming/bisnis/komunitas]
Warna Theme: [pilih warna]
Deskripsi Server: [jelaskan detail]
</textarea>
```

#### 4. Disable Form Field History
```php
// Sudah di-implement dengan:
<form ... autocomplete="off">
<input ... autocomplete="off">

// Ini mencegah browser menyimpan riwayat input
```

---

# 👨‍💼 Admin Panel

## File Structure:
```
admin/
├── dashboard.php      # Overview statistik
├── reservasi.php      # List & filter reservasi
├── delete_reservasi.php # Hapus reservasi (confirm page)
├── edit_reservasi.php # Edit status reservasi
├── layanan.php        # List paket layanan
├── tambah_layanan.php # Form tambah paket
├── edit_layanan.php   # Form edit paket
├── hapus_layanan.php  # Hapus paket
└── preview.php        # CRUD preview + cropper
```

## 1. Dashboard (`admin/dashboard.php`)

**Fungsi:** Overview statistik admin

Menampilkan:
- Total reservasi
- Total layanan
- Total preview
- Charts/grafik (opsional)
- Recent reservasi

```php
// Query contoh di dashboard:
$total_reservasi = mysqli_fetch_array(
    mysqli_query($conn, "SELECT COUNT(*) as count FROM ulan_reservasi")
);

$total_layanan = mysqli_fetch_array(
    mysqli_query($conn, "SELECT COUNT(*) as count FROM ulan_layanan")
);

echo "Total Reservasi: " . $total_reservasi['count'];
echo "Total Layanan: " . $total_layanan['count'];
```

---

## 2. Reservasi Management

### `admin/reservasi.php` - List & Filter

**Fitur:**
- Tampilkan semua reservasi dalam tabel
- Filter by paket, status, search by nama/wa
- Edit/Delete buttons untuk setiap row

```php
// Query dengan filter:
$where = "1=1";
if ($filter_paket) {
    $where .= " AND paket = '" . mysqli_real_escape_string($conn, $filter_paket) . "'";
}
if ($filter_status) {
    $where .= " AND status = '" . mysqli_real_escape_string($conn, $filter_status) . "'";
}
if ($search) {
    $where .= " AND (nama LIKE '%$search%' OR wa LIKE '%$search%')";
}

$result = mysqli_query($conn, "SELECT * FROM ulan_reservasi WHERE $where ORDER BY id DESC");
```

**Cara Edit Halaman:**
```php
// Ubah kolom yang ditampilkan:
<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>WA</th>
        <th>Paket</th>
        <th>Status</th>
        <!-- Tambah kolom baru di sini -->
        <th>Tanggal Mulai</th>
        <th>Aksi</th>
    </tr>
    
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <!-- dst -->
    </tr>
    <?php endwhile; ?>
</table>
```

### `admin/edit_reservasi.php` - Edit Status

**Fitur:**
- Edit status (Menunggu → Diproses → Selesai)
- Tambah catatan/notes

```php
// Form di edit_reservasi.php:
<form method="POST">
    <select name="status" required>
        <option value="Menunggu" <?php echo $status == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
        <option value="Diproses" <?php echo $status == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
        <option value="Selesai" <?php echo $status == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
    </select>
    
    <textarea name="catatan" placeholder="Catatan untuk klien..."></textarea>
    
    <button type="submit">Update Status</button>
</form>

// Backend:
if ($_POST) {
    $status = $_POST['status'];
    $catatan = $_POST['catatan'];
    
    $query = "UPDATE ulan_reservasi SET status = ?, catatan = ? WHERE id = ?";
    // execute query...
}
```

### `admin/delete_reservasi.php` - Delete with Confirmation

**Fitur:**
- Tampilkan detail reservasi yang akan dihapus
- Konfirmasi sebelum delete
- Delete dari database

```php
// Proses delete:
if ($_POST['confirm'] == 'yes') {
    $query = "DELETE FROM ulan_reservasi WHERE id = ?";
    // execute...
    header("location: reservasi.php");
}
```

---

## 3. Layanan Management

### `admin/layanan.php` - List Paket

Menampilkan semua paket dalam tabel dengan buttons edit/hapus.

```php
$result = mysqli_query($conn, "SELECT * FROM ulan_layanan ORDER BY harga");

while ($row = mysqli_fetch_assoc($result)) {
    echo "
    <tr>
        <td>" . $row['nama'] . "</td>
        <td>Rp " . number_format($row['harga']) . "</td>
        <td>
            <a href='edit_layanan.php?id=" . $row['id'] . "'>Edit</a>
            <a href='hapus_layanan.php?id=" . $row['id'] . "'>Hapus</a>
        </td>
    </tr>";
}
```

### `admin/tambah_layanan.php` - Add Package

```php
<form method="POST">
    <input type="text" name="nama" placeholder="Nama Paket" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea>
    <textarea name="fitur" placeholder="Fitur (pisahkan dengan ;)"></textarea>
    <label>
        <input type="checkbox" name="is_popular"> Paket Populer
    </label>
    <button type="submit">Tambah Paket</button>
</form>

<?php
if ($_POST) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $fitur = $_POST['fitur'];
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    
    $query = "INSERT INTO ulan_layanan (nama, harga, deskripsi, fitur, is_popular) 
              VALUES (?, ?, ?, ?, ?)";
    // execute...
}
?>
```

### `admin/edit_layanan.php` - Edit Package

Mirip dengan tambah, tapi dengan data yang pre-filled dari database.

### `admin/hapus_layanan.php` - Delete Package

```php
// Get paket yang akan dihapus
$id = $_GET['id'];
$query = "SELECT * FROM ulan_layanan WHERE id = ?";
// fetch data...

// Jika confirm
if ($_POST['confirm'] == 'yes') {
    $delete = "DELETE FROM ulan_layanan WHERE id = ?";
    // execute...
}
```

---

## 4. Preview Management

### `admin/preview.php` - CRUD with Cropper

**Fitur:**
- ✅ List preview dalam grid
- ✅ Tambah preview (dengan cropper tool)
- ✅ Edit preview (dengan cropper tool)
- ✅ Hapus preview

#### Struktur Form Tambah:
```php
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add">
    
    <select name="paket" required>
        <option value="Basic">Basic</option>
        <option value="Standar">Standar</option>
        <option value="Premium">Premium</option>
        <option value="Custom">Custom</option>
    </select>
    
    <input type="text" name="judul" placeholder="Judul Preview" required>
    
    <textarea name="deskripsi" placeholder="Deskripsi (opsional)"></textarea>
    
    <input type="number" name="urutan" placeholder="Urutan" value="1">
    
    <input type="file" name="gambar" accept="image/*" required>
    
    <button type="submit">Tambah Preview</button>
</form>
```

#### Backend Processing:
```php
// Handler untuk add:
if ($_POST['action'] == 'add') {
    // 1. Handle file upload
    $file = $_FILES['gambar'];
    $filename = time() . '_' . $file['name'];
    move_uploaded_file($file['tmp_name'], '../assets/' . $filename);
    
    // 2. Insert ke database
    $paket = $_POST['paket'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $urutan = $_POST['urutan'];
    
    $query = "INSERT INTO ulan_preview (paket, judul, deskripsi, gambar, urutan) 
              VALUES (?, ?, ?, ?, ?)";
    // execute...
}

// Handler untuk update:
if ($_POST['action'] == 'update') {
    $id = $_POST['update_id'];
    
    if ($file_baru) {
        // Delete file lama
        // Upload file baru
        $query = "UPDATE ulan_preview SET paket=?, judul=?, deskripsi=?, gambar=?, urutan=? WHERE id=?";
    } else {
        // Update tanpa gambar
        $query = "UPDATE ulan_preview SET paket=?, judul=?, deskripsi=?, urutan=? WHERE id=?";
    }
    // execute...
}

// Handler untuk delete:
if ($_POST['delete_id']) {
    $id = $_POST['delete_id'];
    // Delete file
    // Delete dari database
    $query = "DELETE FROM ulan_preview WHERE id = ?";
    // execute...
}
```

#### Cropper Tool Penjelasan:

```javascript
// File: admin/preview.php (JavaScript section)

// Library: Cropper.js (CDN)
// Fungsi: Crop/resize image sebelum upload

// Workflow:
1. User upload gambar
2. JS trigger file input change event
3. Baca file dengan FileReader API
4. Load gambar ke element <img>
5. Initialize Cropper dengan config
6. User drag/resize area yang ingin ditampilkan
7. Click "Crop & Upload"
8. Cropper generate canvas
9. Convert canvas ke blob
10. Append blob ke form
11. Submit form

// Code snippet:
const cropper = new Cropper(image, {
    aspectRatio: 16 / 9,      // Rasio lebar:tinggi
    viewMode: 1,              // Mode view
    autoCropArea: 0.9,        // Area auto-crop
    responsive: true,
    restore: true,
    guides: true,
    center: true,
    highlight: true,
    cropBoxMovable: true,
    cropBoxResizable: true,
    toggleDragModeOnDblclick: true,
});

// Saat click "Crop":
const canvas = cropper.getCroppedCanvas();
canvas.toBlob(function(blob) {
    // Append ke form
    // Submit form
});
```

---

# 🗄️ Database & Backend

## Database Structure

### Table: `ulan_admin`
```sql
CREATE TABLE ulan_admin (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(100) UNIQUE,
  password VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin:
INSERT INTO ulan_admin (username, password) 
VALUES ('admin', MD5('admin123'));
```

### Table: `ulan_reservasi`
```sql
CREATE TABLE ulan_reservasi (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  wa VARCHAR(20) NOT NULL,
  paket VARCHAR(50) NOT NULL,
  kebutuhan TEXT NOT NULL,
  tanggal DATE NOT NULL,
  tanggal_mulai DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  logo VARCHAR(255),
  status VARCHAR(20) DEFAULT 'Menunggu',
  catatan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Table: `ulan_layanan`
```sql
CREATE TABLE ulan_layanan (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255),
  harga INT NOT NULL,
  fitur LONGTEXT,
  is_popular BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Table: `ulan_preview`
```sql
CREATE TABLE ulan_preview (
  id INT PRIMARY KEY AUTO_INCREMENT,
  paket VARCHAR(50) NOT NULL,
  judul VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255),
  gambar VARCHAR(255),
  urutan INT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## Configuration Files

### `config/koneksi.php`
```php
<?php
$conn = mysqli_connect("localhost", "root", "", "wulandari");

// Error checking
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");
?>

// Cara edit:
// - localhost: server address (jika online, ubah ke IP/domain)
// - root: database username
// - "": database password (kosong jika tidak ada)
// - wulandari: database name (ubah sesuai database yang dibuat)
```

### `includes/header.php`
```php
<?php
// Navigasi bar
// Session check untuk detect admin status
// Modal dialog untuk check reservasi status
// Include file ini di semua halaman public
?>

// Di awal setiap halaman:
<?php include 'includes/header.php'; ?>
```

### `includes/footer.php`
```php
<?php
// Footer content
// Copyright, contact info
// Include di akhir halaman
?>

// Di akhir setiap halaman:
<?php include 'includes/footer.php'; ?>
```

---

## CSS Styling Guide

### File: `css/style.css`

**Struktur:**
```css
/* VARIABLES & GLOBAL */
:root {
    --primary-color: #5549d9;
    --secondary-color: #6b22d9;
    --text-color: #333;
    --bg-light: #f8f6ff;
}

/* LAYOUT */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* COMPONENTS */
.card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.btn {
    padding: 12px 25px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 700;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container {
        padding: 0 15px;
    }
    
    .grid {
        grid-template-columns: 1fr;
    }
}
```

**Ubah Warna:**
```css
/* Untuk ubah warna keseluruhan:
   Cari :root dan ubah variable color
   Atau cari setiap class dan ubah background/color
*/

:root {
    --primary-color: #FF5733;    /* Ubah ke warna favorite */
    --secondary-color: #FFC300;
}
```

**Ubah Spacing:**
```css
/* Padding/margin section */
section {
    padding: 100px 20px; /* Ubah 100px untuk lebih kecil/besar */
}

/* Gap di grid */
.grid {
    gap: 30px; /* Ubah 30px untuk jarak berbeda */
}
```

---

## JavaScript Utilities

### File: `js/script.js`

**Fungsi yang Ada:**
```javascript
// 1. Modal/Dialog handling
function openModal(modalId) {
    document.getElementById(modalId).classList.add('active');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// 2. Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    // Validasi setiap field
}

// 3. API calls (async/await)
async function checkReservationStatus(id) {
    const response = await fetch('/api/check-status.php?id=' + id);
    const data = await response.json();
    return data;
}

// 4. Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Code yang jalan saat page load
});
```

---

## How to Deploy

### 1. Upload ke Server
```
1. Zip folder Wulandari
2. Upload via FTP/cPanel File Manager
3. Extract di public_html atau sesuai struktur hosting
```

### 2. Setup Database
```
1. Create database baru (cPanel > MySQL Databases)
2. Create user baru & assign to database
3. Edit config/koneksi.php dengan credentials baru
4. Visit setup-database.php untuk create tables
5. Delete setup-database.php setelah selesai
```

### 3. Setup Admin
```
1. Visit login.php
2. Login dengan username: admin, password: admin123
3. Ubah password di admin panel (jika ada fitur)
```

---

## Tips Modifikasi

### ✅ DO's:
- Backup database sebelum ubah struktur
- Test di localhost terlebih dahulu
- Gunakan admin panel untuk manage content
- Update file dokumentasi saat tambah fitur
- Gunakan parameterized queries untuk security
- Escape user input sebelum masuk database

### ❌ DON'Ts:
- Jangan ubah database column names tanpa update code
- Jangan delete table tanpa backup
- Jangan simpan password di plain text
- Jangan upload file besar tanpa limit size
- Jangan expose sensitive data di frontend
- Jangan ubah folder structure tanpa update include paths

---

## Troubleshooting Common Issues

| Problem | Solution |
|---------|----------|
| 404 Not Found | Check include paths relatif/absolute di file |
| Database Error | Verify config/koneksi.php credentials |
| Upload gambar error | Cek permission folder assets/, cek max upload size |
| Form tidak submit | Check `enctype="multipart/form-data"` jika ada file upload |
| CSS tidak load | Check path CSS relative ke folder saat ini |
| Modal tidak muncul | Check JS errors di console (F12), verify element IDs |
| Preview hilang | Check SQL query, verify data di database |

---

**Last Updated:** 2 Jan 2026  
**Version:** 1.0 - Production Ready ✅
