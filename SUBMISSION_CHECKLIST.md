# CHECKLIST SUBMISSION KE DOSEN

## JAWAB PERTANYAAN MU:

### Q1: Apakah File .md Harus Dikirim?
**A: Tidak WAJIB, tapi SANGAT DIREKOMENDASIKAN**

✅ Alasan KIRIM file .md:
- Menunjukkan pemahaman mendalam tentang project
- Dosen bisa lebih mudah memahami struktur & logika
- Nilai tambah untuk dokumentasi (penting di dunia kerja)
- Menunjukkan professionalism
- Membuktikan kamu beneran paham kode yang dibuat

❌ Alasan TIDAK kirim (jika dosen tidak minta):
- Dosen hanya minta kode, bukan dokumentasi
- Membuat submission jadi besar

**REKOMENDASI:** Kirim minimal:
- `FEATURES_DOCUMENTATION.md` (features overview)
- `DATABASE_CONNECTION_GUIDE.md` (jawab pertanyaan "gimana nyambung ke DB")
- `README.md` (cara install & jalankan)

---

### Q2: Apa Aja yang Ada di Database?

**4 Tabel Utama:**

#### 1️⃣ `ulan_admin` (User Akses Admin)
```
Fungsi: Login dan autentikasi admin
Isi: username & password

Kolom:
┌─────────────┬────────────────────┐
│ Column      │ Tipe Data          │
├─────────────┼────────────────────┤
│ id          │ INT (Primary Key)  │
│ username    │ VARCHAR(50)        │
│ password    │ VARCHAR(255)       │ (hashed MD5)
│ created_at  │ TIMESTAMP          │
└─────────────┴────────────────────┘

Contoh Data:
┌────┬──────────┬──────────────────────────┬─────────────────────────┐
│ id │ username │ password                 │ created_at              │
├────┼──────────┼──────────────────────────┼─────────────────────────┤
│ 1  │ admin    │ 0192023a7bbd73250516f069 │ 2024-01-01 10:00:00    │
│    │          │ df5df71b55e1 (MD5 hash)  │                        │
└────┴──────────┴──────────────────────────┴─────────────────────────┘

Dipakai di: login.php (autentikasi admin)
```

---

#### 2️⃣ `ulan_reservasi` (Booking Customer)
```
Fungsi: Menyimpan data reservasi/booking dari customer

Kolom:
┌───────────────┬──────────────────────┐
│ Column        │ Tipe Data            │
├───────────────┼──────────────────────┤
│ id            │ INT (Primary Key)    │
│ nama          │ VARCHAR(100)         │ (nama customer)
│ wa            │ VARCHAR(20)          │ (nomor WhatsApp)
│ paket         │ VARCHAR(50)          │ (paket yang dipilih)
│ kebutuhan     │ TEXT                 │ (requirement customer)
│ tanggal       │ DATE                 │ (tanggal booking)
│ tanggal_mulai │ DATE                 │ (mulai kerjakan)
│ tanggal_selesai│ DATE                │ (target selesai)
│ logo          │ VARCHAR(255)         │ (nama file logo)
│ status        │ VARCHAR(20)          │ (Menunggu/Dikerjakan/Selesai)
│ catatan       │ TEXT                 │ (catatan admin)
│ created_at    │ TIMESTAMP            │
│ updated_at    │ TIMESTAMP            │
└───────────────┴──────────────────────┘

Contoh Data:
┌────┬──────────┬──────────────┬────────────────────┬───────────────┐
│ id │ nama     │ wa           │ paket              │ status        │
├────┼──────────┼──────────────┼────────────────────┼───────────────┤
│ 1  │ Achmad   │ 081234567890 │ Discord Server     │ Dikerjakan    │
│ 2  │ Siti     │ 081212121212 │ Bot Development    │ Menunggu      │
│ 3  │ Budi     │ 082323232323 │ Notification Sys   │ Selesai       │
└────┴──────────┴──────────────┴────────────────────┴───────────────┘

Dipakai di: 
- reservasi.php (form input customer)
- admin/reservasi.php (admin lihat & edit status)
- admin/edit_reservasi.php (ubah status & catatan)
- check_status.php (customer cek status)
```

---

#### 3️⃣ `ulan_layanan` (Daftar Paket Layanan)
```
Fungsi: Menyimpan daftar paket/layanan yang ditawarkan

Kolom:
┌──────────────┬──────────────────────┐
│ Column       │ Tipe Data            │
├──────────────┼──────────────────────┤
│ id           │ INT (Primary Key)    │
│ nama         │ VARCHAR(100)         │ (nama paket)
│ deskripsi    │ VARCHAR(255)         │ (penjelasan singkat)
│ harga        │ INT                  │ (harga dalam rupiah)
│ fitur        │ LONGTEXT             │ (daftar fitur, HTML atau text)
│ is_popular   │ BOOLEAN              │ (mark sebagai "popular")
│ created_at   │ TIMESTAMP            │
└──────────────┴──────────────────────┘

Contoh Data:
┌────┬────────────────────┬───────────────────────────┬────────┐
│ id │ nama               │ deskripsi                 │ harga  │
├────┼────────────────────┼───────────────────────────┼────────┤
│ 1  │ Discord Server     │ Setup server Discord      │ 500000 │
│    │ Setup              │ lengkap dengan bot        │        │
│ 2  │ Bot Development    │ Buat custom bot Discord   │ 750000 │
│ 3  │ Notification Sys   │ Sistem notifikasi real    │ 600000 │
│    │                    │ time untuk server Discord │        │
└────┴────────────────────┴───────────────────────────┴────────┘

Dipakai di:
- profil.php (tampilkan layanan di halaman utama)
- reservasi.php (dropdown paket saat booking)
- admin/layanan.php (admin CRUD paket)
- admin/dashboard.php (statistik)
```

---

#### 4️⃣ `ulan_preview` (Gallery Portfolio)
```
Fungsi: Menyimpan gambar/preview hasil kerja sebelumnya

Kolom:
┌──────────────┬──────────────────────┐
│ Column       │ Tipe Data            │
├──────────────┼──────────────────────┤
│ id           │ INT (Primary Key)    │
│ paket        │ VARCHAR(50)          │ (paket mana, misal "Discord Setup")
│ judul        │ VARCHAR(100)         │ (judul preview)
│ deskripsi    │ VARCHAR(255)         │ (penjelasan singkat)
│ gambar       │ VARCHAR(255)         │ (nama file gambar)
│ urutan       │ INT                  │ (sorting/order)
│ created_at   │ TIMESTAMP            │
│ updated_at   │ TIMESTAMP            │
└──────────────┴──────────────────────┘

Contoh Data:
┌────┬──────────────┬──────────────────┬────────────────────┐
│ id │ paket        │ judul            │ gambar             │
├────┼──────────────┼──────────────────┼────────────────────┤
│ 1  │ Discord Serv │ Server Anime Hub │ preview_anime.jpg  │
│ 2  │ Discord Serv │ Server Gaming    │ preview_gaming.jpg │
│ 3  │ Bot Dev      │ Bot Musik        │ preview_music.jpg  │
└────┴──────────────┴──────────────────┴────────────────────┘

Dipakai di:
- preview.php (publik lihat gallery)
- admin/preview.php (admin upload & manage)
```

---

## RINGKASAN ISINYA:

| Tabel | Jumlah Kolom | Data Contoh | Fungsi Utama |
|-------|-------------|------------|-------------|
| ulan_admin | 4 | username/password | Login admin |
| ulan_reservasi | 12 | nama customer, status booking | Booking customer |
| ulan_layanan | 6 | nama paket, harga, fitur | Daftar layanan |
| ulan_preview | 7 | judul, gambar portfolio | Gallery hasil kerja |

**Total: 4 tabel, ~30 kolom, bisa berisi ribuan rows**

---

### Q3: Gimana Cara Nyambungin dari Coding ke Database?

**STEP BY STEP:**

#### 1. CONNECTION (Koneksi)
```
File: config/koneksi.php

Kode:
$conn = mysqli_connect("localhost", "root", "", "wulandari");

Penjelasan:
- localhost = server lokal XAMPP
- root = user MySQL
- "" = password (kosong di XAMPP)
- wulandari = database name
```

#### 2. QUERY (Buat perintah SQL)
```
Contoh di reservasi.php:

Kode:
$query = "INSERT INTO ulan_reservasi 
          (nama, wa, paket, kebutuhan, tanggal_mulai, tanggal_selesai, logo) 
          VALUES 
          ('{$nama}', '{$wa}', '{$paket}', '{$kebutuhan}', '{$tanggal_mulai}', '{$tanggal_selesai}', '{$logo}')";

Penjelasan:
- INSERT INTO = tambah data
- VALUES = nilai-nilai yang mau di-insert
- {$nama} dll = variable PHP yang sudah di-validasi
```

#### 3. EXECUTE (Jalankan query)
```
Kode:
mysqli_query($conn, $query);

Penjelasan:
- Ambil koneksi $conn
- Jalankan $query
- Kirim ke database
- Database simpan data baru di tabel ulan_reservasi
```

#### 4. RESULT (Ambil hasil)
```
Contoh di profil.php:

Kode:
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['nama'];  // akses kolom 'nama'
}

Penjelasan:
- $result = hasil query dari database (bisa berisi banyak rows)
- while loop = loop tiap row
- mysqli_fetch_assoc() = ambil 1 row sebagai array
- $row['nama'] = akses kolom tertentu dari row itu
```

#### 5. DISPLAY (Tampilkan di browser)
```
Echo HTML dengan data dari database:
<div class="card">
    <h3><?php echo $row['nama']; ?></h3>
    <p><?php echo $row['deskripsi']; ?></p>
</div>
```

**RINGKASAN FLOW:**
```
User Browser
    ↓
Form Input (HTML)
    ↓
Submit Form (POST)
    ↓
PHP Script (reservasi.php)
    ↓
Validasi Data
    ↓
Include config/koneksi.php ($conn)
    ↓
Buat SQL Query
    ↓
mysqli_query($conn, $query)
    ↓
Database MySQL
    ↓
Data Tersimpan
    ↓
Redirect ke halaman sukses
```

**Sebaliknya untuk Display:**
```
Admin Login (login.php)
    ↓
Include config/koneksi.php ($conn)
    ↓
Query SELECT * FROM ulan_reservasi
    ↓
mysqli_query($conn, $query)
    ↓
Database return results
    ↓
mysqli_fetch_assoc() - loop setiap row
    ↓
Echo HTML dengan data
    ↓
Tampil di Browser (admin/reservasi.php)
```

---

## DETAIL: BAGIAN KODE YANG PENTING

### File: `config/koneksi.php`
**INI ADALAH JANTUNG KONEKSI KE DATABASE**

```php
<?php
// Line 1-2: Hubungi server MySQL
$conn = mysqli_connect(
    "localhost",    // Server address
    "root",         // Database user
    "",             // Database password
    "wulandari"     // Database name
);

// Line 3-5: Error checking
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Line 6: Set charset (unicode support)
mysqli_set_charset($conn, "utf8mb4");
?>
```

**Cara Ubah untuk Hosting:**
```php
// XAMPP (localhost):
$conn = mysqli_connect("localhost", "root", "", "wulandari");

// Hosting:
$conn = mysqli_connect(
    "host.com",           // Domain server
    "username_db",        // Username dari hosting
    "password_db_123",    // Password dari hosting
    "nama_database"       // Database name di hosting
);
```

---

### File: `reservasi.php` (Customer Submit Form)

```php
<?php
// Step 1: Check apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'config/koneksi.php';  // ← KONEKSI KE DATABASE
    
    // Step 2: Ambil data dari form & validasi
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $wa = mysqli_real_escape_string($conn, $_POST['wa']);
    // ... ambil field lainnya
    
    // Step 3: Buat query INSERT
    $query = "INSERT INTO ulan_reservasi 
              (nama, wa, paket, kebutuhan, tanggal_mulai, tanggal_selesai, logo) 
              VALUES 
              ('{$nama}', '{$wa}', '{$paket}', '{$kebutuhan}', 
               '{$tanggal_mulai}', '{$tanggal_selesai}', '{$logo}')";
    
    // Step 4: Jalankan query
    if (mysqli_query($conn, $query)) {
        // Sukses! Data sudah masuk database
        header("Location: index.php?msg=Berhasil");
    } else {
        // Error
        echo "Database Error: " . mysqli_error($conn);
    }
}

// Step 5: Ambil daftar paket untuk dropdown
$query = "SELECT * FROM ulan_layanan";
$paket_list = mysqli_query($conn, $query);
?>

<!-- Step 6: Display form -->
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="nama" required>
    <input type="tel" name="wa" required>
    
    <select name="paket">
        <?php 
        // Loop setiap paket dari database
        while ($row = mysqli_fetch_assoc($paket_list)) {
            echo '<option value="' . $row['nama'] . '">' . $row['nama'] . '</option>';
        }
        ?>
    </select>
    
    <textarea name="kebutuhan"></textarea>
    <input type="file" name="logo">
    <button type="submit">Kirim Reservasi</button>
</form>
```

**Penjelasan Baris Penting:**
- `$_SERVER['REQUEST_METHOD'] == 'POST'` → Check form disubmit
- `include 'config/koneksi.php'` → Get database connection
- `mysqli_real_escape_string()` → Security (cegah SQL injection)
- `mysqli_query($conn, $query)` → Execute query ke database
- `while ($row = mysqli_fetch_assoc(...))` → Loop hasil dari database

---

### File: `admin/reservasi.php` (Admin View)

```php
<?php
include 'config/koneksi.php';  // ← KONEKSI KE DATABASE

// Query: ambil semua reservasi
$query = "SELECT * FROM ulan_reservasi ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<table>
    <tr>
        <th>Nama</th>
        <th>Paket</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    
    <?php 
    // Loop setiap reservasi dari database
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
        echo '<td>' . htmlspecialchars($row['paket']) . '</td>';
        echo '<td>' . htmlspecialchars($row['status']) . '</td>';
        echo '<td>';
        echo '<a href="edit_reservasi.php?id=' . $row['id'] . '">Edit</a> ';
        echo '<a href="delete_reservasi.php?id=' . $row['id'] . '">Delete</a>';
        echo '</td>';
        echo '</tr>';
    }
    ?>
</table>
```

---

## FILE YANG HARUS DIKIRIM KE DOSEN

### Struktur Folder Submission:
```
Wulandari/
├── config/
│   └── koneksi.php                    ✅ WAJIB
├── includes/
│   ├── header.php                     ✅ WAJIB
│   ├── footer.php                     ✅ WAJIB
│   └── sidebar-admin.php              ✅ WAJIB
├── admin/
│   ├── dashboard.php                  ✅ WAJIB
│   ├── reservasi.php                  ✅ WAJIB
│   ├── edit_reservasi.php             ✅ WAJIB
│   ├── delete_reservasi.php           ✅ WAJIB
│   ├── layanan.php                    ✅ WAJIB
│   ├── edit_layanan.php               ✅ WAJIB
│   ├── hapus_layanan.php              ✅ WAJIB
│   ├── tambah_layanan.php             ✅ WAJIB
│   └── preview.php                    ✅ WAJIB
├── assets/
│   ├── css/
│   │   ├── style.css                  ✅ WAJIB
│   │   ├── admin.css                  ✅ WAJIB
│   │   └── login.css                  ✅ WAJIB
│   ├── js/
│   │   └── script.js                  ✅ WAJIB
│   └── images/                        ✅ (jika ada)
├── index.php                          ✅ WAJIB
├── reservasi.php                      ✅ WAJIB
├── profil.php                         ✅ WAJIB
├── layanan.php                        ✅ WAJIB
├── preview.php                        ✅ WAJIB
├── login.php                          ✅ WAJIB
├── logout.php                         ✅ WAJIB
├── setup-database.php                 ✅ BAGUS (biar dosen bisa setup DB)
├── README.md                          ✅ REKOMENDASI
├── FEATURES_DOCUMENTATION.md          ✅ REKOMENDASI
└── DATABASE_CONNECTION_GUIDE.md       ✅ REKOMENDASI
```

### JANGAN Dikirim:
```
❌ debug_reservasi.php
❌ test_reservasi.php
❌ test_preview.php
❌ test_status.php
❌ update-admin.php
❌ check_status.php (jika belum selesai)
❌ fix-reservasi-table.php (hanya buat setup awal)
❌ FITUR_EDIT_PREVIEW.md (outdated)
❌ FITUR_STATUS_RESERVASI.md (outdated)
❌ IMPLEMENTASI_STATUS_RESERVASI.md (outdated)
❌ README_STATUS_RESERVASI.txt (outdated)
❌ admin/frame.html (tidak dipakai)
❌ Folder .git (jika ada)
❌ Semua file temp/backup (.bak, .tmp, ~)
```

---

## BUAT PERSIAPAN SUBMISSION:

### Checklist Sebelum Kirim:

- [ ] Pastikan database bisa di-setup dari setup-database.php
- [ ] Test semua fitur di reservasi.php (form submit, file upload)
- [ ] Test admin login (username: admin, password: admin123)
- [ ] Test admin CRUD (create, read, update, delete) di semua menu
- [ ] Test preview (upload, crop, delete)
- [ ] Test status modal (customer check reservasi)
- [ ] Cek responsive (buka di mobile browser)
- [ ] Delete semua file debug/test
- [ ] Ubah password admin jika mau (edit di database)
- [ ] Update config/koneksi.php jika di-setup di server lain
- [ ] Buat README.md dengan instruction setup
- [ ] Zip semua file
- [ ] Kirim ke dosen

### Contoh README untuk Submission:

```markdown
# Aplikasi Wulandari - Discord Server Setup Service

## Deskripsi
Website untuk booking layanan setup Discord server, bot development, dan notification system.

## Fitur Utama
1. **Halaman Utama** (index.php) - Landing page dengan info perusahaan
2. **Profil** (profil.php) - Tentang kami, visi, misi, nilai, tim, video, musik
3. **Layanan** (layanan.php) - Daftar paket layanan yang ditawarkan
4. **Reservasi** (reservasi.php) - Form booking layanan
5. **Preview** (preview.php) - Gallery hasil kerja sebelumnya
6. **Admin Panel** (admin/) - CRUD untuk manage reservasi, layanan, preview

## Teknologi
- **Backend**: PHP (MySQLi)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Libraries**: Cropper.js (image manipulation)

## Setup Petunjuk

### 1. Persiapan
```bash
1. Copy folder Wulandari ke htdocs (C:\xampp\htdocs\)
2. Pastikan XAMPP running (Apache & MySQL)
3. Akses http://localhost/Wulandari/
```

### 2. Setup Database
```bash
1. Buka browser: http://localhost/Wulandari/setup-database.php
2. Click tombol "Setup Database"
3. Tunggu sampai muncul "Database dan Tabel berhasil dibuat"
4. Database 'wulandari' & 4 tabel sudah siap
```

### 3. Login Admin
```bash
1. Klik "Login Admin" di halaman utama
2. Username: admin
3. Password: admin123
4. Ubah password di database jika perlu
```

### 4. Test Fitur
- Submit form reservasi
- Lihat di admin panel → reservasi
- Edit status reservasi
- Manage paket layanan
- Upload preview dengan cropping

## Database Schema
4 tabel MySQL:
- ulan_admin: User admin (username, password)
- ulan_reservasi: Data booking customer
- ulan_layanan: Daftar paket layanan
- ulan_preview: Gallery portfolio

Lihat DATABASE_CONNECTION_GUIDE.md untuk detail lengkap.

## File Penting
- config/koneksi.php - Database connection
- setup-database.php - Create tables
- admin/dashboard.php - Admin home
- includes/ - Reusable components

## Troubleshooting

**Error: "Connection failed"**
- Cek MySQL running di XAMPP
- Verify credentials di config/koneksi.php

**Error: "Unknown column"**
- Run setup-database.php lagi
- Atau jalankan fix-reservasi-table.php

**Upload gambar gagal**
- Cek assets/ folder exist
- Verify folder writable (permission)

## Author
[Your Name]
```

---

**KESIMPULANNYA:**
1. **File .md** → Bagus dikirim, tunjukkan pemahaman
2. **Database** → 4 tabel, simpan data reservasi, layanan, preview, admin
3. **Code ke Database** → Include koneksi → query → execute → display
4. **Submission** → Kirim semua production code + dokumentasi, exclude debug files

Sudah jelas? 😊
