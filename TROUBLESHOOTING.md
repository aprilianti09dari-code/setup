# 🔧 Panduan Troubleshooting - April Setup Admin Panel

## 📝 1. RESERVASI TIDAK MUNCUL DI ADMIN

### Penyebab:
- Database table `ulan_reservasi` mungkin belum ada
- Form reservasi tidak tersubmit dengan benar
- Koneksi database error

### Solusi:

**Step 1: Cek Database**
- Buka: `http://localhost/Wulandari/test_reservasi.php`
- Jika muncul "Table exists: ❌ NO", table akan otomatis dibuat
- Jika "Table exists: ✅ YES" tapi Total Reservasi: 0, berarti belum ada data masuk

**Step 2: Test Form Reservasi**
- Pergi ke `http://localhost/Wulandari/reservasi.php`
- Isi semua form dengan data valid
- Klik submit
- Cek `test_reservasi.php` lagi untuk verifikasi data masuk

**Step 3: Lihat Data di Admin**
- Login di `http://localhost/Wulandari/admin/`
- Klik "📝 Reservasi"
- Data reservasi akan ditampilkan dalam tabel

### File yang Terlibat:
```
reservasi.php              → Form input & insert ke database
admin/reservasi.php        → Display semua reservasi
config/koneksi.php         → Database connection
test_reservasi.php         → Debug tool
```

### Fitur yang Tersedia:
- ✅ Filter berdasarkan Paket
- ✅ Filter berdasarkan Status
- ✅ Search berdasarkan Nama/WA
- ✅ Edit Status & Catatan (klik "Edit" di setiap row)
- ✅ Hapus Reservasi (klik "Hapus" di setiap row)

---

## 🖼️ 2. EDIT PREVIEW TIDAK BEKERJA

### Status: ✅ SUDAH BERFUNGSI

Edit Preview sudah fully implemented dan bisa edit:
- ✅ Paket
- ✅ Judul Preview
- ✅ Deskripsi
- ✅ Urutan
- ✅ Gambar (dengan Cropper Tool)

### Cara Menggunakan:

1. Login ke Admin
2. Klik "📸 Preview Server"
3. Cari preview yang ingin diedit
4. Klik tombol "✏️ Edit" (biru)
5. Modal akan terbuka dengan form edit
6. Ubah data yang diperlukan
7. Jika upload gambar baru, akan muncul tool cropper
8. Klik "✅ Simpan Perubahan"

### File yang Terlibat:
```
admin/preview.php          → List & form edit preview
config/koneksi.php         → Database connection
assets/                    → Folder untuk gambar preview
test_preview.php           → Debug tool
```

### Catatan:
- Gambar baru akan menggantikan gambar lama
- Gambar lama otomatis dihapus dari server
- Max ukuran file tergantung config PHP

---

## ⚙️ 3. LAYOUT PROFIL SUDAH DIUPDATE

### Changes:
- ✅ Layanan Kami di KIRI (lebih lebar)
- ✅ Visi, Misi & Nilai di KANAN (lebih kecil, 3 box)
- ✅ Layout responsif untuk mobile

---

## 🧪 DEBUG TOOLS

### Test Reservasi
`http://localhost/Wulandari/test_reservasi.php`
- Cek jumlah reservasi
- Lihat data terbaru
- Auto create table jika belum ada

### Test Preview
`http://localhost/Wulandari/test_preview.php`
- Cek jumlah preview
- Lihat data terbaru

---

## 🔐 ADMIN LOGIN

**URL:** `http://localhost/Wulandari/admin/`
**Admin Panel Features:**
- 📊 Dashboard (statistik)
- 📝 Kelola Reservasi (CRUD)
- 💼 Kelola Layanan (CRUD)
- 📸 Kelola Preview Server (CRUD + Edit + Cropper)

---

## ✅ CHECKLIST

Sebelum deploy ke production, pastikan:

- [ ] Test form reservasi -> data masuk ke admin
- [ ] Test edit reservasi status (Menunggu → Diproses → Selesai)
- [ ] Test tambah preview dengan gambar
- [ ] Test edit preview (title, foto, etc)
- [ ] Test hapus preview
- [ ] Test filter & search di admin reservasi
- [ ] Test responsive layout di mobile
- [ ] Test music player di profil.php
- [ ] Test semua link navigasi

---

## 📞 QUICK SUPPORT

Jika ada error:
1. Buka browser console (F12) → Console tab
2. Lihat error message
3. Cek file yang sesuai dari list di atas
4. Gunakan test_reservasi.php atau test_preview.php untuk debug

Database Error? → Cek `config/koneksi.php`
Form tidak submit? → Buka browser console untuk JS error
Modal tidak muncul? → Cek CSS display property

---

**Last Updated:** 2 Jan 2026
**Status:** Ready for Testing ✅
