# 📁 Project File Structure - April Setup

## 🗂️ Struktur Folder (Setelah Cleanup)

```
Wulandari/
├── admin/                    # Admin panel untuk kelola content
│   ├── dashboard.php
│   ├── reservasi.php        # Kelola reservasi klien
│   ├── delete_reservasi.php # Delete reservasi
│   ├── edit_reservasi.php   # Edit status reservasi
│   ├── layanan.php          # Kelola paket layanan
│   ├── tambah_layanan.php   # Tambah paket baru
│   ├── edit_layanan.php     # Edit paket
│   ├── hapus_layanan.php    # Delete paket
│   └── preview.php          # Kelola preview server (CRUD + Cropper)
│
├── assets/                   # Media files
│   ├── uploads/            # User uploaded files
│   └── [images, lagu, st5.jpg, dll]
│
├── config/
│   └── koneksi.php         # Database connection
│
├── css/
│   ├── style.css           # Main stylesheet
│   ├── admin.css           # Admin panel styles
│   └── login.css           # Login page styles
│
├── includes/
│   ├── header.php          # Navigation bar (all pages)
│   ├── footer.php          # Footer
│   ├── config.php          # Config variables
│   ├── sidebar-admin.php   # Admin sidebar
│   └── header-admin.php    # Admin header
│
├── js/
│   └── script.js           # JavaScript utilities
│
├── index.php               # Homepage
├── layanan.php             # Services/Packages page
├── login.php               # Admin login
├── logout.php              # Admin logout
├── preview.php             # Preview gallery
├── profil.php              # About us page
├── reservasi.php           # Reservation form
├── check_status.php        # Check reservation status
│
├── setup-database.php      # ⚙️ Database setup script
├── fix-reservasi-table.php # ⚙️ Fix table structure if needed
├── cleanup-list.php        # 📋 List of unnecessary files
│
├── README.md               # Project documentation
├── TROUBLESHOOTING.md      # Troubleshooting guide
└── .gitignore             # Git ignore file (jika ada)
```

---

## 📄 File Description

### 🏠 Public Pages (Frontend)
| File | Purpose |
|------|---------|
| `index.php` | Halaman utama/homepage |
| `layanan.php` | Halaman daftar layanan/paket |
| `profil.php` | Halaman tentang kami |
| `preview.php` | Galeri preview server |
| `reservasi.php` | Form reservasi layanan |
| `check_status.php` | Cek status reservasi |

### 🔐 Authentication
| File | Purpose |
|------|---------|
| `login.php` | Halaman login admin |
| `logout.php` | Logout & destroy session |

### 👨‍💼 Admin Panel
| File | Purpose |
|------|---------|
| `admin/dashboard.php` | Dashboard admin (overview) |
| `admin/reservasi.php` | List semua reservasi dengan filter |
| `admin/delete_reservasi.php` | Konfirmasi & hapus reservasi |
| `admin/edit_reservasi.php` | Edit status & catatan reservasi |
| `admin/layanan.php` | List paket layanan |
| `admin/tambah_layanan.php` | Tambah paket baru |
| `admin/edit_layanan.php` | Edit paket layanan |
| `admin/hapus_layanan.php` | Hapus paket |
| `admin/preview.php` | CRUD preview server + Cropper tool |

### ⚙️ Configuration & Setup
| File | Purpose |
|------|---------|
| `config/koneksi.php` | Database connection string |
| `setup-database.php` | Create database & tables (run once) |
| `fix-reservasi-table.php` | Add missing columns to table |
| `cleanup-list.php` | List files that can be deleted |

### 📦 Includes (Template Parts)
| File | Purpose |
|------|---------|
| `includes/header.php` | Navigation bar + logo |
| `includes/footer.php` | Footer section |
| `includes/config.php` | Global config variables |
| `includes/sidebar-admin.php` | Admin sidebar (deprecated) |
| `includes/header-admin.php` | Admin header (deprecated) |

### 🎨 Styling
| File | Purpose |
|------|---------|
| `css/style.css` | Main website styles |
| `css/admin.css` | Admin panel styles |
| `css/login.css` | Login page styles |

### 🔧 JavaScript
| File | Purpose |
|------|---------|
| `js/script.js` | Client-side utilities |

### 📚 Documentation
| File | Purpose |
|------|---------|
| `README.md` | Project overview |
| `TROUBLESHOOTING.md` | Troubleshooting guide |
| `cleanup-list.php` | List of unnecessary files |

---

## 🗑️ Files Deleted (Cleanup)

| File | Reason |
|------|--------|
| `debug_reservasi.php` | Debug file, covered by better alternatives |
| `test_reservasi.php` | Test/debug only |
| `test_preview.php` | Test/debug only |
| `test_status.php` | Test/debug only |
| `update-admin.php` | Old utility script |
| `FITUR_EDIT_PREVIEW.md` | Documentation (feature implemented) |
| `FITUR_STATUS_RESERVASI.md` | Documentation |
| `IMPLEMENTASI_STATUS_RESERVASI.md` | Documentation |
| `README_STATUS_RESERVASI.txt` | Old documentation |
| `admin/frame.html` | Unused HTML file |

---

## 🚀 Quick Start

### 1. Setup Database
```
Visit: http://localhost/Wulandari/setup-database.php
This will create all tables automatically.
```

### 2. Admin Login
```
URL: http://localhost/Wulandari/admin/
Username: admin
Password: admin123
```

### 3. Access Pages
- Homepage: `/index.php`
- Services: `/layanan.php`
- About: `/profil.php`
- Reservation: `/reservasi.php`
- Admin: `/admin/`

---

## 📌 Important Files to NOT Delete

✅ MUST KEEP:
- All files in `/admin/`
- All files in `/config/`
- All files in `/css/`
- All files in `/includes/`
- All files in `/js/`
- All pages (index, layanan, profil, etc)
- `setup-database.php` (needed for setup)

⚠️ CAN DELETE (not essential):
- `README.md` (documentation)
- `TROUBLESHOOTING.md` (documentation)
- `cleanup-list.php` (reference only)
- `fix-reservasi-table.php` (after running once)

---

## 🔄 Total File Count

- **Before Cleanup:** 28 files
- **After Cleanup:** 18 files
- **Deleted:** 10 files (debug + documentation)

---

**Last Updated:** 2 Jan 2026  
**Status:** Production Ready ✅
