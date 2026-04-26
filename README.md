# 📚 Sistem Manajemen Perpustakaan
### SMKN 1 Cimahi — Versi Modern 2.0

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Modern-1572B6?style=for-the-badge&logo=css3&logoColor=white)

---

## 🌟 Tentang Sistem

Sistem Manajemen Perpustakaan versi modern ini dirancang ulang secara menyeluruh dari segi **UI/UX, fitur, dan alur sistem** untuk memberikan pengalaman pengelolaan perpustakaan yang profesional, efisien, dan modern.

---

## ✨ Fitur Unggulan

### 🎨 UI/UX Modern
- **Design System** konsisten dengan palet warna Navy & Gold yang elegan
- **Sidebar navigasi** responsif dengan highlight halaman aktif
- **Dashboard interaktif** dengan statistik real-time dan animasi angka
- **Modal dialog** untuk form tambah/edit tanpa pindah halaman
- **Toast notifications** untuk feedback aksi pengguna
- **Page loader** animasi saat perpindahan halaman
- **Responsive design** — tampil sempurna di desktop dan mobile

### 📊 Dashboard
- Statistik ringkasan: total buku, anggota, peminjaman aktif, terlambat
- Tabel peminjaman terkini dengan status badge berwarna
- Panel buku paling populer (ranking)
- Ringkasan aktivitas hari ini

### 📚 Manajemen Koleksi Buku
- CRUD buku lengkap (tambah, edit, hapus, lihat)
- Filter berdasarkan kategori dan pencarian real-time
- Indikator stok (hijau/kuning/merah)
- Validasi hapus: buku yang sedang dipinjam tidak dapat dihapus

### 🏷️ Kategori Buku
- Tampilan kartu (card view) dengan warna berbeda per kategori
- Informasi jumlah buku per kategori
- CRUD kategori langsung dari modal

### 👥 Manajemen Anggota
- Data lengkap anggota (NIS, nama, kelas, HP, alamat)
- Avatar inisial otomatis
- Validasi hapus: anggota dengan peminjaman aktif tidak dapat dihapus

### 📋 Peminjaman
- Filter status: Semua / Aktif / Terlambat / Dikembalikan
- Auto-generate ID peminjaman
- Cek stok otomatis sebelum meminjam
- Update stok buku otomatis

### 🔄 Pengembalian
- Kalkulasi denda otomatis (Rp 1.000/hari keterlambatan)
- Preview denda real-time saat memilih tanggal kembali
- Statistik: belum kembali, jatuh tempo hari ini, terlambat

### 💰 Denda
- Rekap seluruh denda aktif
- Proses pembayaran denda dengan konfirmasi
- Total tagihan dan total lunas
- Tombol cepat ke halaman pengembalian

### 📈 Laporan
- Laporan Peminjaman per bulan
- Laporan Denda per bulan
- Laporan Buku Populer per bulan
- **Fitur cetak** laporan (print-friendly)

### 👤 Manajemen Petugas
- CRUD petugas dengan password hashing (bcrypt)
- Ganti password dengan field opsional
- Validasi: minimal 1 petugas harus ada

---

## 🗂️ Struktur Direktori

```
perpustakaan/
├── index.php              # Halaman login
├── login.php              # Proses autentikasi
├── logout.php             # Proses logout
├── koneksi.php            # Konfigurasi database & helper
│
├── css/
│   ├── main.css           # Design system & komponen global
│   ├── login.css          # Styling halaman login
│   └── admin.css          # Styling layout admin
│
├── js/
│   └── main.js            # JavaScript: toast, modal, search, dll
│
├── admin/
│   ├── includes/
│   │   ├── header.php     # Sidebar + topbar + modal global
│   │   └── footer.php     # Closing tags + script
│   ├── index.php          # Dashboard
│   ├── buku.php           # Manajemen buku
│   ├── kategori.php       # Manajemen kategori
│   ├── anggota.php        # Manajemen anggota
│   ├── peminjaman.php     # Manajemen peminjaman
│   ├── pengembalian.php   # Proses pengembalian
│   ├── denda.php          # Manajemen denda
│   ├── laporan.php        # Laporan & cetak
│   └── petugas.php        # Manajemen petugas
│
└── sql/
    └── perpustakaan.sql   # Schema + data awal
```

---

## 🚀 Cara Instalasi

### Prasyarat
- **XAMPP / Laragon / WAMP** (PHP 7.4+ & MySQL 5.7+)
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

**1. Copy project ke htdocs**
```bash
# Salin folder perpustakaan ke:
C:/xampp/htdocs/perpustakaan
```

**2. Import database**
- Buka **phpMyAdmin** → `http://localhost/phpmyadmin`
- Klik **Import** → pilih file `sql/perpustakaan.sql`
- Klik **Go**

**3. Konfigurasi koneksi** *(jika perlu)*

Edit file `koneksi.php`:
```php
define('DB_HOST', 'localhost');  // host database
define('DB_USER', 'root');       // username MySQL
define('DB_PASS', '');           // password MySQL (kosong di XAMPP default)
define('DB_NAME', 'perpustakaan');
```

**4. Akses sistem**
```
http://localhost/perpustakaan
```

---

## 🔑 Akun Default

| Username  | Password   | Keterangan       |
|-----------|------------|------------------|
| `admin`   | `password` | Administrator    |
| `petugas1`| `password` | Petugas Biasa    |

> ⚠️ **Penting:** Ganti password setelah login pertama melalui menu **Data Petugas**.

---

## 💡 Panduan Penggunaan

### Alur Peminjaman
1. Login → Dashboard
2. Menu **Peminjaman** → Klik **Catat Peminjaman**
3. Pilih anggota & buku, atur tanggal
4. Klik **Simpan** → stok buku otomatis berkurang

### Alur Pengembalian
1. Menu **Pengembalian** → Temukan data peminjaman
2. Klik **Kembalikan** → Pilih tanggal kembali
3. Sistem otomatis hitung denda jika terlambat
4. Klik **Konfirmasi Kembali** → stok buku otomatis bertambah

### Proses Denda
1. Menu **Denda** → Lihat semua tagihan
2. Klik **Bayar** pada denda yang dibayarkan
3. Konfirmasi → status berubah menjadi "Lunas"

### Cetak Laporan
1. Menu **Laporan** → Pilih jenis, bulan, dan tahun
2. Klik **Cetak Laporan** → dialog print browser muncul

---

## ⚙️ Konfigurasi Denda

Ubah tarif denda di file `admin/pengembalian.php` dan `admin/denda.php`:
```php
$DENDA_PER_HARI = 1000; // Rp 1.000 per hari keterlambatan
```

---

## 🛠️ Teknologi

| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| PHP | 7.4+ | Backend & logika bisnis |
| MySQL | 5.7+ | Database |
| CSS3 | Modern | Styling & animasi |
| JavaScript | ES6+ | Interaktivitas UI |
| Font Awesome | 6.5 | Icon library |
| Google Fonts | — | Playfair Display & DM Sans |

---

## 📝 Perubahan dari Versi Lama

| Aspek | Versi Lama | Versi Baru |
|-------|-----------|-----------|
| Design | Bootstrap basic | Custom design system Navy/Gold |
| Layout | Full page reload | Modal dialog & AJAX-style UX |
| Notifikasi | Alert HTML biasa | Toast notifications animasi |
| Dashboard | Tabel statis | Statistik + chart + animasi angka |
| Keamanan | Password plain text | Bcrypt password hashing |
| Responsif | Tidak responsif | Fully responsive (mobile-ready) |
| Stok buku | Manual | Update otomatis |
| Denda | Manual | Kalkulasi otomatis real-time |
| Laporan | Tidak ada | Laporan per bulan + cetak |

---

## 👨‍💻 Pengembang

Dikembangkan untuk keperluan akademik **SMKN 1 Cimahi**

---

*© 2025 Perpustakaan SMKN 1 Cimahi — Sistem Manajemen Modern*
