# April Setup - Jasa Pembuatan Server Discord

## 📋 Ringkasan Proyek

April Setup adalah platform jasa profesional untuk pembuatan dan konfigurasi server Discord yang sesuai dengan kebutuhan komunitas, gaming, bisnis, atau perusahaan Anda.

## 🎯 Fitur Utama

### 1. **Halaman Publik**
- **index.php** - Halaman utama dengan hero section, keunggulan layanan, dan proses kerja
- **layanan.php** - Daftar paket layanan yang dinamis dari database
- **reservasi.php** - Form reservasi dengan validasi dan integrasi database
- **login.php** - Login untuk admin

### 2. **Dashboard Admin** (di folder `/admin/`)
- **dashboard.php** - Halaman utama admin
- **layanan.php** - Kelola paket layanan (CRUD)
- **tambah_layanan.php** - Tambah paket layanan baru
- **edit_layanan.php** - Edit paket layanan
- **hapus_layanan.php** - Hapus paket layanan
- **reservasi.php** - Kelola reservasi masuk + update status
- **edit_reservasi.php** - Edit status reservasi
- **delete_reservasi.php** - Hapus reservasi
- **preview.php** - Kelola preview images untuk paket (baru)

### 3. **Fitur Pelanggan** (Publik)
- **Status Reservasi Widget** - Di header, pelanggan bisa cek status reservasi mereka real-time
- **Auto Search** - Search by email atau nomor WhatsApp
- **Live Status Updates** - Status otomatis update saat admin mengubahnya di admin panel
- **includes/header.php** - Navbar profesional dengan emoji icons dan active state detection
- **includes/footer.php** - Footer dengan grid layout, contact links, dan social media
- **css/style.css** - Styling profesional dengan animations dan responsive design

## 🗄️ Database

**Database Name:** `wulandari`

### Tabel 1: `ulan_admin`
```sql
- id (PRIMARY KEY)
- username
- password (hashed)
- nama
- email
```

### Tabel 2: `ulan_layanan`
```sql
- id (PRIMARY KEY)
- nama (VARCHAR 100)
- deskripsi (VARCHAR 255)
- harga (INT)
- fitur (LONGTEXT - JSON array)
- is_popular (BOOLEAN)
- created_at (TIMESTAMP)
```

### Tabel 3: `ulan_reservasi`
```sql
- id (PRIMARY KEY)
- nama (VARCHAR 100)
- email (VARCHAR 100) ⭐ NEW
- wa (VARCHAR 20)
- paket (VARCHAR 50)
- kebutuhan (LONGTEXT)
- tanggal (DATE)
- status (VARCHAR 50)
- catatan (LONGTEXT) - Catatan dari admin
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### Tabel 4: `ulan_preview`
```sql
- id (PRIMARY KEY)
- paket (VARCHAR 50)
- judul (VARCHAR 100)
- deskripsi (TEXT)
- gambar (VARCHAR 255)
- urutan (INT)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

## 🚀 Setup Database

1. Buka file `setup-database.php` di browser
2. Sistem akan otomatis membuat database dan tabel dengan data contoh
3. Admin default: username `admin`, password `admin123`

## 🎨 Desain & Styling

- **Warna Utama:** #5865F2 (Discord Blue)
- **Gradien:** 135 degrees dengan variasi opacity
- **Font:** Segoe UI (Windows) / System defaults
- **Layout:** Responsive dengan Flexbox dan CSS Grid
- **Animations:** FadeInUp, FadeInDown, SlideInLeft, SlideInRight, Bounce, Pulse

## 📱 Fitur Responsif

- Desktop (1200px+)
- Tablet (768px - 1024px)
- Mobile (< 768px)

## 🔐 Keamanan

- Prepared Statements untuk semua database queries
- Session-based authentication untuk admin
- Input sanitization dengan `mysqli_real_escape_string()`
- CSRF-safe form submissions

## 📂 Struktur File

```
Wulandari/
├── index.php                 # Halaman utama
├── layanan.php              # Daftar paket layanan
├── reservasi.php            # Form reservasi dengan email field
├── login.php                # Login admin
├── logout.php               # Logout admin
├── preview.php              # Halaman preview images
├── setup-database.php       # Setup database (run once)
├── check_status.php         # API endpoint untuk cek status reservasi
├── admin/
│   ├── dashboard.php        # Dashboard admin
│   ├── layanan.php          # Kelola paket
│   ├── tambah_layanan.php   # Buat paket baru
│   ├── edit_layanan.php     # Edit paket
│   ├── hapus_layanan.php    # Hapus paket
│   ├── reservasi.php        # Kelola reservasi + update status
│   ├── edit_reservasi.php   # Edit reservasi
│   ├── delete_reservasi.php # Hapus reservasi
│   ├── preview.php          # Manage preview images (CRUD)
│   ├── dashboard.php        # Dashboard admin
│   └── frame.html           # Frame untuk embed halaman
├── config/
│   └── koneksi.php          # Database connection
├── includes/
│   ├── header.php           # Navigation dengan status widget
│   ├── footer.php           # Footer
│   ├── config.php           # Config constants
│   ├── sidebar-admin.php    # Admin sidebar navigation
│   └── header-admin.php     # Admin header
├── css/
│   ├── style.css            # Global styling
│   ├── admin.css            # Admin panel styling
│   └── login.css            # Login page styling
├── js/
│   └── script.js            # Client-side scripts
└── assets/
    └── img/                 # Images folder
```

## 🎯 Paket Layanan Default

1. **Basic** - Rp 35.000
   - Channel structure setup
   - Role management basic
   - Welcome message

2. **Standard** - Rp 100.000
   - Semua fitur Basic
   - Advanced role hierarchy
   - Bot moderation

3. **Pro** - Rp 170.000 ⭐ (Popular)
   - Semua fitur Standard
   - Custom branding
   - Multiple bot integrations

4. **Elite** - Rp 300.000
   - Semua fitur Pro
   - Premium support
   - Custom automation

## 🔄 Workflow

1. **Visitor** melihat informasi di halaman utama
2. **Visitor** memilih paket di halaman layanan
3. **Visitor** mengisi form reservasi
4. **Admin** menerima notifikasi reservasi
5. **Admin** mengelola paket dan reservasi di dashboard

## ✅ Testing Checklist

- [x] Database connectivity
- [x] Header navigation dengan active states
- [x] Footer dengan contact links
- [x] Layanan page dinamis dari database
- [x] Reservasi form dengan validasi
- [x] Admin CRUD lengkap
- [x] PHP syntax validation
- [x] Responsive design

## 🚀 Next Steps (Optional)

1. Tambahkan gambar ke folder `/assets/img/`
2. Hubungkan WhatsApp API untuk notifikasi otomatis
3. Implementasi email notifications
4. Tambahkan sistem review/testimonial
5. Integrasi payment gateway

## 📞 Kontak Admin

Untuk perubahan atau customization lebih lanjut, hubungi tim development.

---

**Created:** 2026
**Last Updated:** January 2026
**Version:** 1.0.0
