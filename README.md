# InvenTrack — Sistem Manajemen Barang
## PHP Native + MySQL | CRUD + Role-Based Access

---

## 🚀 Cara Instalasi

### 1. Persyaratan
- PHP 7.4+ (atau 8.x)
- MySQL 5.7+ / MariaDB
- Web server: Apache (XAMPP/LAMP) atau PHP built-in server

### 2. Setup Database
Buka phpMyAdmin atau MySQL CLI dan jalankan:
```sql
-- Jalankan file setup.sql yang tersedia
source /path/to/inventory/setup.sql
```

Atau buka `setup.sql` dan copy-paste ke phpMyAdmin.

### 3. Konfigurasi Database
Edit file `includes/db.php`:
```php
define('DB_HOST', 'localhost');   // Host database
define('DB_USER', 'root');        // Username MySQL
define('DB_PASS', '');            // Password MySQL
define('DB_NAME', 'inventory_db'); // Nama database
```

### 4. Jalankan Aplikasi

**Dengan XAMPP:**
- Letakkan folder `inventory` di `htdocs/`
- Akses: `http://localhost/inventory/`

**Dengan PHP built-in server:**
```bash
cd inventory
php -S localhost:8000
```
Akses: `http://localhost:8000/`

---

## 🔑 Akun Demo

| Role  | Email                   | Password   |
|-------|-------------------------|------------|
| Admin | admin@inventory.com     | admin123   |
| Staff | staff@inventory.com     | staff123   |

---

## 📁 Struktur File

```
inventory/
├── index.php              # Landing Page
├── login.php              # Halaman Login
├── logout.php             # Logout handler
├── setup.sql              # Script setup database
├── includes/
│   ├── db.php             # Konfigurasi & koneksi database
│   ├── auth.php           # Fungsi autentikasi & helper
│   ├── layout.php         # Header/sidebar layout
│   └── layout_end.php     # Footer layout
└── pages/
    ├── dashboard.php      # Dashboard utama
    ├── items.php          # Manajemen Barang (CRUD)
    ├── categories.php     # Manajemen Kategori (CRUD)
    ├── transactions.php   # Transaksi Stok (CRUD)
    └── users.php          # Manajemen User (Admin only)
```

---

## ✨ Fitur

### 3 Fitur Utama:
1. **📦 Manajemen Barang** — CRUD lengkap dengan SKU, kategori, stok, harga
2. **🏷️ Manajemen Kategori** — Organisir barang dengan kategori fleksibel
3. **🔄 Transaksi Stok** — Catat barang masuk/keluar dengan riwayat lengkap

### Sistem Role:
- **Admin** — Akses penuh: CRUD semua data + manajemen user
- **Staff** — Akses terbatas: lihat barang, catat transaksi

### Fitur Tambahan:
- Landing page modern dan menarik
- Dashboard dengan statistik real-time
- Peringatan stok menipis (≤ 5 unit)
- Pagination untuk list data
- Filter dan pencarian barang
- Konfirmasi hapus data
- Responsive design
