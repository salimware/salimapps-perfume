# Product Requirements Document (PRD)
## Aplikasi Sistem Informasi Manajemen Penjualan Toko & Grosir Parfum
### Brand / Sistem: SalimApps Perfume (Retail POS & B2B Wholesale System)

---

### 1. Dokumen Kontrol & Ringkasan Eksekutif

| Atribut Dokumen | Rincian |
| :--- | :--- |
| **Nama Proyek** | SalimApps Perfume (Toko & Grosir Parfum ERP/POS) |
| **Versi Dokumen** | 1.4.0 (Sprint 5 Purchasing, Supplier & HPP Auto Complete) |
| **Penyusun** | Senior Software Architect / Tech Lead (15+ YOE) & SalimApps Engineering |
| **Status Dokumen** | Under Review by Product Owner / Stakeholder |
| **Target Runtime** | PHP `8.5.x` (64-bit NTS) via Laragon (`D:\laragon\bin\php\php-8.5.12-nts-Win32-vs17-x64`) |
| **Framework Engine** | Laravel `13.x` Slim Skeleton (`bootstrap/app.php`) |
| **Database Server** | MySQL / MariaDB (InnoDB, `utf8mb4_unicode_ci`, Prefix: `sws_`) |
| **Antarmuka (UI)** | Blade Templates, Atlantis Admin UI, jQuery, DataTables, Select2, SweetAlert2 |

---

### 2. Latar Belakang & Analisis Domain Bisnis Parfum

Bisnis penjualan parfum memiliki karakteristik unik yang membedakannya secara signifikan dari bisnis retail umum (kelontong atau fashion). Operasional toko dan grosir parfum melibatkan dua model bisnis yang berjalan simultan: **Retail (Eceran & Racikan)** dan **Wholesale (Grosir Bibit Murni, Botol, & Bahan Campuran)**.

```mermaid
flowchart TD
    subgraph IndustriParfum ["Ekosistem Toko & Grosir Parfum"]
        subgraph BahanBaku ["Master Bahan Baku & Produk"]
            BB1["Bibit Parfum Murni / Fragrance Oil<br/>(Luzi, Mane, Iberchem, CPL, Bell)<br/>Satuan: ml / gr / kg / kaleng segel"]
            BB2["Pelarut & Campuran<br/>(Absolute, Solfior, Alkohol 96%, Aquades, Fixative)<br/>Satuan: ml / liter / jerigen"]
            BB3["Kemasan & Botol<br/>(Spray 30/50/100ml, Roll-on 3/6/12ml, Pump, Vial)<br/>Satuan: pcs / lusin / karton"]
            BB4["Parfum Jadi / Eau de Parfum (EDP) Siap Pakai"]
        end

        subgraph JalurTransaksi ["Jalur Transaksi"]
            JT1["POS Kasir Toko Retail<br/>- Penjualan Parfum Racikan Langsung<br/>- Penjualan Botol Jadi<br/>- Cetak Struk Thermal 58/80mm"]
            JT2["Grosir B2B / Reseller<br/>- Penjualan Kaleng Segel (500g, 1kg)<br/>- Skema Tiered Pricing (Ecer, Lusin, Karton)<br/>- Faktur Tagihan & Tempo Piutang"]
        end

        subgraph InventoryEngine ["Mesin Inventaris & Resep (BOM)"]
            IE1["BOM / Resep Racikan:<br/>1 Botol 50ml = 25ml Bibit + 25ml Absolute + 1 Botol Spray<br/>Otomatis Potong Multi-Stok Real-time"]
            IE2["Toleransi Susut / Penguapan Cairan (Evaporation Margin)"]
        end
    end

    BahanBaku --> InventoryEngine
    InventoryEngine --> JalurTransaksi
```

#### 2.1 Masalah Utama dalam Operasional Toko & Grosir Parfum
1. **Multi-Komponen pada Produk Racikan (Formula BOM / Bill of Materials):**
   Ketika pelanggan membeli 1 botol racikan parfum 50ml konsentrasi 1:1, stok yang berkurang di gudang bukan sekadar "1 botol parfum", melainkan:
   - 25 ml Bibit Parfum (misal: *Baccarat Rouge 540 by Luzi*),
   - 25 ml Pelarut (misal: *Absolute Prima*),
   - 1 pcs Botol Spray Kaca 50ml.
   Tanpa sistem racikan terpadu, pencatatan stok bibit cair dan botol selalu selisih (*selisih fisik vs sistem*).
2. **Multi-Satuan & Konversi Berat ke Volume:**
   Bibit parfum murni impor sering dibeli per kaleng segel (500 gram atau 1 kilogram), tetapi dijual eceran per mililiter (ml) atau gram (gr) dan dijual grosir per kaleng utuh. Sistem harus mendukung konversi multi-level satuan secara presisi.
3. **Skema Harga Grosir Bertingkat (Tiered / Quantity-Based Pricing):**
   Harga jual produk sangat fluktuatif berdasarkan kuantitas:
   - Beli 1 s/d 5 pcs &rarr; Harga Ecer (Retail)
   - Beli 6 s/d 11 pcs &rarr; Harga Reseller / Lusinan
   - Beli &ge; 12 pcs / 1 Karton &rarr; Harga Partai Grosir
4. **Karakteristik Olfactory & Klasifikasi Aroma:**
   Pelanggan sering mencari parfum berdasarkan preferensi aroma (*Fragrance Family*: Woody, Floral, Fresh, Citrus, Oriental, Gourmand, Spicy, Aquatics), gender (Pria, Wanita, Unisex), serta brand acuan (inspirasi wangi original: Sauvage, Black Opium, Creed Aventus, Omnia Crystal, dll.).
5. **Kecepatan Layanan Kasir (POS Latency):**
   Di outlet toko fisik saat jam ramai, kasir memerlukan navigasi full-keyboard (shortcut F1-F12), pemindaian barcode botol, pencarian wangi instan (*quick fragrance search*), dan cetak struk thermal instan (< 1 detik).

---

### 3. Profil Pengguna & Hak Akses (User Personas & RBAC)

Sistem menggunakan matriks Role-Based Access Control yang telah terintegrasi dengan middleware `permission` bawaan starterkit:

```mermaid
graph TD
    SuperAdmin["Super Admin / Owner"] -->|Full Access| AllModules["Seluruh Pengaturan, Finansial, HPP & Audit"]
    KepalaToko["Kepala Toko / Store Manager"] -->|Approval & Operasional| StoreOps["Stok Opname, Approval Diskon, Pembelian PO, Laporan Penjualan"]
    Kasir["Kasir Toko (Cashier)"] -->|Frontline POS| POSOps["Kasir POS, Racik Parfum, Buka/Tutup Kas, Struk Thermal"]
    AdminGudang["Admin Gudang / Inventory"] -->|Logistik| WhsOps["Penerimaan Barang Supplier, Mutasi Outlet, Kartu Stok, Opname"]
    SalesWholesale["Sales B2B / Grosir"] -->|B2B Sales| B2BOps["Pesanan Grosir, Surat Jalan, Piutang Pelanggan, Faktur Pajak/Non-Pajak"]
```

| Peran (Role) | Tanggung Jawab Utama | Akses Modul Kunci |
| :--- | :--- | :--- |
| **Super Admin / Owner** | Pemilik bisnis, memantau omset, margin keuntungan (gross/net margin), HPP, konfigurasi toko multi-outlet, dan log aktivitas. | Seluruh modul sistem, Laporan Finansial, Konfigurasi Sistem, User & Role Management. |
| **Store Manager** | Supervisi harian toko, approval diskon khusus, verifikasi closing kasir, dan pengawasan inventaris. | Dashboard Analytics, Manajemen Stok, Approval POS, Laporan Penjualan, Supplier PO. |
| **Kasir (Cashier)** | Melayani transaksi penjualan toko fisik, meracik parfum cepat, menerima pembayaran (Tunai, QRIS, Transfer, Debit), dan cetak nota thermal. | Modul POS Kasir, Pencarian Aroma, Buka/Tutup Kasir (Shift Drawer), Riwayat Nota Kasir. |
| **Admin Gudang (Warehouse)** | Pengelolaan stok bibit kalengan, botol dus-dusan, pelarut jerigen, pencatatan barang masuk supplier, dan stok opname. | Master Produk & Satuan, Penerimaan Barang (GRN), Penyesuaian Stok (Susut/Bocor), Mutasi Antar-Gudang. |
| **Sales Grosir (B2B)** | Melayani pelanggan partai besar, toko cabang, dan reseller luar kota; membuat penawaran harga, pesanan penjualan, dan invoice tempo. | Sales Order Grosir, Manajemen Reseller/Pelanggan B2B, Piutang Usaha, Surat Jalan (Delivery Order). |

---

### 4. Spesifikasi Fungsional Modul Aplikasi

```mermaid
mindmap
  root((SalimApps Perfume))
    1. Master Data & Katalog
      Bibit Parfum Murni
      Produsen Luzi, Mane, Iberchem, dll.
      Aroma Notes Top, Mid, Base
      Pelarut & Campuran
      Botol & Aksesoris
      Multi Satuan & Konversi
      Tiered Pricing
    2. Kasir POS Retail
      Quick Search Aroma
      Formulasi Racik Cepat
      Barcode Scanner
      Thermal Printer 58mm/80mm
      Split Payment & QRIS
      Shift Buka Tutup Kas
    3. Grosir B2B Engine
      Sales Order & Estimasi
      Faktur Invoice A4/A5
      Tempo & Piutang Usaha
      Surat Jalan Delivery Order
      Customer Reseller Matrix
    4. Inventaris & BOM Resep
      Auto Deduct Multi Bahan
      Kartu Stok Realtime
      Stok Opname & Selisih
      Toleransi Penguapan Susut
      Low Stock Alert
    5. Purchasing & Supplier
      Purchase Order PO
      Penerimaan Barang DO
      HPP Moving Average
      Hutang Dagang Supplier
    6. Finansial & Laporan
      Laba Rugi Kotor & Bersih
      Arus Kas Cashflow
      Fast Slow Moving Scents
      Laporan Piutang & Umur Hutang
    7. Web Katalog Publik
      Katalog Aroma Interaktif
      Fragrance Wheel Filter
      Order direct via WhatsApp
```

---

#### 4.1 Modul 1: Master Data Produk, Varian, & Satuan Multi-Level

##### 4.1.1 Klasifikasi Kategori Produk
1. **Bibit Parfum Murni (`fragrance_oil`):**
   - Atribut: Nama Aroma, Brand Inspirasi (e.g., *Sauvage Christian Dior*, *Baccarat Rouge 540*, *Black Opium YSL*), Produsen Bibit (*Luzi Swiss, Mane France, Iberchem Spain, CPL Aromas UK, Bell, Parfex*), Grade/Kemurnian, Fragrance Family (*Woody, Amber, Floral, Fresh, Citrus, Gourmand*), Olfactory Pyramid (Top Notes, Middle Notes, Base Notes), Karakter Gender (Pria, Wanita, Unisex).
2. **Pelarut & Aditif (`solvent_additive`):**
   - Absolute Prima, Etanol/Alkohol 96%, Aquades Destilasi, Solfior, Fixative (Pengawet wangi), Booster (Penyebar aroma).
3. **Kemasan Botol & Aksesoris (`packaging`):**
   - Botol Spray (Kaca tebal, aluminium, frosted; ukuran 15ml, 30ml, 50ml, 100ml).
   - Botol Roll-on (3ml, 6ml, 12ml).
   - Botol Pipet / Dropper, Tutup botol, Crimp pump, Corong mini, Gelas ukur, Spuit injektor.
4. **Parfum Siap Pakai (`finished_perfume`):**
   - Produk EDP/EDT/Extrait yang telah dikemas dalam botol segel brand toko.

##### 4.1.2 Sistem Multi-Satuan & Konversi Otomatis
- **Satuan Dasar (Base Unit):**
  - Cairan / Bibit: Mililiter (`ml`) atau Gram (`gr`).
  - Botol / Aksesoris: Pieces (`pcs`).
- **Satuan Sekunder (Purchase/Wholesale Unit):**
  - Kaleng Segel Produsen: 1 Kaleng = 500 gr atau 1000 gr (1 kg).
  - Jerigen Pelarut: 1 Jerigen = 5 Liter = 5.000 ml.
  - Karton Botol: 1 Karton = 12 Lusin = 144 pcs; 1 Lusin = 12 pcs.
- Rumus konversi otomatis pada setiap penerimaan barang ke satuan terkecil.

##### 4.1.3 Skema Harga Bertingkat (Tiered Pricing Matrix)
Setiap produk mendukung tabel harga dinamis:
- Level 1 (Retail Ecer): Pembelian 1 - 5 unit.
- Level 2 (Reseller / Lusin): Pembelian 6 - 23 unit (Diskon X% atau Nominal khusus).
- Level 3 (Grosir Partai / Kartonan): Pembelian &ge; 24 unit atau per jerigen/kaleng utuh.

---

#### 4.2 Modul 2: Point of Sale (POS) Kasir Toko Retail

```mermaid
sequenceDiagram
    autonumber
    actor Pelanggan
    actor Kasir
    participant POS as Terminal POS
    participant Engine as BOM Formulation Engine
    participant DB as Database (Inventory & Transaksi)
    participant Printer as Thermal Printer 58/80mm

    Pelanggan->>Kasir: Pesan Racik 50ml: Baccarat Luzi (Rasio 1:1) + Botol Kotak 50ml
    Kasir->>POS: Input/Scan: Baccarat (25ml) + Absolute (25ml) + Botol 50ml
    POS->>Engine: Kalkulasi Harga Racikan & Periksa Ketersediaan Stok
    Engine-->>POS: Total Harga Rp 85.000 (Stok Tersedia)
    Kasir->>POS: Pilih Metode Pembayaran (QRIS / Tunai Rp 100.000)
    POS->>DB: Simpan Transaksi (BEGIN TRANSACTION)
    DB->>DB: Lock & Kurangi Bibit -25ml, Absolute -25ml, Botol -1pcs
    DB->>DB: Catat Arus Kas Masuk (+Rp 85.000)
    DB->>POS: Transaksi Berhasil (COMMIT)
    POS->>Printer: Cetak Struk Nota Kasir Thermal
    POS-->>Kasir: Muncul Info Kembalian Rp 15.000 & Cash Drawer Terbuka
```

##### 4.2.1 Fitur Kasir POS:
1. **Pencarian Cepat Aroma (Quick Fragrance Finder):**
   - Cari berdasarkan: Nama bibit, alias, brand inspirasi, produsen bibit, atau scan barcode.
2. **Kalkulator Formulasi Racikan Langsung (Custom Blend Calculator):**
   - Kasir memilih:
     1. Pilihan Botol (misal: *Spray Square 50ml*),
     2. Pilihan Bibit Parfum (misal: *Luzi - Black Opium*),
     3. Rasio Racikan: Presets (*Murni 100%*, *Super 2:1*, *Standar 1:1*, *Ekonomis 1:2*, atau *Custom Input ml*),
     4. Pilihan Campuran (Absolute / Solfior).
   - Sistem secara otomatis menghitung harga total dan memvalidasi stok tiap komponen.
3. **Penyelesaian Transaksi Cepat (Fast Checkout):**
   - Shortcut keyboard: `F2` Cari Produk, `F4` Racik Parfum, `F8` Tahan Transaksi (Hold Bill), `F9` Recall Bill, `F10` Pembayaran, `Space` Bayar Pas.
4. **Metode Pembayaran Fleksibel:**
   - Tunai (Cash) dengan kalkulator uang kembali otomatis.
   - Non-Tunai: Transfer Bank, QRIS Dinamis/Statis, EDC Kartu Debit/Kredit.
   - Pembayaran Campuran (*Split Payment*: sebagian tunai, sebagian QRIS).
5. **Cetak Nota & Pengaturan Kasir:**
   - Integrasi cetak langsung ke printer thermal ESC/POS (USB/Bluetooth/LAN) ukuran 58mm atau 80mm.
   - Fitur Buka Shift Kasir (*Cash In / Modal Awal*) dan Tutup Shift (*Cash Out / Rekap Kas Akhir*).

---

#### 4.3 Modul 3: Penjualan Grosir B2B (Wholesale Orders & Invoicing)

```mermaid
stateDiagram-v2
    [*] --> Draft_Quotation: Buat Penawaran / Pesanan Grosir
    Draft_Quotation --> Confirmed_Order: Konfirmasi Pelanggan Grosir
    Confirmed_Order --> Packing_Gudang: Terbitkan Surat Perintah Ambil (Picking List)
    Packing_Gudang --> Delivery_Order: Terbitkan Surat Jalan (Barang Dikirim)
    Delivery_Order --> Invoiced: Terbitkan Faktur Tagihan (Invoice A4/A5)
    Invoiced --> Partially_Paid: Pembayaran Cicilan / Sebagian
    Partially_Paid --> Paid: Lunas
    Invoiced --> Paid: Lunas Langsung
    Paid --> [*]
```

##### 4.3.1 Kapabilitas Grosir B2B:
1. **Manajemen Akun Pelanggan Grosir:**
   - Klasifikasi pelanggan: Member Silver, Gold, Platinum, Distributor Luar Kota.
   - Pengaturan limit plafon piutang (*credit limit*) dan termin jatuh tempo (misal: COD, 7 hari, 14 hari, 30 hari).
2. **Sales Order (SO) & Quotation:**
   - Pembuatan penawaran harga resmi dengan opsi PPN / Non-PPN.
   - Peringatan sistem jika pesanan melebihi limit piutang pelanggan.
3. **Surat Jalan (Delivery Order - DO):**
   - Dokumen serah terima barang untuk ekspedisi atau kurir toko dengan nomor resi dan tracking kendaraan.
4. **Faktur Penjualan (Commercial Invoice):**
   - Format cetak A4 atau Continuous Form A5 dengan rincian per kaleng/lusin/karton.
5. **Kartu Piutang & Pengingat Tagihan:**
   - Pemantauan umur piutang (*Aging Receivables: 0-30, 31-60, >60 hari*).
   - Tombol pengiriman pesan tagihan otomatis via WhatsApp Gateway ke pemilik toko reseller.

---

#### 4.4 Modul 4: Inventaris, Formula Racikan (BOM), & Manajemen Gudang

##### 4.4.1 Aturan Pengurangan Bahan Multi-Level (Automatic BOM Deduction):
- Saat transaksi penjualan atau racikan disimpan, transaksi dieksekusi dalam database transaction berisolasi ketat (`DB::transaction()` dengan `SELECT ... FOR UPDATE`):
  ```php
  // Contoh Logika Pengurangan Stok Multi-Komponen (Pseudo-code)
  DB::transaction(function () use ($racikanData) {
      $bibit = Product::where('id', $racikanData['bibit_id'])->lockForUpdate()->first();
      $pelarut = Product::where('id', $racikanData['solvent_id'])->lockForUpdate()->first();
      $botol = Product::where('id', $racikanData['bottle_id'])->lockForUpdate()->first();

      $bibit->decrementStock($racikanData['bibit_ml'], 'Penjualan Racik Nota #' . $transaksiId);
      $pelarut->decrementStock($racikanData['solvent_ml'], 'Penjualan Racik Nota #' . $transaksiId);
      $botol->decrementStock(1, 'Penjualan Racik Nota #' . $transaksiId);
  });
  ```
- **Pencatatan Kartu Stok Detail (*Stock Ledger*):**
  Setiap pergerakan barang (Masuk Supplier, Keluar POS, Keluar Grosir, Susut Racik, Retur) tercatat abadi beserta saldo sisa dan referensi ID transaksi.

##### 4.4.2 Penanganan Susut & Penguapan Cairan (*Evaporation & Wastage Margin*):
- Bahan cair parfum memiliki sifat mudah menguap dan residu pipet/gelas ukur.
- Modul *Stock Adjustment* menyediakan klasifikasi selisih:
  1. *Susut Penguapan Normal (Toleransi 1-2%)*,
  2. *Tumpah / Pecah Botol*,
  3. *Uji Aroma / Tester Gratis Pelanggan*.

##### 4.4.3 Peringatan Stok Minimum (Low Stock & Buffer Alert):
- Notifikasi di dashboard header untuk bibit yang stoknya di bawah batas aman (*reorder point*), mencegah toko kehabisan aroma best seller.

---

#### 4.5 Modul 5: Pengadaan (Purchasing) & Manajemen Supplier

1. **Database Supplier Importer & Distributor:**
   - Profil importir bibit (misal: Agen Resmi Luzi, CPL Aromas, Distributor Botol Surabaya/Jakarta).
   - Termin pembayaran hutang dagang.
2. **Purchase Order (PO):**
   - Pengajuan pembelian barang berdasarkan data stok yang menipis.
3. **Penerimaan Barang (Goods Receipt Note - GRN):**
   - Penerimaan barang fisik dari supplier, verifikasi kondisi kaleng segel/segel botol, dan update HPP otomatis dengan metode *Moving Average Cost*.
4. **Kartu Hutang Usaha:**
   - Jadwal jatuh tempo pembayaran ke supplier dan pencatatan pembayaran hutang.

---

#### 4.6 Modul 6: Laporan Finansial, HPP, & Analitik Aroma

```mermaid
pie title Kontribusi Penjualan Fragrance Family (Contoh Laporan)
    "Woody / Amber (Sauvage, Baccarat)" : 38
    "Floral / Sweet (Black Opium, Miss Dior)" : 27
    "Fresh / Citrus (Aventus, Aqua Digio)" : 20
    "Gourmand / Vanilla (Vanilla Lace, Scancal)" : 15
```

1. **Laporan Laba Rugi Operasional:**
   - Pendapatan Bersih (Retail + Grosir) - HPP Bahan (Bibit + Pelarut + Botol) = Laba Kotor (*Gross Profit*).
   - Laba Kotor - Beban Operasional Toko (Listrik, Gaji, Sewa) = Laba Bersih (*Net Profit*).
2. **Laporan Fast-Moving vs Slow-Moving Fragrances:**
   - Analisis aroma paling laris per periode (mingguan/bulanan) untuk perencanaan kulakan bibit murni.
3. **Laporan Kas Harian & Arus Kas (Cash Flow):**
   - Rekap kas masuk per metode bayar (Tunai di laci, QRIS, Transfer Bank).
4. **Laporan Piutang & Hutang Jatuh Tempo:**
   - Daftar reseller yang mendekati atau telah melewati batas tempo pembayaran.

---

#### 4.7 Modul 7: Website Katalog Publik & Order Online via WhatsApp

1. **Katalog Aroma Interaktif Publik:**
   - Pengunjung dapat melihat daftar lengkap bibit parfum, karakter wangi (*Fragrance Wheel*), aroma notes (Top, Middle, Base), dan ketahanan wangi.
2. **Filter Pencarian Cerdas:**
   - Filter wangi berdasarkan suasana: *Kantor/Formal, Kencan/Romantis, Kasual/Santai, Olahraga/Segar, Ibadah/Non-Alkohol*.
3. **Order Generator via WhatsApp:**
   - Pengunjung memilih aroma, ukuran botol (30ml, 50ml, 100ml), dan kualitas rasio.
   - Klik "Pesan via WhatsApp" otomatis menyusun teks pesanan rapi ke nomor CS toko.

---

### 5. Arsitektur Database (Database Schema Blueprint)

Berikut rancangan tabel-tabel baru yang akan ditambahkan ke database `salimapps_perfume` (dengan prefix `sws_`) untuk mengimplementasikan modul parfum secara modular:

```mermaid
erDiagram
    sws_perfume_brands ||--o{ sws_products : manufactures
    sws_fragrance_profiles ||--o{ sws_products : classifies
    sws_units ||--o{ sws_products : base_unit
    sws_products ||--o{ sws_product_units : has_multi_units
    sws_products ||--o{ sws_product_tier_prices : has_tiered_prices
    sws_products ||--o{ sws_stock_ledgers : tracks
    sws_stock_adjustments ||--o{ sws_stock_adjustment_items : contains
    sws_products ||--o{ sws_stock_adjustment_items : adjusted
    
    sws_sales_orders ||--o{ sws_sales_order_items : contains
    sws_sales_order_items ||--o{ sws_sales_item_components : details_bom
    sws_customers ||--o{ sws_sales_orders : places
    sws_users ||--o{ sws_sales_orders : processes
    
    sws_pos_shifts ||--o{ sws_sales_orders : shifts
    sws_suppliers ||--o{ sws_purchase_orders : supplies
    sws_purchase_orders ||--o{ sws_purchase_order_items : contains
```

#### 5.1 Rincian Entitas Data Utama:

1. **`sws_perfume_brands` (Produsen Bibit & Brand Inspirasi):**
   - `id`, `name` (Luzi, Mane, Iberchem, Dior, YSL), `type` (`manufacturer` / `inspiration_brand`), `country`, `is_active`.
2. **`sws_fragrance_profiles` (Karakteristik Olfactory Aroma):**
   - `id`, `name` (Woody, Oriental, Floral, Citrus, dll.), `slug`, `description`, `icon_image`.
3. **`sws_products` (Master Produk Parfum, Botol, & Bahan):**
   - `id`, `product_code` (SKU/Barcode), `name`, `type` (`fragrance_oil`, `solvent`, `bottle`, `accessory`, `finished_perfume`), `brand_id`, `fragrance_profile_id`, `gender` (`unisex`, `male`, `female`), `top_notes`, `middle_notes`, `base_notes`, `base_unit_id`, `cost_price` (HPP), `retail_price`, `stock_quantity`, `min_stock_alert`, `image`, `is_active`.
4. **`sws_units` & `sws_product_units` (Satuan & Multi-Konversi):**
   - `sws_units`: `id`, `name`, `symbol` (`ml`, `gr`, `kg`, `pcs`, `lusin`, `karton`, `kaleng`).
   - `sws_product_units`: `id`, `product_id`, `unit_id`, `conversion_rate` (contoh: 1 kaleng = 1000 gr/ml), `price`.
5. **`sws_product_tier_prices` (Harga Bertingkat Grosir):**
   - `id`, `product_id`, `customer_type_id`, `min_qty`, `max_qty`, `unit_price`.
6. **`sws_stock_ledgers` (Kartu Riwayat Stok Detail / Buku Besar Abadi):**
   - `id`, `product_id`, `reference_type` (`pos_sale`, `wholesale_invoice`, `purchase_receive`, `adjustment`, `loss`, `opname`), `reference_id` (nullable, ID dokumen sumber), `qty_in` (decimal 14,4), `qty_out` (decimal 14,4), `balance_after` (decimal 14,4 = saldo berjalan setelah mutasi), `unit_cost` (decimal 15,4, snapshot HPP saat mutasi), `notes` (nullable), `created_by`, `created_at`, `updated_at`.
   - **Bersifat append-only:** tidak boleh ada update/delete baris ledger. Koreksi stok selalu berupa baris mutasi baru (`reference_type = adjustment`).
   - Index: `(product_id, created_at)`, `(reference_type, reference_id)`, `(created_at)`.
7. **`sws_stock_adjustments` & `sws_stock_adjustment_items` (Satu Modul Penyesuaian Stok):**
   - `sws_stock_adjustments` (header): `id`, `adjustment_no` (unik, format `ADJ-YYYYMMDDHHMMSS-RRR`), `type` (`opname`, `evaporation`, `spillage`, `tester`, `damage`, `correction`, `adjustment`), `adjustment_date`, `notes`, `status` (`draft`, `posted`), `created_by`, `timestamps`.
   - `type` sengaja **digabung dalam satu modul**, bukan modul terpisah per kasus: opname (stock count), susut/menguap (`evaporation`), tumpah (`spillage`), sampel/tester (`tester`), rusak (`damage`), perbaikan data (`correction`), dan koreksi umum (`adjustment`).
   - `sws_stock_adjustment_items` (detail): `id`, `adjustment_id`, `product_id`, `system_qty` (stok sistem saat posting), `physical_qty` (hasil hitung fisik), `diff_qty` (`physical_qty - system_qty`), `unit_cost` (snapshot HPP), `timestamps`.
   - Index: header `type`, `adjustment_date`, `status`; detail `adjustment_id`, `product_id`.
   - Setiap posting penyesuaian **wajib** menghasilkan baris `sws_stock_ledgers` (positif ⇒ `qty_in`, negatif ⇒ `qty_out`) sehingga kartu stok tetap menjadi satu-satunya sumber audit.
8. **`sws_pos_shifts` (Sesi Kasir & Cash Drawer):**
   - `id`, `user_id`, `opened_at`, `closed_at`, `opening_cash`, `closing_cash_actual`, `closing_cash_system`, `cash_difference`, `status` (`open`, `closed`).
9. **`sws_sales_orders` (Header Transaksi POS & Grosir):**
   - `id`, `order_no`, `order_type` (`retail_pos`, `wholesale_b2b`), `customer_id`, `shift_id`, `order_date`, `subtotal`, `discount_amount`, `tax_amount`, `grand_total`, `payment_method` (`cash`, `qris`, `transfer`, `split`, `credit`), `payment_status` (`paid`, `partial`, `unpaid`), `paid_amount`, `change_amount`, `due_date` (tempo), `notes`, `created_by`.
10. **`sws_sales_order_items` & `sws_sales_item_components` (Detail Item & Resep BOM):**
   - `sws_sales_order_items`: `id`, `sales_order_id`, `product_id`, `item_type` (`direct_product`, `custom_blend`), `quantity`, `unit_id`, `unit_price`, `subtotal`.
   - `sws_sales_item_components`: `id`, `sales_order_item_id`, `component_product_id` (bibit_id / solvent_id / bottle_id), `qty_used`, `cost_price_at_sale`.
11. **`sws_suppliers`, `sws_purchase_orders`, `sws_purchase_order_items`:**
    - Manajemen rantai pasok kulakan bibit parfum dari distributor.

---

### 6. Standar Rekayasa Perangkat Lunak (Technical & Engineering Guidelines)

Sebagai Senior Software Architect, implementasi kode pada sistem ini **wajib** mematuhi standar berikut:

#### 6.1 Strict Typing & PHP 8.5 Best Practices
- Setiap file Service, Helper, dan Controller baru wajib menggunakan `declare(strict_types=1);`.
- Gunakan konstruktor properti promotion dan return type eksplisit:
  ```php
  declare(strict_types=1);

  namespace App\Services;

  use App\Models\Product;
  use Illuminate\Support\Facades\DB;

  class FormulationService
  {
      public function calculateBlendPrice(Product $bibit, Product $solvent, Product $bottle, float $bibitRatio): array
      {
          // ...
      }
  }
  ```

#### 6.2 Transactional Integrity & Concurrency Control
- Seluruh pengurangan stok dan manipulasi saldo piutang/kas **wajib** berada di dalam `DB::transaction()`.
- Hindari *race conditions* saat dua kasir menjual bibit yang sama secara bersamaan dengan menggunakan `lockForUpdate()` pada model produk.

#### 6.3 Separation of Concerns (Service Layer Pattern)
- Controller hanya bertugas menerima request, memanggil validator, meneruskan ke Service Class, dan mengembalikan view atau JSON response (*Thin Controller*).
- Logika bisnis ditempatkan pada domain service terdedikasi:
  - `App\Services\POSService` &rarr; Alur kasir retail, hold bill, dan cetak struk ESC/POS.
  - `App\Services\WholesaleService` &rarr; Alur grosir B2B, surat jalan, dan faktur tempo.
  - `App\Services\InventoryService` &rarr; Alur mutasi stok, konversi satuan, dan BOM breakdown.
  - `App\Services\AccountingService` &rarr; Alur arus kas, buku besar, piutang, dan HPP.

#### 6.4 Keamanan Data & Anti-Injection
- Mengacu pada [`docs/CONVENTIONS.md`](CONVENTIONS.md):
  - DataTables sorting kolom selalu melalui *whitelist index*.
  - Sanitasi input pencarian aroma dan pembersihan XSS pada editor catatan order.
  - Verifikasi hak akses route menggunakan middleware `permission:menu-...`.

---

### 7. Roadmap Pelaksanaan Pengembangan (Development Phasing)

Pengembangan sistem dibagi menjadi 6 Sprint terstruktur agar progres dapat dipantau dan diuji secara berkala:

```mermaid
gantt
    title Roadmap Implementasi SalimApps Perfume
    dateFormat  YYYY-MM-DD
    section Sprint 1
    Setup Master Data & Multi-Unit       :s1, 2026-11-28, 5d
    section Sprint 2
    Mesin Inventaris & Resep BOM        :s2, after s1, 5d
    section Sprint 3
    Terminal POS Kasir & Struk Thermal  :s3, after s2, 6d
    section Sprint 4
    Engine Penjualan Grosir B2B & Tempo :s4, after s3, 5d
    section Sprint 5
    Purchasing, Supplier & HPP Auto     :s5, after s4, 4d
    section Sprint 6
    Laporan Finansial & Web Katalog     :s6, after s5, 5d
```

| Tahapan (Sprint) | Ruang Lingkup Pengerjaan | Luaran Utama (Deliverables) |
| :--- | :--- | :--- |
| **Sprint 1: Master Data & Multi-Unit** | Migrasi tabel database master: Brands, Olfactory Profiles, Satuan, Produk, dan Tiered Price. CRUD di panel admin. | Admin dapat mengelola master bibit, produsen, botol, dan tabel konversi satuan. |
| **Sprint 2: Mesin Inventaris & BOM** | `sws_stock_ledgers` (kartu stok append-only), satu modul penyesuaian stok (`sws_stock_adjustments` + items, `type`: opname/susut/tumpah/tester/rusak/koreksi), `InventoryService` (mutasi atomik + `lockForUpdate`, konversi satuan dasar, low-stock alert), `FormulationService` (preset rasio bibit:pelarut Murni 1:0, Super 2:1, Standar 1:1, Ekonomis 1:2, kustom; kalkulasi HPP & harga jual; konsumsi multi-komponen). UI admin: Kartu Stok, Penyesuaian Stok, Kalkulator Racikan. | Pengurangan multi-stok (bibit + pelarut + botol) terverifikasi berjalan atomik dan akurat; stok tidak pernah minus; semua mutasi teraudit di kartu stok. |
| **Sprint 3: Kasir POS Retail** | Antarmuka kasir toko cepat, pencarian wangi instan, kalkulator racikan, split payment, dan integrasi cetak struk thermal ESC/POS. | Kasir dapat melayani penjualan eceran & racikan parfum dengan waktu transaksi < 30 detik. |
| **Sprint 4: Grosir B2B & Piutang** | Modul Sales Order grosir, surat jalan (DO), faktur komersial A4/A5, termin tempo piutang, dan kartu piutang reseller. | Penjualan partai besar/kalengan berjalan dengan kontrol plafon kredit piutang. |
| **Sprint 5: Purchasing & Supplier** | Modul Purchase Order, Penerimaan Barang (GRN), pencatatan hutang dagang, dan update HPP otomatis. | Stok kaleng dan botol dapat di-restock dari supplier dengan perhitungan HPP akurat. |
| **Sprint 6: Laporan & Katalog Publik** | Dashboard laba rugi, laporan aroma terlaris (*fast-moving*), arus kas, serta pembaruan katalog publik aroma parfum + WhatsApp order. | Pemilik toko memiliki laporan keuangan lengkap, dan pelanggan online dapat memesan via web. |

---

### 8. Kriteria Penerimaan & Verifikasi (Acceptance Criteria)

1. **Akurasi Stok Racikan (Zero Inventory Leakage):**
   - Transaksi 1 botol racikan 30ml (15ml bibit + 15ml pelarut + 1 botol) **harus** mengurangi saldo masing-masing komponen di tabel `sws_products` secara tepat dan tercatat di `sws_stock_ledgers`.
2. **Kinerja Kasir POS (High Speed):**
   - Pencarian bibit dari database 1.000+ aroma merespons dalam waktu < 200ms.
   - Eksekusi transaksi kasir hingga struk tercetak memakan waktu < 2 detik.
3. **Pemberlakuan Harga Grosir Otomatis:**
   - Input kuantitas 12 botol otomatis mengaplikasikan harga grosir Level 3 tanpa memerlukan intervensi manual kasir.
4. **Preservasi Arsitektur Starterkit:**
   - Seluruh modul baru mematuhi konvensi Laravel 13 Slim Skeleton (`bootstrap/app.php`), PHP 8.5 typed code, dan layout Atlantis Admin jQuery tanpa merusak fitur bawaan (Users, CMS, Logs, File Manager).

---

### 9. Changelog Teknis per Sprint (Log Penambahan & Perubahan Sistem)

Setiap penambahan, perubahan, atau refactor pada sistem **wajib** dicatat di bagian ini pada akhir sprint terkait, agar riwayat arsitektur dapat diaudit kapan saja.

### Sprint 1 — Master Data & Multi-Unit
**Tanggal:** 2026-11-28 · **Commit:** `da07913`, `61f1380`

| Kategori | Perubahan |
| :--- | :--- |
| Migrasi | `perfume_brands`, `fragrance_profiles`, `units`, `products`, `product_units`, `product_tier_prices` (split modular, prefix `sws_`). |
| Model | `PerfumeBrand`, `FragranceProfile`, `Unit`, `Product`, `ProductUnit`, `ProductTierPrice` — `declare(strict_types=1)`, `casts()`, dan `getDataTable()` dengan whitelist kolom. |
| Seeder | `PerfumeConfigSeeder`, `PerfumeMasterSeeder` (satuan, 8 profil aroma, 13 brand, 12 produk contoh, konversi kaleng/lusin/karton, tier price, permission menu admin). |
| Controller | `Perfume\BrandController`, `FragranceProfileController`, `UnitController`, `ProductController` (+ `quickSearch`, metrics). |
| View | `backend/perfume/{brand,profile,unit,product}` (Atlantis, DataTables server-side, filemanager picker untuk logo/gambar). |
| Lang | `perfume.php` & `sidebar.php` (id/en); entri katalog menu di `Menu.php`. |
| Route | Grup admin produk/brand/fragrance-profile/unit dengan middleware `permission:menu-*`; PK terenkripsi `Crypt`, proteksi CSRF. |
| Test | `tests/Feature/PerfumeCatalogSprint1Test.php` — 9 kasus. Total suite 65 lulus / 1154 assertions. |

### Sprint 2 — Mesin Inventaris & BOM
**Tanggal:** 2026-11-30 · **Commit:** `5597d36`

| Kategori | Perubahan |
| :--- | :--- |
| Migrasi | **Baru** `stock_ledgers` — kartu stok append-only (`qty_in`, `qty_out`, `balance_after`, `unit_cost`, `reference_type`, `reference_id`), index `(product_id, created_at)` & `(reference_type, reference_id)`. **Baru** `stock_adjustments` (`adjustment_no` unik `ADJ-YYYYMMDDHHMMSS-RRR`, `type`, `adjustment_date`, `notes`, `status`, `created_by`) + `stock_adjustment_items` (`adjustment_id`, `product_id`, `system_qty`, `physical_qty`, `diff_qty`, `unit_cost`). |
| Keputusan Desain | Hanya **satu** modul penyesuaian (tidak ada modul opname terpisah). Penyebab selisih dibedakan lewat kolom `type`: `opname`, `evaporation` (susut/menguap), `spillage` (tumpah), `tester` (sampel), `damage` (rusak), `correction` (perbaikan data), `adjustment` (koreksi umum). Ledger tidak pernah di-update/di-delete. |
| Keputusan Desain | **Rasio selalu ditulis `bibit : pelarut`.** Preset: `pure` = Murni 1:0 (100% bibit), `super` = Super 2:1, `standard` = Standar 1:1, `economy` = Ekonomis 1:2, plus `custom`. |
| Service | **Baru** `App\Services\InventoryService`: `stockIn()`, `stockOut()`, `applyMutation()`, `bulkMutate()` (atomik satu `DB::transaction`), `convertToBaseUnit()` (via `product_units.multiplier`), `stockInByUnit()`, `stockOutByUnit()`, `adjustStock()`, `checkAvailability()`, `hasStock()`, `getLowStockProducts()`, `getLowStockCount()`, `getLedger()`. Semua mutasi memakai `Product::lockForUpdate()` dan **menolak stok minus**. |
| Service | **Baru** `App\Services\FormulationService`: `presetRatios()`, `calculateComposition()`, `calculateBlendPrice()` (HPP bibit + pelarut + botol, markup, margin), `consumeComponents()` (potong multi-komponen atomik via `bulkMutate()`), `simulateBlend()` (read-only + cek ketersediaan), `resolveRatio()`. Konstanta `RATIO_*`. |
| Model | **Baru** `StockLedger`, `StockAdjustment`, `StockAdjustmentItem` (strict types, `casts()`, relasi, `StockAdjustment::getDataTable()` dengan whitelist kolom + filter `type`). |
| Controller | **Baru** `Perfume\StockLedgerController` (index, `getLedgers`, `getLowStock`, `getMetrics`), `StockAdjustmentController` (index, `getAdjustments`, `showForm`, `save` — validasi server-side + posting dalam `DB::transaction`), `FormulationController` (index, `simulate`, `consume`). |
| View | **Baru** `backend/perfume/inventory/stock-ledger/index`, `inventory/adjustment/index`, `inventory/adjustment/form` (multi-item dinamis, selisih real-time), `inventory/formulation/index` (kalkulator racikan + tombol proses potong stok). |
| Route | `/admin/inventory/stock-ledger[/datatables|/metrics|/low-stock]`, `/admin/inventory/adjustments[/add|/datatables|/metrics|/save]`, `/admin/inventory/formulation[/simulate|/consume]` — middleware `permission:menu-inventory|menu-product`. |
| Menu & Hak Akses | `menu-inventory` (grup **Katalog Produk**) dengan submenu Kartu Stok, Penyesuaian Stok, Kalkulator Racikan; permission `access_inventory`; didaftarkan ke grup admin (Super Admin `user_group_id = 1` bypass). |
| Lang | `perfume.php` (id/en): label tipe penyesuaian, referensi ledger, kolom, pesan sukses/error. `sidebar.php` (id/en): label menu inventaris. |
| Test | **Baru** `tests/Feature/InventoryEngineTest.php` — 9 kasus: acceptance PRD racikan 30ml (bibit −15, pelarut −15, botol −1), skala Super 2:1, Murni tanpa pelarut, HPP/margin, rollback saat stok kurang, akses view admin, endpoint DataTables, posting opname, low-stock query. Total suite **74 lulus / 1202 assertions**. |
| Kontrak untuk Sprint Berikut | POS (Sprint 3) dan Grosir (Sprint 4) wajib memanggil `InventoryService::stockOut()` / `FormulationService::consumeComponents()` untuk setiap penjualan dengan `reference_type = pos_sale` / `wholesale_invoice`; **dilarang** menulis `products.stock_quantity` secara langsung. Purchasing (Sprint 5) memakai `stockIn()` dengan `reference_type = purchase_receive`. |
| Catatan Teknis | Middleware table-prefix starterkit hanya menulis ulang identifier ber-backtick, sehingga subquery agregat dengan alias mentah tidak konsisten di `getDataTable()`. Konvensi: **hindari subquery agregat ber-alias mentah di DataTables**; hitung agregat lewat query kedua atau `pluck` terpisah. |

### Sprint 3 — Kasir POS Retail & Struk Thermal
**Tanggal:** 2026-11-30 · **Commit:** `f2eef4a` · **Status:** Selesai (Tested & Verified)

| Kategori | Perubahan |
| :--- | :--- |
| Migrasi Database | **Baru** `2026_11_30_000003_create_sales_and_pos_tables.php` membuat 5 tabel penjualan: `pos_shifts` (sesi kasir & laci kas), `sales_orders` (header transaksi retail & grosir), `sales_order_items` (baris transaksi produk/racikan), `sales_item_components` (detail BOM racikan & snapshot HPP), `pos_payments` (multi-metode pembayaran tunai/qris/transfer/split). |
| Keputusan Desain | **Skema Tunggal POS & Grosir B2B:** `sales_orders` dan `sales_order_items` dirancang untuk melayani penjualan POS retail (`order_type = retail_pos`) maupun grosir B2B (`order_type = wholesale_b2b` pada Sprint 4), sehingga satu sumber kebenaran untuk laporan finansial Sprint 6. |
| Keputusan Desain | **Pencatatan Resep BOM di Penjualan:** Setiap racikan parfum otomatis memecah kebutuhan bahan ke tabel `sales_item_components` (snapshot HPP & qty_used), mencatat kartu stok append-only per komponen, dan mengunci stok dengan `lockForUpdate()`. |
| Keputusan Desain | **Void Transaksi (Pembatalan Nota):** Pembatalan nota tidak menghapus data melainkan menandai status `void` dan membalik mutasi stok secara atomik menggunakan `InventoryService::reverseReference()` dengan tipe `reversal`, menjaga kartu stok tetap append-only. |
| Service | **Baru** `App\Services\SalesService`: `createSale()` (transaksi multi-item, direct & blend, split payment, kalkulasi kembalian otomatis), `voidSale()` (pembatalan nota & reversal stok), `applyLine()` (`applyDirectLine()` & `applyBlendLine()`), `resolveUnitPrice()` (evaluasi harga tier grosir otomatis), `generateOrderNo()` (format `POS-YYYYMMDDHHMMSS-RRRR`). |
| Service | **Baru** `App\Services\PosShiftService`: `openShift()` (validasi 1 kasir 1 shift aktif, modal awal), `getActiveShift()`, `closeShift()` (rekonsiliasi kas: modal awal + penjualan tunai - kembalian vs kas fisik kasir, hitung selisih kas), `getShiftSummary()`. |
| Service | **Pembaruan** `App\Services\InventoryService`: Ditambahkan method `reverseReference()` dan konstanta `REF_REVERSAL = 'reversal'` untuk mendukung pengembalian stok saat nota dibatalkan tanpa melanggar prinsip append-only. |
| Model | **Baru** `PosShift`, `SalesOrder`, `SalesOrderItem`, `SalesItemComponent`, `PosPayment` — `declare(strict_types=1)`, native `casts()`, dan relasi Eloquent lengkap. |
| Controller | **Baru** `Perfume\PosController`: `index()` (terminal kasir), `searchProducts()` (pencarian wangi instan), `simulateBlend()` (kalkulator racik live), `checkout()` (eksekusi penjualan), `orders()` & `getOrder()` (riwayat & detail nota), `voidOrder()` (void kasir), `receipt()` (cetak struk). |
| Controller | **Baru** `Perfume\PosShiftController`: `current()`, `open()`, `close()`, `summary()`. |
| View | **Baru** `resources/views/backend/perfume/pos/index.blade.php`: Antarmuka kasir cepat dengan shortcut keyboard (`F2` Cari, `F4` Racik, `F8` Tahan, `F9` Recall, `F10` Bayar), modal racik custom parfum, modal pembayaran split, modal buka/tutup shift kasir, dan riwayat nota. |
| View | **Baru** `resources/views/backend/perfume/pos/receipt.blade.php`: Layout struk nota thermal 58mm / 80mm ESC/POS compatible dengan auto-print `window.print()`. |
| Route | 12 endpoint POS terdaftar di `/admin/pos/*` dan `/admin/pos/shift/*` di bawah middleware `permission:menu-pos|menu-inventory`. |
| Menu & Hak Akses | Menu `menu-pos` ("Kasir POS Retail") didaftarkan di sidebar level general (`Menu.php`), seeder, dan permission live database. |
| Lang | Ditambahkan 28+ string bahasa kasir POS di `perfume.php` dan `sidebar.php` (id & en). |
| Test | **Baru** `tests/Feature/PosTerminalSprint3Test.php` — 6 test case lengkap (siklus shift kasir, rekonsiliasi kas fisik, checkout produk langsung, checkout racikan BOM multi-komponen, void nota & pemulihan kartu stok reversal, akses view & search). **Total full test suite: 80 passed (1243 assertions).** |

### Sprint 4 — Grosir B2B, Surat Jalan (DO), Tempo & Aging Piutang
**Tanggal:** 2026-11-30 · **Status:** Selesai (Tested & Verified)

| Kategori | Perubahan |
| :--- | :--- |
| Migrasi Database | **Baru** `2026_11_30_000004_create_wholesale_and_receivable_tables.php` menambahkan kolom plafon kredit dan termin pada `sws_customers` (`credit_limit`, `payment_terms_days`, `current_debt`), rincian pengiriman & tempo pada `sws_sales_orders` (`due_date`, `shipping_address`, `expedition`, `tracking_no`, `shipping_cost`), serta membuat tabel `sws_delivery_orders` (header surat jalan), `sws_delivery_order_items` (detail kuantitas surat jalan), dan `sws_receivable_payments` (riwayat cicilan pelunasan piutang). |
| Keputusan Desain | **Validasi Plafon Kredit Ketat:** Pembuatan pesanan grosir memvalidasi sisa limit kredit pelanggan (`current_debt + unpaid_amount <= credit_limit`). Bila melampaui limit, sistem memblokir order secara otomatis kecuali jika checkbox otorisasi manajerial `allow_overlimit` dicentang. |
| Keputusan Desain | **Pengurangan Inventaris Append-Only:** Seluruh pesanan grosir memotong stok menggunakan `InventoryService::stockOut()` dengan referensi `wholesale_invoice`. Pembatalan/void faktur mengembalikan stok ke gudang melalui `InventoryService::reverseReference()` dengan tipe `reversal`, memastikan kartu stok tidak pernah diubah atau dihapus secara manual. |
| Keputusan Desain | **Surat Jalan (DO) Terpisah dari Faktur:** Pengiriman barang didokumentasikan lewat entitas Delivery Order tersendiri sehingga mendukung pengiriman bertahap (partial delivery), merekam identitas pengemudi/kurir, armada plat nomor, serta no resi ekspedisi kargo. |
| Keputusan Desain | **Aging Receivables 4 Kelompok Standar:** Pemantauan piutang dikelompokkan ke dalam 4 bracket akuntansi: Belum Jatuh Tempo (Lancar), 1 - 30 Hari Menunggak, 31 - 60 Hari Menunggak, dan > 60 Hari Menunggak. Pembayaran cicilan dicatat pada `sws_receivable_payments` dan disinkronkan ke `sws_pos_payments` untuk konsistensi rekonsiliasi kas/bank. |
| Service | **Baru** `App\Services\WholesaleService`: `createWholesaleOrder()` (transaksi multi-item B2B, diskon, PPN, ongkos kirim, validasi kredit, potongan stok append-only), `createDeliveryOrder()` (penerbitan DO dari SO & update status pengiriman), `cancelWholesaleOrder()` (pembatalan faktur & reversal stok atomik), `generateWholesaleOrderNo()` (format `SO-YYYYMMDDHHMMSS-RRRR`), `generateDeliveryOrderNo()` (format `DO-YYYYMMDDHHMMSS-RRRR`). |
| Service | **Baru** `App\Services\ReceivableService`: `recordPayment()` (pencatatan cicilan piutang bertahap dari `unpaid` -> `partial` -> `paid`, sinkronisasi saldo piutang pelanggan), `getAgingReport()` (kalkulasi 4 bracket umur piutang per pelanggan dan total perusahaan), `getCustomerReceivableSummary()` (kartu pembantu piutang reseller), `buildWhatsAppReminder()` (otomatisasi template pesan penagihan ramah via WhatsApp API link). |
| Model | **Baru** `DeliveryOrder`, `DeliveryOrderItem`, `ReceivablePayment` — `declare(strict_types=1)`, native `casts()`, relasi lengkap ke pesanan, produk, pelanggan, dan user. Pembaruan `Customer` (`getRemainingCreditLimit()`, `isCreditBlocked()`, relasi `salesOrders()`, `receivablePayments()`) dan `SalesOrder` (`getRemainingBalanceAttribute()`, `isOverdue()`, relasi `deliveryOrders()`, `receivablePayments()`). |
| Controller | **Baru** `Perfume\WholesaleOrderController` (index, datatables, metrics, form, save, show, invoice, cancel). **Baru** `Perfume\DeliveryOrderController` (index, datatables, form, save, print). **Baru** `Perfume\ReceivableController` (index, customer, pay, reminder). |
| View | **Baru** `backend/perfume/wholesale/order/index.blade.php`: Daftar faktur grosir dengan 4 widget metrik (total pesanan, total omset, total piutang, tagihan jatuh tempo) dan DataTables server-side. |
| View | **Baru** `backend/perfume/wholesale/order/form.blade.php`: Antarmuka penerbitan faktur grosir (SO), perhitungan subtotal/diskon/PPN/ongkir/DP, pengecekan plafon kredit real-time, dan deteksi otomatis tanggal jatuh tempo berdasarkan termin hari pelanggan. |
| View | **Baru** `backend/perfume/wholesale/order/show.blade.php`: Halaman rincian faktur grosir, daftar riwayat surat jalan (DO), riwayat pembayaran cicilan, dan modal cepat catat pelunasan piutang. |
| View | **Baru** `backend/perfume/wholesale/order/invoice.blade.php`: Faktur komersial siap cetak A4 portrait standar B2B dengan kop usaha, rekening bank transfer, dan kolom stempel tanda tangan. |
| View | **Baru** `backend/perfume/wholesale/delivery/index.blade.php`: Daftar seluruh surat jalan (DO) dengan filter & status ekspedisi pengiriman. |
| View | **Baru** `backend/perfume/wholesale/delivery/form.blade.php`: Form penerbitan Surat Jalan pengiriman dari Sales Order grosir. |
| View | **Baru** `backend/perfume/wholesale/delivery/print.blade.php`: Dokumen cetak Surat Jalan A4 portrait untuk sopir kargo/kurir dan tanda tangan serah terima gudang. |
| View | **Baru** `backend/perfume/wholesale/receivable/index.blade.php`: Laporan Aging Piutang Reseller dengan 4 kartu ringkasan umur piutang dan rekapitulasi per pelanggan reseller. |
| View | **Baru** `backend/perfume/wholesale/receivable/customer.blade.php`: Kartu Pembantu Piutang Pelanggan (Statement of Account), daftar tagihan terbuka, modal catat cicilan, dan tombol pengingat tagihan via WhatsApp. |
| Route | 17 endpoint B2B Grosir, DO, dan Piutang terdaftar di `/admin/wholesale/*` di bawah middleware `permission:menu-wholesale|menu-inventory`. |
| Menu & Hak Akses | Menu `menu-wholesale` ("Grosir & Piutang B2B") dengan submenu Pesanan Penjualan (SO), Surat Jalan (DO), dan Piutang & Aging didaftarkan di sidebar level general (`Menu.php`), seeder `PerfumeMasterSeeder.php`, dan grup admin `user_group_id = 1`. |
| Lang | Ditambahkan 20+ string bahasa Grosir B2B, Delivery Order, Plafon Kredit, dan Aging Bracket di `resources/lang/{id,en}/perfume.php` dan `resources/lang/{id,en}/sidebar.php`. |
| Test | **Baru** `tests/Feature/WholesaleSprint4Test.php` — 7 kasus pengujian fitur grosir: pemotongan stok kartu stok `wholesale_invoice`, validasi limit plafon kredit reseller, penerbitan Surat Jalan (DO), pembayaran cicilan piutang bertahap (`unpaid` -> `partial` -> `paid`), pembatalan faktur dan reversal stok kartu stok `reversal`, laporan aging piutang, dan akses seluruh view/route. **Total full test suite: 87 passed (1296 assertions).** |

#### Update Sprint 5 (Purchasing, Supplier Management, Goods Receipt Notes, Accounts Payable & Moving Average Cost HPP) — 1 Desember 2026 (v1.4.0)

| Komponen | Rincian Perubahan / Penambahan |
| :--- | :--- |
| **Database Migration** | `database/migrations/2026_12_01_000001_create_purchasing_and_payable_tables.php` membuat 6 tabel terintegrasi: `sws_suppliers` (profil importir bibit/distributor/pabrik botol, termin pembayaran, rekening bank, saldo hutang berjalan), `sws_purchase_orders` (dokumen pesanan pembelian ke supplier), `sws_purchase_order_items` (rincian kuantitas pesan & terima), `sws_goods_receipts` (faktur penerimaan fisik GRN, referensi SJ & invoice supplier, status bayar), `sws_goods_receipt_items` (detail barang masuk, kondisi segel fisik, lot/batch, harga beli), dan `sws_payable_payments` (buku pengeluaran kas pembayaran hutang dagang). |
| **Models** | Ditambahkan 6 Eloquent models dengan PHP 8.5 strict types dan typed casts: `App\Models\Supplier`, `PurchaseOrder`, `PurchaseOrderItem`, `GoodsReceipt`, `GoodsReceiptItem`, dan `PayablePayment`. Menangani relasi supplier ledger, foreign keys, helper status penerimaan, dan kalkulasi remaining debt. |
| **Inventory Engine & HPP Auto** | Implementasi rumus Moving Average Cost (HPP) otomatis pada `PurchasingService::createGoodsReceipt()`: `New HPP = ((Stok Berjalan * HPP Saat Ini) + (Qty Masuk * Harga Satuan Masuk)) / (Stok Berjalan + Qty Masuk)`. Mutasi stok barang masuk otomatis dicatat append-only di kartu stok (`StockLedger`) dengan `reference_type = purchase_receive`. Fitur pembatalan GRN (`cancelGoodsReceipt`) mengembalikan stok melalui mutasi reversal kartu stok dan mengurangi saldo hutang supplier. |
| **Service Layer** | **Baru** `App\Services\PurchasingService` (penerbitan PO, pembatalan PO, verifikasi penerimaan GRN, kalkulasi HPP, asisten restock cerdas barang di bawah minimum alert) dan `App\Services\PayableService` (pencatatan pembayaran hutang faktur, laporan umur hutang / aging payables 4 bracket akuntansi standar: Lancar, 1-30 hari, 31-60 hari, >60 hari, serta buku pembantu hutang supplier / statement of account). |
| **Controllers & Routes** | Ditambahkan 4 Controller di `App\Http\Controllers\Perfume`: `SupplierController`, `PurchaseOrderController`, `GoodsReceiptController`, dan `PayableController`. Mendaftarkan 27 rute baru di bawah `/admin/purchasing/*` dilindungi middleware permission `menu-purchasing\|menu-inventory`. |
| **Antarmuka (Views)** | Ditambahkan 10 template Blade responsif di `resources/views/backend/perfume/purchasing/`: `supplier/index.blade.php` (rekap pemasok & widget hutang), `supplier/form.blade.php`, `po/index.blade.php`, `po/form.blade.php` (termasuk tombol asisten restock low-stock otomatis), `po/show.blade.php`, `po/print.blade.php` (format cetak PO A4 resmi), `grn/index.blade.php`, `grn/form.blade.php` (penerimaan fisik mandiri atau dari PO, pemilihan termin/DP), `grn/show.blade.php` (rincian & modal bayar hutang), `grn/print.blade.php` (surat tanda terima gudang), `payable/index.blade.php` (dashboard aging report 4 bucket), dan `payable/supplier.blade.php` (buku pembantu hutang per supplier). |
| **Menu & Hak Akses** | Menu `menu-purchasing` ("Pengadaan & Pembelian") dengan submenu Pemasok / Supplier, Pesanan Pembelian (PO), Penerimaan Barang (GRN), dan Hutang Dagang & Aging didaftarkan di sidebar level general (`Menu.php`), seeder `PerfumeMasterSeeder.php`, dan grup admin `user_group_id = 1`. |
| **Lang** | Ditambahkan string translasi pengadaan, supplier, PO, GRN, dan hutang dagang di `resources/lang/{id,en}/perfume.php` dan `resources/lang/{id,en}/sidebar.php`. |
| **Test** | **Baru** `tests/Feature/PurchasingSprint5Test.php` — 6 kasus pengujian menyeluruh: CRUD supplier & toggle status, siklus hidup PO & pembatalan, penerimaan fisik GRN dengan pembuktian matematis kalkulasi Moving Average Cost HPP & kartu stok masuk, pembatalan GRN dengan reversal stok & pengurangan hutang, pencatatan pembayaran hutang cicilan & aging report, serta akses seluruh 13 view & print routes. **Total full test suite: 93 passed (1372 assertions).** |

#### Update Sprint 6 (Laporan Finansial, Analisis Laba Rugi Racikan, Audit Mutasi Stok, & Web Katalog Publik Aroma) — 1 Desember 2026 (v1.5.0)

| Komponen | Rincian Perubahan / Penambahan |
| :--- | :--- |
| **Financial & Report Service** | **Baru** `App\Services\ReportService`: <br>1. `getProfitAndLossReport()`: Mengonsolidasikan seluruh transaksi dari POS retail dan grosir B2B, menghitung omset bruto, diskon, PPN, omset neto, HPP riil bahan racikan (bibit + pelarut + botol) dan produk jadi, Laba Kotor (*Gross Profit*), margin keuntungan (%), analisis performa per kanal penjualan (*retail_pos* vs *wholesale_b2b*), rekapitulasi harian (*daily trend*), dan realisasi kas per metode bayar.<br>2. `getTopSellingFragrancesReport()`: Mengagregasikan kuantitas dan omset bibit parfum murni yang terjual baik sebagai produk langsung maupun komponen dalam racikan custom blend kasir POS, memetakan preferensi keluarga aroma (*Olfactory Family Distribution*: Floral, Woody, Oriental, Citrus, Gourmand, Fresh Aquatic).<br>3. `getCashFlowReport()`: Merekam arus kas masuk (*Inflow*: POS Retail dan cicilan piutang reseller) vs arus kas keluar (*Outflow*: pembayaran hutang ke supplier) serta surplus/defisit bersih per hari dan periode.<br>4. `getStockMovementAuditReport()`: Menyajikan ringkasan mutasi masuk/keluar kartu stok append-only per tipe transaksi (`pos_sale`, `wholesale_invoice`, `purchase_receive`, `stock_adjustment`, `reversal`). |
| **Report Controller & Ekspor CSV** | **Baru** `App\Http\Controllers\Perfume\ReportController`: Menangani 4 halaman laporan di panel admin dan endpoint streaming ekspor CSV UTF-8 dengan BOM untuk Excel (`/admin/reports/export/{type}`) untuk Laba Rugi, Best Sellers, Arus Kas, dan Audit Stok. |
| **Web Katalog Publik & WhatsApp Order** | **Baru** `App\Http\Controllers\Frontend\PerfumeCatalogController`: <br>1. `/katalog`: Halaman katalog publik responsif dan mewah dengan filter multi-kriteria (pencarian kata kunci, brand produsen bibit, keluarga aroma/olfactory profile, target gender pria/wanita/unisex, dan tipe produk bibit/parfum jadi), paginasi elegan, dan tombol pemesanan langsung via WhatsApp.<br>2. `/katalog/{slug}`: Halaman profil aroma detail yang menampilkan Piramida Aroma interaktif (*Top Notes*, *Heart/Middle Notes*, *Base Notes*), karakter wangi, tabel harga grosir berjenjang (*Tiered Prices*), stok tersedia, rekomendasi aroma serupa dalam keluarga wangi yang sama, dan tombol pemesanan WhatsApp dengan teks format otomatis (*pre-filled order format*).<br>3. `/katalog/api/search`: Endpoint JSON live autocomplete search untuk integrasi pencarian cepat produk parfum. |
| **Antarmuka Panel Admin (Views)** | Ditambahkan 4 template Blade laporan modern di `resources/views/backend/perfume/reports/`: `profit_loss.blade.php` (4 widget metrik finansial, perbandingan performa kasir retail vs grosir B2B, rekap laba harian, dan tabel transaksi), `best_sellers.blade.php` (kartu persentase distribusi keluarga aroma, tabel peringkat bibit terlaris dengan badge #1, #2, #3 crown), `cash_flow.blade.php` (kartu inflow, outflow, net cash flow, rincian sumber penerimaan kas, dan tabel arus kas harian), dan `stock_audit.blade.php` (rekap mutasi per tipe aktivitas dan riwayat log mutasi stok lengkap). |
| **Antarmuka Publik (Views)** | Ditambahkan 2 template Blade katalog publik di `resources/views/frontend/perfume/`: `catalog.blade.php` dan `show.blade.php` yang terintegrasi dengan layout `main.blade.php`, SEO generator, dan tombol chat WhatsApp dinamis berdasarkan konfigurasi nomor toko. |
| **Menu & Hak Akses** | Menu `menu-reports` ("Laporan & Analisis") dengan 4 submenu (Laba Rugi & Margin, Aroma Terlaris, Arus Kas Operasional, dan Audit Mutasi Stok) didaftarkan di `app/Helpers/Menu.php`, hak akses `menu-reports` di `PerfumeMasterSeeder.php`, dan grup admin `user_group_id = 1`. |
| **Lang** | Ditambahkan string translasi menu laporan, metrik laba rugi, dan judul analitik di `resources/lang/{id,en}/perfume.php` dan `resources/lang/{id,en}/sidebar.php`. |
| **Test** | **Baru** `tests/Feature/ReportsAndCatalogSprint6Test.php` — 5 kasus pengujian komprehensif: perhitungan laba rugi & HPP racikan riil vs direct product, agregasi aroma terlaris & persentase profil aroma, arus kas & audit mutasi stok, hak akses admin & streaming ekspor CSV, serta penelusuran katalog publik & pemesanan via WhatsApp. **Total full test suite: 98 passed (1440 assertions).** |

#### Penyempurnaan UI Master Produk (Selectpicker & Pencarian) — 1 Desember 2026 (v1.5.1)

| Komponen | Rincian Perubahan / Penambahan |
| :--- | :--- |
| **Filter Katalog (Index)** | Seluruh 6 elemen filter (`Tipe Produk`, `Produsen/Brand`, `Karakter Aroma`, `Target Gender`, `Status Stok`, `Status Aktif`) di `backend/perfume/product/index.blade.php` dikonversi menjadi **bootstrap-select (selectpicker)** dengan `data-live-search="true"` pada filter Brand & Profil Aroma, `data-size` untuk tinggi dropdown yang nyaman, serta panel filter bergaya kartu (`filter-toolbar`) yang lebih rapi dan responsif. |
| **Fitur Pencarian Produk** | Kotak pencarian produk didesain ulang menjadi input group dengan ikon, tombol **Bersihkan Pencarian**, indikator jumlah hasil (`x dari y produk`), pesan `zeroRecords` khusus saat filter tidak menemukan hasil, serta tetap menggunakan debounce 350 ms ke endpoint DataTables server-side (mencari nama, kode SKU, brand, brand inspirasi, profil aroma, dan top/middle/base notes). |
| **Reset Filter** | Ditambahkan tombol **Reset Filter** yang mengembalikan seluruh selectpicker dan kata kunci pencarian ke kondisi awal lalu memuat ulang tabel secara otomatis. |
| **Form Produk** | Seluruh elemen `select` pada form Master Produk (Tipe Produk, Brand Produsen, Brand Inspirasi, Satuan Dasar, Profil Aroma, Gender, satuan pada tabel Multi-Unit, serta satuan & tipe pelanggan pada tabel Tier Price) dikonversi ke **selectpicker** dengan pencarian langsung (`data-live-search`) pada daftar panjang, styling seragam (border, focus ring, dropdown shadow, state `selected`), dan `data-container="body"` agar dropdown tidak terpotong di dalam tabel responsif. |
| **Select Dinamis** | Baris Multi-Unit & Tier Price yang ditambahkan via JavaScript otomatis menginisialisasi selectpicker baru (`.selectpicker()`), dropdown di-*refresh* setiap kali tab diaktifkan (`shown.bs.tab`), dan state validasi error ditampilkan pada tombol selectpicker. |
| **Tombol Aksi** | Tombol **Tambah Produk Baru** & **Hapus** pada header kartu produk diperbesar (font 14px, padding `9px 16px`, sudut 8px, shadow halus, efek hover terangkat) dan dibungkus `.product-actions` agar tidak terkena aturan `padding: 0 6px` dari `.ibox-tools > a`. Tombol **Tambah Data Baru** pada halaman Brand, Satuan, dan Profil Aroma serta tombol **Tambah Konversi Satuan** dan **Tambah Skema Harga Grosir** pada form produk juga dinaikkan ukurannya agar konsisten dan mudah diklik. |
| **Test** | Seluruh **98 test (1440 assertions)** tetap lulus tanpa regresi. |

#### Klasifikasi Item Produk (`item_class`) & Komponen HPP Reusable — 1 Desember 2026 (v1.6.0)

| Komponen | Rincian Perubahan / Penambahan |
| :--- | :--- |
| **Database Migration** | 1. `2026_12_01_000002_add_item_class_to_products_table.php`: Menambahkan kolom terindeks `item_class` (`raw_material`, `finished_good`, `service`) pada `sws_products` serta *backfill* otomatis produk eksisting (`fragrance_oil`/`solvent`/`bottle`/`accessory` -> `raw_material`, `finished_perfume` -> `finished_good`).<br>2. `2026_12_01_000003_create_cost_components_tables.php`: Membuat tabel master `sws_cost_components` (`code`, `name`, `type`: `material`/`packaging`/`labor`/`overhead`, `unit_id`, `default_cost`, `description`, `is_active`) dan pivot `sws_product_cost_components` (`product_id`, `cost_component_id`, `quantity`, `unit_cost`, `subtotal`, `notes`). |
| **Models & Seeder** | **Baru** `App\Models\CostComponent` dan `App\Models\ProductCostComponent` (PHP 8.5 strict types & typed casts). Pembaruan `App\Models\Product`: konstanta `ITEM_CLASS_*`, auto-derivation `item_class` dari `type` saat `saving`, relasi `costComponentLines()` & `costComponents()`, accessor `component_cost` dan `full_cost` (`cost_price + Σ subtotal komponen`), serta filter `item_class` & agregat `component_cost_total` pada `getDataTable()`. **Baru** `Database\Seeders\CostComponentSeeder` (6 komponen HPP default: Stiker Label, Box Kemasan, Segel Plastik, Pouch Beludru, Jasa Racik, Overhead). |
| **Controllers & Routes** | **Baru** `App\Http\Controllers\Perfume\CostComponentController::quickStore()` (`POST /admin/cost-components/quick-store`) untuk penambahan cepat master komponen HPP langsung dari form produk. Pembaruan `ProductController` (filter `item_class` pada DataTables & `quickSearch`, simpan & sync `cost_components` transaksional pada `save()`, cleanup komponen saat `delete()`) serta `PosController::searchProducts()` (dukungan filter & atribut `item_class`). |
| **Integrasi HPP & Laporan** | `SalesService::applyDirectLine()` mencatat `unit_cost = $product->full_cost` pada kartu stok keluar (`StockLedger`), sementara `ReportService::getProfitAndLossReport()` dan `ReportController::export()` (CSV Laba Rugi) memuat `items.product.costComponentLines` dan menghitung COGS produk langsung menggunakan `$product->full_cost`. |
| **Antarmuka Admin (Views)** | `product/index.blade.php`: Ditambahkan filter selectpicker **Klasifikasi Item**, badge klasifikasi di kolom Tipe & Karakter, serta info `HPP` penuh saat produk memiliki komponen biaya tambahan. `product/form.blade.php`: Ditambahkan selectpicker **Klasifikasi Item** (auto-sync dengan Jenis Produk untuk produk baru), tab ke-5 **Komponen HPP** dengan kartu ringkasan (HPP Dasar, Total Komponen, Total HPP Penuh), baris dinamis komponen HPP dengan auto-isi biaya default, modal **Buat Komponen Baru** via AJAX, dan kalkulasi live Estimasi Margin berbasis HPP Penuh. |
| **Lang** | Ditambahkan label klasifikasi item dan komponen HPP pada `resources/lang/{id,en}/perfume.php`. |
| **Test** | **Baru** `tests/Feature/ProductClassAndCostComponentsTest.php` — 4 kasus uji menyeluruh (auto-derivation `item_class`, validasi & quick-store `CostComponent`, sync `item_class` & `cost_components` + filter DataTables/quickSearch/POS + cleanup hapus, serta refleksi `full_cost` pada kartu stok `SalesService` dan `ReportService::getProfitAndLossReport()`). **Total full test suite: 102 passed (1481 assertions).** |

#### Snapshot HPP Historis pada `sales_order_items` — 1 Desember 2026 (v1.6.1)

| Komponen | Rincian Perubahan / Penambahan |
| :--- | :--- |
| **Database Migration** | `2026_12_01_000004_add_cost_snapshot_to_sales_order_items_table.php`: Menambahkan kolom nullable `unit_cost` (`decimal(15,2)`) dan `subtotal_cost` (`decimal(15,2)`) pada `sws_sales_order_items`, disertai *backfill* otomatis data transaksi historis dari `sales_item_components` (racikan), `stock_ledgers` (produk langsung), atau fallback `cost_price + product_cost_components`. |
| **Model** | `App\Models\SalesOrderItem`: Menambahkan `unit_cost` & `subtotal_cost` ke `$fillable` dan `casts()`, serta helper `getEffectiveCogs()` (prioritas: BOM `components` -> snapshot `subtotal_cost` -> `quantity * unit_cost` -> fallback legacy `quantity * product->full_cost`). |
| **Services & Reports** | `SalesService::applyDirectLine()` & `applyBlendLine()` serta `WholesaleService::createWholesaleOrder()` kini mengunci snapshot `unit_cost` & `subtotal_cost` (termasuk `full_cost` produk pada `stock_ledgers` grosir) saat transaksi dibuat. `ReportService::getProfitAndLossReport()` dan `ReportController::export('profit-loss')` kini menghitung COGS menggunakan `$item->getEffectiveCogs()` sehingga laporan Laba Rugi historis tidak bergeser ketika HPP berubah akibat GRN (*Moving Average*) atau edit komponen HPP. |
| **Test** | **Baru** `tests/Feature/SalesOrderCostSnapshotTest.php` — 3 kasus uji (POS retail direct + CSV export, Grosir B2B + kartu stok, serta racikan custom blend + fallback legacy `null`) yang memverifikasi COGS & Laba Kotor tetap terkunci meski HPP produk diubah pasca-transaksi. **Total full test suite: 105 passed (1501 assertions).** |

---

*Dokumen versi 1.6.1 — Seluruh Sprint pengembangan (Sprint 1–6), peningkatan Master Produk (`item_class` & Komponen HPP Reusable), serta Snapshot HPP Historis `sales_order_items` telah terverifikasi secara menyeluruh dengan pengujian otomatis (105 passed / 1501 assertions).*
