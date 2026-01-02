# DATABASE CONNECTION GUIDE
## Cara Coding Terhubung ke Database

---

## 1. BAGAIMANA DATABASE BEKERJA?

### Flow Umum:
```
User Browser → PHP Code → MySQL Database
    ↓              ↓              ↓
Input Form   Process Data   Store/Retrieve
   (HTML)      (PHP)        (Query SQL)
```

### Contoh Flow "Reservasi Baru":
```
1. User isi form di reservasi.php (browser)
2. Submit form → POST ke server
3. PHP code di reservasi.php terima data
4. PHP jalankan query INSERT ke database
5. Database simpan data di tabel ulan_reservasi
6. User redirect ke halaman sukses
```

---

## 2. DATABASE SCHEMA (STRUKTUR)

### Hubungan Antar Tabel:

```
ADMIN (Login/Autentikasi)
├─ id (auto)
├─ username
├─ password (MD5 hash)
└─ created_at

LAYANAN (Paket Layanan)
├─ id (auto)
├─ nama (misal: "Discord Server Setup")
├─ deskripsi
├─ harga
├─ fitur (list features)
└─ is_popular

RESERVASI (Booking Customer)
├─ id (auto)
├─ nama (nama customer)
├─ wa (nomor WhatsApp)
├─ paket (referensi ke LAYANAN.nama)
├─ kebutuhan (requirement text)
├─ tanggal_mulai
├─ tanggal_selesai
├─ logo (nama file logo)
├─ status ("Menunggu", "Dikerjakan", "Selesai")
├─ catatan (admin notes)
├─ created_at
└─ updated_at

PREVIEW (Gallery Portofolio)
├─ id (auto)
├─ paket (misal: "Discord Setup")
├─ judul
├─ deskripsi
├─ gambar (nama file)
├─ urutan (sorting)
└─ created_at
```

---

## 3. KONEKSI KE DATABASE

### File: `config/koneksi.php`

```php
<?php
// Step 1: Hubungi server MySQL
// Syntax: mysqli_connect(host, username, password, database)
$conn = mysqli_connect(
    "localhost",    // Server (lokal di XAMPP)
    "root",         // Username (default XAMPP)
    "",             // Password (kosong di XAMPP)
    "wulandari"     // Database name
);

// Step 2: Cek apakah koneksi berhasil
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
    // Die = stop & tampilkan error message
}

// Step 3: Set charset (supaya tidak error unicode)
mysqli_set_charset($conn, "utf8mb4");

// Sekarang variable $conn siap dipakai di semua file
?>
```

### Cara Pakai di File Lain:

```php
<?php
// Di awal file, include koneksi
include 'config/koneksi.php';

// Sekarang $conn bisa dipakai untuk query
// Contoh:
$result = mysqli_query($conn, "SELECT * FROM ulan_layanan");

// Jangan lupa close connection di akhir
mysqli_close($conn);
?>
```

---

## 4. QUERY DASAR & CONTOH NYATA

### A. SELECT (Baca Data)

#### Contoh di `profil.php`:
```php
<?php
include 'config/koneksi.php';

// Query: ambil semua data layanan
$query = "SELECT * FROM ulan_layanan ORDER BY id ASC";
$result = mysqli_query($conn, $query);

// Cek apakah query berhasil
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Loop setiap row (baris) dari hasil query
while ($row = mysqli_fetch_assoc($result)) {
    // $row adalah array: ["id" => 1, "nama" => "Discord Setup", ...]
    
    echo '<div class="service-item">';
    echo '  <h3>' . htmlspecialchars($row['nama']) . '</h3>';
    echo '  <p>' . htmlspecialchars($row['deskripsi']) . '</p>';
    echo '</div>';
}

// Free memory
mysqli_free_result($result);
?>
```

**Penjelasan:**
- `mysqli_query()` = jalankan SQL command ke database
- `mysqli_fetch_assoc()` = ambil satu row sebagai array
- `while()` loop = ambil satu row sampai habis
- `htmlspecialchars()` = security, cegah XSS attack
- `mysqli_free_result()` = bersihkan memory

#### Contoh Lain di Admin Panel:
```php
<?php
include 'config/koneksi.php';

// Query dengan WHERE (kondisi)
$query = "SELECT * FROM ulan_reservasi WHERE status = 'Menunggu'";
$result = mysqli_query($conn, $query);

// Count berapa banyak
$count = mysqli_num_rows($result);
echo "Total reservasi menunggu: " . $count;

while ($row = mysqli_fetch_assoc($result)) {
    echo "Nama: " . $row['nama'] . " | Status: " . $row['status'];
}
?>
```

---

### B. INSERT (Tambah Data)

#### Contoh di `reservasi.php` (Form Submit):

```php
<?php
// Ini kode yang jalan saat user submit form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/koneksi.php';
    
    // Step 1: Ambil data dari form (keamanan: validasi dulu)
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $wa = mysqli_real_escape_string($conn, $_POST['wa']);
    $paket = mysqli_real_escape_string($conn, $_POST['paket']);
    $kebutuhan = mysqli_real_escape_string($conn, $_POST['kebutuhan']);
    $tanggal_mulai = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);
    $tanggal_selesai = mysqli_real_escape_string($conn, $_POST['tanggal_selesai']);
    
    // Handle file upload (logo)
    $logo = null;
    if (!empty($_FILES['logo']['name'])) {
        // Upload file ke folder assets/
        $file_name = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], "assets/" . $file_name);
        $logo = $file_name;
    }
    
    // Step 2: Buat query INSERT
    $query = "INSERT INTO ulan_reservasi 
              (nama, wa, paket, kebutuhan, tanggal_mulai, tanggal_selesai, logo) 
              VALUES 
              ('{$nama}', '{$wa}', '{$paket}', '{$kebutuhan}', '{$tanggal_mulai}', '{$tanggal_selesai}', '{$logo}')";
    
    // Step 3: Jalankan query
    if (mysqli_query($conn, $query)) {
        // Sukses! Redirect atau tampilkan pesan
        echo "Reservasi berhasil disimpan!";
        header("Location: index.php");
    } else {
        // Gagal, tampilkan error
        echo "Error: " . mysqli_error($conn);
    }
}
?>
```

**Penjelasan:**
- `$_SERVER['REQUEST_METHOD']` = cek apakah form disubmit (POST)
- `$_POST['nama']` = ambil data dari form input dengan name="nama"
- `mysqli_real_escape_string()` = security, cegah SQL injection
- `time()` = waktu sekarang dalam detik (untuk unique filename)
- `move_uploaded_file()` = pindahkan file upload ke folder assets/
- `header("Location: ...")` = redirect ke halaman lain

---

### C. UPDATE (Ubah Data)

#### Contoh di `admin/edit_reservasi.php`:

```php
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/koneksi.php';
    
    // Ambil data dari form edit
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // Buat query UPDATE
    $query = "UPDATE ulan_reservasi 
              SET status = '{$status}', catatan = '{$catatan}', updated_at = NOW()
              WHERE id = {$id}";
    
    if (mysqli_query($conn, $query)) {
        echo "Data berhasil diperbarui!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Ambil data saat ini (untuk display di form edit)
$id = $_GET['id'];
$query = "SELECT * FROM ulan_reservasi WHERE id = {$id}";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Sekarang $data berisi data reservasi yang sedang diedit
?>

<!-- Form edit -->
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
    
    <label>Status:</label>
    <select name="status">
        <option value="Menunggu" <?php if($data['status']=='Menunggu') echo 'selected'; ?>>Menunggu</option>
        <option value="Dikerjakan" <?php if($data['status']=='Dikerjakan') echo 'selected'; ?>>Dikerjakan</option>
        <option value="Selesai" <?php if($data['status']=='Selesai') echo 'selected'; ?>>Selesai</option>
    </select>
    
    <label>Catatan:</label>
    <textarea name="catatan"><?php echo htmlspecialchars($data['catatan']); ?></textarea>
    
    <button type="submit">Simpan</button>
</form>
```

**Penjelasan:**
- `UPDATE ... SET ... WHERE` = ubah data dengan kondisi
- `updated_at = NOW()` = set waktu update otomatis
- `mysqli_fetch_assoc()` = ambil hanya 1 row
- `selected` attribute = tandai option yang sekarang dipilih

---

### D. DELETE (Hapus Data)

#### Contoh di `admin/delete_reservasi.php`:

```php
<?php
include 'config/koneksi.php';

// Ambil ID yang mau dihapus
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Validation: pastikan ID ada di database
$check = mysqli_query($conn, "SELECT logo FROM ulan_reservasi WHERE id = {$id}");

if (mysqli_num_rows($check) > 0) {
    $data = mysqli_fetch_assoc($check);
    
    // Hapus file logo jika ada
    if ($data['logo'] && file_exists("../assets/" . $data['logo'])) {
        unlink("../assets/" . $data['logo']);
    }
    
    // Hapus data dari database
    $query = "DELETE FROM ulan_reservasi WHERE id = {$id}";
    
    if (mysqli_query($conn, $query)) {
        echo "Reservasi berhasil dihapus!";
        header("Location: reservasi.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Data tidak ditemukan!";
}
?>
```

**Penjelasan:**
- `DELETE FROM ... WHERE` = hapus data dengan kondisi
- `file_exists()` = cek apakah file ada
- `unlink()` = hapus file dari folder

---

## 5. FLOW DETAIL SETIAP HALAMAN

### A. `reservasi.php` (Customer Booking)

```
┌─────────────────────────────────────────┐
│ STEP 1: Page Load (GET Request)        │
├─────────────────────────────────────────┤
│ • Include config/koneksi.php           │
│ • Query SELECT dari ulan_layanan       │
│ • Loop & tampilkan paket di dropdown   │
│ • Display form kosong                  │
└─────────────────────────────────────────┘
                    ↓
┌─────────────────────────────────────────┐
│ STEP 2: User Isi Form & Submit (POST)  │
├─────────────────────────────────────────┤
│ • Ambil data dari $_POST                │
│ • Validasi (check required fields)      │
│ • Escape data (keamanan)                │
│ • Upload logo jika ada                  │
│ • INSERT ke ulan_reservasi              │
│ • Redirect ke halaman sukses            │
└─────────────────────────────────────────┘

SQL Query yang Jalan:
INSERT INTO ulan_reservasi 
(nama, wa, paket, kebutuhan, tanggal_mulai, tanggal_selesai, logo) 
VALUES 
('John', '081234567890', 'Discord Server Setup', 'Buatkan discord...', 
'2024-01-15', '2024-01-22', 'logo_asli.png')

Data yang Masuk Database:
┌────┬───────┬──────────────┬──────────────────────┬─────────────────────┐
│ id │ nama  │ wa           │ paket                │ tanggal_mulai       │
├────┼───────┼──────────────┼──────────────────────┼─────────────────────┤
│ 1  │ John  │ 081234567890 │ Discord Server Setup │ 2024-01-15          │
└────┴───────┴──────────────┴──────────────────────┴─────────────────────┘
```

---

### B. `admin/reservasi.php` (Admin View)

```
┌─────────────────────────────────────────┐
│ STEP 1: Page Load (Admin)              │
├─────────────────────────────────────────┤
│ • Check login (session)                 │
│ • Query SELECT * FROM ulan_reservasi   │
│ • Loop & tampilkan semua booking       │
│ • Tampilkan action buttons (edit/del)  │
└─────────────────────────────────────────┘
                    ↓
              (Click Edit)
                    ↓
┌─────────────────────────────────────────┐
│ STEP 2: Edit Status                    │
├─────────────────────────────────────────┤
│ • GET id dari URL                       │
│ • Query SELECT ... WHERE id             │
│ • Display form pre-filled               │
│ • User ubah status → Submit             │
│ • UPDATE ulan_reservasi SET status     │
└─────────────────────────────────────────┘

SQL Queries:
1. SELECT * FROM ulan_reservasi
   → Ambil semua reservasi untuk ditampilkan

2. SELECT * FROM ulan_reservasi WHERE id = 1
   → Ambil 1 reservasi untuk edit form

3. UPDATE ulan_reservasi SET status = 'Dikerjakan' WHERE id = 1
   → Update status di database
```

---

### C. `admin/preview.php` (Portfolio Gallery)

```
┌─────────────────────────────────────────┐
│ STEP 1: Display Preview (GET)           │
├─────────────────────────────────────────┤
│ • Query SELECT * FROM ulan_preview      │
│ • Group by paket atau order by urutan   │
│ • Loop & display preview cards          │
└─────────────────────────────────────────┘
                    ↓
         (Click Add Preview)
                    ↓
┌─────────────────────────────────────────┐
│ STEP 2: Add Preview (POST)              │
├─────────────────────────────────────────┤
│ • Ambil data dari form                  │
│ • Upload & crop gambar (Cropper.js)     │
│ • INSERT ke ulan_preview                │
│ • Redirect ke preview list              │
└─────────────────────────────────────────┘
                    ↓
         (Click Edit/Delete)
                    ↓
┌─────────────────────────────────────────┐
│ STEP 3: Edit atau Delete                │
├─────────────────────────────────────────┤
│ • UPDATE atau DELETE query              │
│ • Handle file hapus jika ada            │
│ • Redirect                              │
└─────────────────────────────────────────┘

SQL Queries:
1. SELECT * FROM ulan_preview ORDER BY urutan
   → Ambil semua preview, sortir by urutan

2. INSERT INTO ulan_preview (paket, judul, deskripsi, gambar)
   VALUES ('Discord Setup', 'Server Siap Pakai', '...', 'preview123.jpg')
   → Tambah preview baru

3. UPDATE ulan_preview SET judul='...' WHERE id = 5
   → Edit preview

4. DELETE FROM ulan_preview WHERE id = 5
   → Hapus preview
```

---

## 6. KEAMANAN QUERY

### ❌ DANGEROUS (Rentan SQL Injection):
```php
$nama = $_POST['nama'];
// User bisa input: " OR "1"="1
// Query jadi: SELECT * FROM users WHERE nama = "" OR "1"="1"
// Bisa lihat semua data!

$query = "SELECT * FROM ulan_reservasi WHERE nama = '$nama'";
```

### ✅ SAFE (Menggunakan Escape):
```php
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
// User input di-escape, tidak bisa inject
$query = "SELECT * FROM ulan_reservasi WHERE nama = '$nama'";
```

### ✅✅ SAFER (Menggunakan Prepared Statement):
```php
$nama = $_POST['nama'];
$stmt = $conn->prepare("SELECT * FROM ulan_reservasi WHERE nama = ?");
$stmt->bind_param("s", $nama);  // "s" = string
$stmt->execute();
$result = $stmt->get_result();
// Ini cara paling aman
```

---

## 7. UNTUK SUBMISSION KE DOSEN

### File yang HARUS dikirim:
```
✅ WAJIB:
- config/koneksi.php (tapi ubah password jika ada)
- reservasi.php, profil.php, login.php, logout.php, layanan.php
- admin/dashboard.php, admin/reservasi.php, admin/preview.php, etc
- assets/ (CSS, JS, images)
- includes/ (header, footer)
- setup-database.php (untuk setup di server baru)

✅ BAGUS DITAMBAH (Optional tapi sangat membantu dosen mengerti):
- FEATURES_DOCUMENTATION.md
- DATABASE_CONNECTION_GUIDE.md (ini file)
- README.md (installation instructions)

❌ JANGAN DIKIRIM:
- .md debug files (debug_reservasi.php, test_reservasi.php, dll)
- Folder node_modules jika ada
- File temporary (.bak, .tmp)
- .git folder
```

### Saat Submit, Buat README:
```markdown
# Wulandari Discord Server Setup

## Fitur Utama:
1. Landing page dengan info perusahaan
2. Form reservasi layanan
3. Admin panel untuk manage reservasi, layanan, preview
4. Database MySQL dengan 4 tabel

## Cara Setup:
1. Copy folder Wulandari ke htdocs
2. Buka http://localhost/Wulandari/setup-database.php untuk create table
3. Akses http://localhost/Wulandari/
4. Login admin: username=admin, password=admin123

## File Penting:
- config/koneksi.php = Database connection
- reservasi.php = Customer booking form
- admin/ = Admin panel
- setup-database.php = Create database tables

## Database:
4 tabel: ulan_admin, ulan_reservasi, ulan_layanan, ulan_preview
Lihat DATABASE_CONNECTION_GUIDE.md untuk detail struktur
```

---

## 8. DEBUGGING TIPS

### Jika Query Error:
```php
// Cek error message
if (!mysqli_query($conn, $query)) {
    echo "SQL Error: " . mysqli_error($conn);
    echo "\nQuery: " . $query;
}
```

### Jika Data Tidak Keluar:
```php
// Debug: tampilkan hasil query
$result = mysqli_query($conn, $query);
echo "Rows found: " . mysqli_num_rows($result);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<pre>";
    print_r($row);  // Lihat isi array
    echo "</pre>";
}
```

### Jika File Upload Gagal:
```php
// Cek error upload
if ($_FILES['logo']['error'] != 0) {
    echo "Upload error code: " . $_FILES['logo']['error'];
    // 0 = sukses
    // 1 = file terlalu besar
    // 4 = no file
}

// Cek permission folder
if (!is_writable("assets/")) {
    echo "assets folder tidak writable!";
}
```

---

**RINGKASAN HUBUNGAN CODE → DATABASE:**

1. **Include koneksi** → `$conn` siap
2. **Buat query** → SQL command
3. **Jalankan** → `mysqli_query($conn, $query)`
4. **Ambil hasil** → `mysqli_fetch_assoc()` atau `mysqli_num_rows()`
5. **Display di halaman** → Echo HTML dengan data dari database
6. **User interaksi** → Form submit dengan POST/GET
7. **Simpan ke database** → INSERT/UPDATE/DELETE query
8. **Loop kembali ke step 3** → Refresh halaman

---

**Created:** 2 Jan 2026  
**Purpose:** Academic submission & understanding code-database connection
