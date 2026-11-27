# SalimApps Perfume
## Sistem Informasi Manajemen & Penjualan Toko / Grosir Parfum
### Modern Architecture: Laravel 13 Slim Skeleton & PHP 8.5

SalimApps Perfume adalah aplikasi web komprehensif yang dirancang khusus untuk operasional **Toko Retail & Grosir Parfum**. Sistem ini mengelola inventaris bibit parfum murni (dalam satuan gram/ml/kg/kaleng), pelarut (Absolute, Solfior, Alkohol murni), botol kemasan & aksesoris, peracikan parfum kustom (*custom formulation*), Point of Sale (POS) kasir ritel, hingga penjualan grosir B2B dengan skema harga bertingkat (*wholesale tiered pricing*).

---

## 🌟 Fitur Utama (Core Modules)

1. **Katalog & Master Data Parfum**
   - Bibit parfum murni (Fragrance Oil) berdasarkan Brand Produsen (Luzi, Mane, Iberchem, CPL Aromas, dll.).
   - Fragrance Family (Woody, Floral, Fresh, Oriental, Gourmand, Fruity, dll.) & Olfactory Notes (Top, Middle, Base).
   - Bahan pelarut & campuran (Absolute, Alkohol 96%, Aquades, Fixative).
   - Botol, kemasan, & aksesoris (Spray 30ml/50ml/100ml, Roll-on 3ml/6ml/12ml, tutup, injektor).
   - Manajemen multi-satuan & konversi unit (ml, gr, pcs, lusin, kg, kaleng segel).

2. **Kasir POS & Transaksi Retail**
   - Transaksi cepat kasir toko fisik dengan barcode scanner & printer thermal (58mm/80mm).
   - Mode racik parfum langsung: bibit (ml) + campuran pelarut (ml) + pilihan botol.
   - Manajemen kas kasir (Opening Cash, Cash Drawer, Closing Shift).

3. **Penjualan Grosir B2B (Wholesale)**
   - Skema harga bertingkat (*Tiered Pricing*: Ecer, Lusinan, Grosir Karton/Kaleng Segel).
   - Manajemen pesanan grosir, termin tempo piutang, surat jalan, dan faktur invoice komersial.

4. **Inventaris & Pengurangan Bahan Otomatis (BOM / Racikan)**
   - Formula racikan standar (misal konsentrasi 1:1, 2:1, atau murni) yang otomatis memotong stok bibit, pelarut, dan botol saat transaksi terjadi.
   - Peringatan stok menipis (*low-stock threshold alert*) untuk bibit favorit.
   - Riwayat kartu stok (*stock ledger*) & stok opname.

5. **Pengadaan & Supplier (Purchasing)**
   - Purchase Order (PO) ke distributor/importer bibit parfum.
   - Penerimaan barang, penyesuaian HPP (*Cost of Goods Sold*), dan hutang usaha.

6. **Laporan & Analitik Bisnis**
   - Laporan laba kotor & margin per racikan/botol.
   - Analisis aroma terlaris (*fast-moving scents*) dan aroma slow-moving.
   - Arus kas (*cash flow*), piutang pelanggan grosir, dan hutang supplier.

7. **Katalog Publik & Online Order**
   - Halaman katalog publik aroma parfum dengan deskripsi wangi, inspirasi merek terkenal, dan rekomendasi notes.
   - Direct Order / Chat via WhatsApp Button terintegrasi.

---

## 🛠️ Tech Stack & Konvensi

* **Runtime:** PHP 8.5.x (64-bit NTS)
* **Framework:** Laravel 13.x (Streamlined Slim Skeleton di `bootstrap/app.php`)
* **Database:** MariaDB / MySQL (InnoDb, utf8mb4)
* **Frontend Admin:** Blade Layouts + Atlantis jQuery Theme (DataTables, Select2, SweetAlert, Summernote)
* **Dokumentasi Konvensi:** [`docs/CONVENTIONS.md`](docs/CONVENTIONS.md)
* **Product Requirement Document (PRD):** [`docs/PRD-Aplikasi-Toko-Grosir-Parfum.md`](docs/PRD-Aplikasi-Toko-Grosir-Parfum.md)

---

## 🚀 Panduan Menjalankan Sistem

### 1. Prasyarat Lingkungan
Pastikan PHP 8.5 dan MySQL berjalan di Laragon.

### 2. Konfigurasi Environment (`.env`)
```env
APP_NAME="SalimApps Perfume"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=salimapps_perfume
DB_USERNAME=root
DB_PASSWORD=optap2000
DB_PREFIX=sws_
```

### 3. Menjalankan Server Development
Jalankan file batch:
```cmd
dev.bat
```
Atau manual melalui terminal:
```powershell
$env:PATH = "D:\laragon\bin\php\php-8.5.12-nts-Win32-vs17-x64;" + $env:PATH
php artisan serve --port=8001
```

Akses sistem di:
- **Katalog Publik:** `http://127.0.0.1:8001/`
- **Panel Manajemen:** `http://127.0.0.1:8001/login`

---

## 📄 Lisensi
Hak Cipta &copy; 2026 SalimApps Perfume. Seluruh hak cipta dilindungi undang-undang.
