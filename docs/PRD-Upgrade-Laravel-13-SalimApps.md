# Product Requirements Document (PRD)
## Upgrade Arsitektur Starterkit SalimApps: Laravel 8 &rarr; Laravel 13 (PHP 8.5)

---

### 1. Dokumen Kontrol & Ringkasan Eksekutif

| Metadata | Keterangan |
| :--- | :--- |
| **Nama Proyek** | SalimApps Starterkit Modernization |
| **Versi Dokumen** | 1.0.0 |
| **Status** | Approved by User (Proceed to Migration) |
| **Target Runtime** | PHP `8.5.12` (`D:\laragon\bin\php\php-8.5.12-nts-Win32-vs17-x64`) |
| **Target Framework** | Laravel `13.x` (Streamlined Lean Skeleton) |
| **Metode Migrasi** | **Opsi 1: Fresh Skeleton Migration** (Arsitektur Bersih & Paralel) |

#### 1.1 Latar Belakang
SalimApps adalah *starterkit* berbasis **Laravel 8, Blade, dan jQuery** yang memiliki modul fungsional lengkap (CMS, Role-Based Access Control / RBAC, File Manager, Dynamic Section & Design Builder, serta Email Broadcast). 

Untuk memastikan keberlanjutan aplikasi dalam jangka panjang, efisiensi eksekusi PHP 8.5, serta eliminasi *legacy technical debt*, sistem perlu dimigrasikan ke **Laravel 13** tanpa merusak fungsionalitas UI yang sudah stabil berbasis Blade dan jQuery.

---

### 2. Perbandingan Stack Teknologi (Current vs Target)

```mermaid
flowchart LR
    subgraph Legacy ["Legacy Stack (Current)"]
        L_PHP["PHP 7.4.9"]
        L_LV["Laravel 8.75"]
        L_Skel["Multi-Kernel (App/Http/Kernel.php)"]
        L_Dep["fruitcake/cors, facade/ignition"]
        L_Assets["Laravel Mix 6 (Webpack)"]
    end

    subgraph Modern ["Target Stack (Laravel 13)"]
        M_PHP["PHP 8.5.12 (OPcache)"]
        M_LV["Laravel 13.x"]
        M_Skel["Streamlined bootstrap/app.php"]
        M_Dep["Native CORS, spatie/ignition, Sanctum v4"]
        M_Assets["Vite / Direct Asset Pipeline (Blade + jQuery Safe)"]
    end

    Legacy -->|Fresh Skeleton Migration| Modern
```

| Komponen | Status Saat Ini (Legacy) | Target Upgrade (Laravel 13) | Dampak & Alasan |
| :--- | :--- | :--- | :--- |
| **PHP Version** | `7.4.9` | `8.5.12` | Kompatibilitas Laravel 13, performa JIT/OPcache jauh lebih tinggi, native typed properties & match syntax. |
| **Framework Core** | `laravel/framework:^8.75` | `laravel/framework:^13.0` | Dukungan keamanan aktif, modern pipeline, asynchronous / concurrency support. |
| **Arsitektur Skeleton** | Kernel HTTP/Console ganda, `RouteServiceProvider` | Slim Skeleton (`bootstrap/app.php`) | Sesuai standar modern Laravel 11/12/13; registrasi middleware dan exception lebih ringkas. |
| **CORS Handler** | `fruitcake/laravel-cors:^2.0` | Native Laravel CORS | `fruitcake/laravel-cors` sudah *abandoned*; digantikan konfigurasi internal `config/cors.php`. |
| **Error Handling (Dev)**| `facade/ignition:^2.5` | `spatie/laravel-ignition` | Paket `facade/ignition` sudah tidak kompatibel di PHP 8.2+. |
| **Asset Pipeline** | Laravel Mix (Webpack) | Preserved Assets + Modern Hybrid | Memastikan template jQuery/Atlantis Admin di `public/assets` tetap bekerja 100% tanpa regresi. |

---

### 3. Inventarisasi Fitur yang Sudah Ada (Existing Features)

Berdasarkan audit menyeluruh pada *codebase*, berikut modul dan kapabilitas yang aktif di SalimApps:

#### 3.1 Autentikasi & Sesi Pengguna
* **Login AJAX:** Form login via modal/halaman dengan respons JSON, validasi kustom, dan penanganan sesi otomatis.
* **Session Persistence:** Penyimpanan array user ke session (`session(['user' => ...])`) dan verifikasi melalui middleware `check.session`.
* **Profile Management:** Pengubahan data profil user yang sedang login beserta foto profil.

#### 3.2 Role & Permission Management (RBAC)
* **Hierarki Menu:** Generator struktur menu multi-level via `App\Helpers\Menu`.
* **User Groups:** Pengaturan grup pengguna dan penugasan *permission matrix* berbasis JSON string.
* **Middleware Otorisasi:** `Permissions` middleware (`permission:menu-...`) dan `AdminMiddleware` untuk membatasi akses URL admin.

#### 3.3 Content Management System (CMS)
* **Page Management (`pages`):** CRUD halaman statis/dinamis, generate slug, status publishing, duplikasi halaman, sistem *trash* (soft-delete), dan aksi massal (*bulk action*).
* **Post & Blog Management (`posts` & `post_categories`):** CRUD artikel berita/blog, kategorisasi, status publikasi, filter, dan duplikasi artikel.
* **Custom DataTables:** Query builder server-side kustom (tanpa dependensi paket eksternal) untuk pencarian, sorting, dan pagination.

#### 3.4 Media & File Manager
* **In-App Explorer:** Manajemen file dan gambar kustom (`FileManagerController`), pembuatan folder dinamis, upload file, thumbnail generation, dan integrasi picker ke form CMS.

#### 3.5 Design & Dynamic Section Builder
* **Slider Management:** Konfigurasi banner slider homepage dengan tautan dan deskripsi.
* **Social Media Links:** Konfigurasi channel media sosial.
* **Dynamic Section Builder:** Penyimpanan konfigurasi layout dan komponen halaman berbasis JSON di tabel `configs`.
* **Menu & Footer Builder:** Penyusunan navigasi header dan footer dinamis.

#### 3.6 Promosi & Email System
* **Email Templates:** Editor template email WYSIWYG untuk kebutuhan transaksional dan promosi.
* **Mail Broadcast:** Pengiriman email massal ke database pelanggan (`customers`) menggunakan Mailable `BroadcastMail`.

#### 3.7 Konfigurasi Sistem & Updater
* **General Settings:** Pengaturan profil perusahaan, alamat, kontak, logo, favicon, dan integrasi SMTP dengan fitur uji kirim email.
* **System In-App Updater:** Wizard update berbasis upload `.zip`, ekstraksi otomatis, eksekusi file migrasi SQL, dan pembersihan file sementara.

#### 3.8 Frontend Publik
* **Landing Page Dinamis:** Menampilkan dynamic sections, banner slider, dan konten konfigurasi.
* **Halaman Artikel & Detail:** Routing `/page/{slug}` dan `/post/{slug}` dengan pencarian `/post/search`.
* **SEO Metadata:** Integrasi `artesaos/seotools` untuk OpenGraph, Twitter Card, dan meta tags.

---

### 4. Analisis Delta: Apa yang Diperbarui, Ditambahkan, & Dihapus

```mermaid
flowchart TD
    subgraph Tetap ["1. Tetap Dipertahankan (No Breaking UI)"]
        UI["Blade Views & Layouts"]
        JQ["jQuery & Plugins Admin Atlantis"]
        DT["Custom DataTables Logic"]
        Schema["Struktur Tabel Database"]
    end

    subgraph Diperbarui ["2. Diperbarui (Refactored / Modernized)"]
        SK["bootstrap/app.php (Slim Skeleton)"]
        MD["Middleware Pipeline"]
        PR["ViewServiceProvider Session Timing"]
        MOD["Model Casts via method casts()"]
        SEC["Argon2id / Modern Bcrypt Password"]
    end

    subgraph Dihapus ["3. Dihapus / Diganti (Deprecated Removed)"]
        D1["fruitcake/laravel-cors"]
        D2["facade/ignition"]
        D3["App/Http/Kernel.php"]
        D4["App/Console/Kernel.php"]
        D5["RouteServiceProvider.php"]
    end
```

#### 4.1 Apa yang Diperbarui (Refactored)
1. **Pendaftaran Middleware & Exception Handling:**
   * Di L13, middleware kustom (`admin`, `check.session`, `permission`) didaftarkan langsung di `bootstrap/app.php` menggunakan callback `$middleware->alias([...])`.
   * Penanganan *error page* (`404`, `403/denied`) diintegrasikan dengan rapi ke `$exceptions->render(...)`.
2. **Perbaikan *Bug Lifecycle* di `ViewServiceProvider`:**
   * *Legacy Issue:* Pemeriksaan `Session::has('user')` langsung di method `boot()` berisiko dieksekusi sebelum middleware session berjalan.
   * *Perbaikan:* Dipindahkan ke dalam closure `View::composer('*', function ($view) { ... })` sehingga selalu valid dan aman dari crash.
3. **Modernisasi Model Eloquent (PHP 8.5):**
   * Migrasi dari property `$casts = [...]` ke method native `protected function casts(): array`.
   * Penambahan *type-hinting* ketat pada method model dan controller untuk memanfaatkan optimasi Zend Engine v4.5.
4. **Pembaruan Dependensi Composer:**
   * `laravel/framework`: `^13.0`
   * `spatie/laravel-ignition`: `^2.4` (menggantikan `facade/ignition`)
   * `artesaos/seotools`: versi kompatibel L13
   * `laravel/sanctum`: `^4.0`
   * `guzzlehttp/guzzle`: `^7.8.2`

#### 4.2 Apa yang Ditambahkan (New Features & Hardening)
1. **Environment Compatibility Bridge:** Konfigurasi eksekusi Artisan yang otomatis mengarah ke runtime `php-8.5.12`.
2. **Standardized Response Helper / Trait:** Peningkatan standarisasi respons AJAX JSON agar lebih konsisten di seluruh Controller.
3. **Optimasi Asset & Caching:** Konfigurasi route, config, dan view caching yang kompatibel penuh dengan Laravel 13.
4. **Keamanan Ekstra:** Sanitasi input query builder pada method `getDataTable` di semua Model untuk mencegah blind SQL injection.

#### 4.3 Apa yang Dihapus / Dihentikan (Deprecated)
1. `fruitcake/laravel-cors` (dihapus total; diganti konfigurasi bawaan Laravel).
2. `facade/ignition` (dihapus).
3. File skeleton usang: `app/Http/Kernel.php`, `app/Console/Kernel.php`, `app/Providers/RouteServiceProvider.php` (digantikan arsitektur terpadu di `bootstrap/app.php`).

---

### 5. Roadmap Pelaksanaan Migrasi (Opsi 1: Fresh Skeleton)

Tahapan migrasi disusun agar risiko regresi nol (*zero regression*):

```mermaid
flowchart TD
    Step1["Tahap 1: Inisialisasi Skeleton L13 Bersih"] --> Step2["Tahap 2: Setup Database & Migrations"]
    Step2 --> Step3["Tahap 3: Migrasi Helper & Model (PHP 8.5)"]
    Step3 --> Step4["Tahap 4: Migrasi Middleware & bootstrap/app.php"]
    Step4 --> Step5["Tahap 5: Migrasi Controllers & Routes"]
    Step5 --> Step6["Tahap 6: Migrasi Blade Views & Static Assets"]
    Step6 --> Step7["Tahap 7: Testing End-to-End & Smoke Test"]
```

#### Tahap 1: Persiapan & Inisialisasi Skeleton
* Menginisiasi konfigurasi `composer.json` baru untuk Laravel 13 dengan PHP 8.5.
* Memastikan semua dependensi kompatibel tanpa konflik versi.
* Menyiapkan file `bootstrap/app.php` standar L13.

#### Tahap 2: Database & Model
* Memvalidasi seluruh migration di `database/migrations/` agar sesuai format *anonymous migrations* (`return new class extends Migration`).
* Memindahkan dan merefaktor model: `User`, `UserGroup`, `Page`, `Post`, `PostCategory`, `Customer`, `Config`, `Email`.

#### Tahap 3: Providers, Helpers, & Middleware
* Mengonfigurasi `HelperServiceProvider` dan `ViewServiceProvider`.
* Memindahkan helpers: `Menu.php`, `Pagination.php`, `Cryptography.php`.
* Mendaftarkan middleware di `bootstrap/app.php`: `AdminMiddleware`, `CheckUserSession`, `Permissions`.

#### Tahap 4: Controllers & Routing
* Memindahkan seluruh Controller (Auth, Backend, Frontend).
* Memindahkan `routes/web.php` dan `routes/api.php`.
* Memastikan Mailable `BroadcastMail` berjalan sempurna di Symfony Mailer (Laravel 13).

#### Tahap 5: Views, Static Assets, & jQuery
* Memindahkan seluruh direktori `resources/views/` (auth, backend, frontend, errors).
* Memastikan aset `public/assets/` (CSS, JS, Fonts, Vendors) terhubung tanpa jalur yang rusak (*broken links*).
* Menjaga file manager dan direktori upload `public/uploads/` tetap utuh.

#### Tahap 6: Verification & Smoke Testing
* Uji coba alur autentikasi (Login AJAX, Session check, Logout).
* Uji coba CRUD Page, Post, Customer, dan User Group.
* Uji coba DataTables server-side (sorting, pagination, search).
* Uji coba File Manager (upload, folder, thumbnail).
* Uji coba Design Section Builder & Config settings.
* Uji coba halaman publik (Homepage, `/page/{slug}`, `/post/{slug}`).

---

### 6. Matriks Risiko & Mitigasi

| Potensi Risiko | Tingkat | Rencana Mitigasi |
| :--- | :---: | :--- |
| **Konflik Path Asset jQuery/CSS** | Sedang | Direktori `public/assets` tetap dipertahankan strukturnya tanpa mengubah path referensi pada template Blade. |
| **Perubahan Format Mailer (SwiftMailer ke Symfony Mailer)** | Rendah | Mengadaptasi Mailable `BroadcastMail` dan method `sendmail` di `ConfigController` ke sintaks modern Laravel Mail. |
| **Session Loss saat AJAX Request** | Sedang | Memastikan middleware `web` menyertakan `StartSession` dan token CSRF dikirim otomatis pada setiap request jQuery AJAX. |
| **Kegagalan Dependency Tidak Kompatibel** | Rendah | Melakukan sanitasi `composer.json` awal dengan membuang library lama yang tidak terpakai (seperti `fruitcake/laravel-cors`). |

---

### 7. Status Eksekusi & Riwayat Milestone

Proses upgrade arsitektur telah selesai dieksekusi secara bertahap dan tercatat pada branch `salimapps-php85`:

1. **Milestone 1: Core Upgrade & Lean Architecture (`d49e523`)**
   * Upgrade Laravel 8.75 ke Laravel 13.39.0 di atas runtime PHP 8.5.12.
   * Mengadopsi struktur `bootstrap/app.php` & `bootstrap/providers.php`.
   * Menghapus seluruh berkas kernel legacy (`Http/Kernel.php`, `Console/Kernel.php`, `RouteServiceProvider.php`).
   * Mengonfigurasi `dev.bat` dan `run-dev.bat` dengan isolasi engine PHP 8.5.12.
2. **Milestone 2: Database Migrations Synchronization (`592849a`)**
   * Mengubah seluruh migrasi menjadi anonymous migrations (`return new class extends Migration`).
   * Menambahkan seluruh skema tabel riil dari SQL dump (`post_category`, `post_tags`, `sections`, `customers`, dll.).
   * Memasang proteksi `hasTable()` sehingga aman untuk existing database dan fresh deployment.
   * Status migrasi: 13 dari 13 berstatus `[Ran]`.
3. **Milestone 3: Security Hardening DataTables Query Builder (`8084248`)**
   * Menerapkan sanitasi arah sorting strictly `asc` | `desc`.
   * Memasang proteksi whitelist index kolom dengan fallback default saat index out-of-bounds.
   * Membatasi range limit/offset untuk mencegah DoS query.
   * Uji coba automated test: 9 test case, 58 assertions lulus 100% (Green).
4. **Milestone 4: Section HTML Sanitizer & Summernote Image Upload (`4ec5880`)**
   * Membuat helper `App\Helpers\HtmlSanitizer` untuk membersihkan Stored XSS, script injection, on* event handlers, serta auto-close tag rusak.
   * Mengintegrasikan endpoint `POST /admin/design/upload-image` dan callback Summernote `onImageUpload` untuk mencegah bloat data Base64 di database.
   * Menambahkan unit & feature test: 16 test case, 83 assertions lulus 100% (Green).
5. **Milestone 5: Runner Bat Consolidation (`eda9c1d`)**
   * Menghapus skrip redundan `run-dev.bat` sesuai arahan user.
   * Mempertahankan `dev.bat` sebagai runner utama server development berbasis PHP 8.5.
6. **Milestone 6: Kodifikasi Standar Pengembangan & Living PRD (`CONVENTIONS.md`)**
   * Membuat panduan standar kode komprehensif di [`docs/CONVENTIONS.md`](file:///d:/site/aplikasi/salimapps/docs/CONVENTIONS.md).
   * Menerapkan SOP: Setiap pembaruan kode, fitur, dan patch keamanan wajib dicatat secara sistematis pada dokumen PRD dan konvensi proyek.
7. **Milestone 7: Refactor File Manager (Flysystem v3) & Perbaikan Fatal Error Email (`FileManagerController` & `EmailController`)**
   * Menghilangkan method usang `getMetadata()` dan `flushCache()` di `FileManagerController` yang menyebabkan aksi hapus gagal total di Laravel 13.
   * Mengadopsi method Flysystem v3 native (`fileExists` dan `directoryExists`).
   * Menambal celah *Directory Traversal* (`../../`) pada fungsi navigasi, pembuatan folder, dan penghapusan item di File Manager, serta melindungi direktori *root*.
   * Memperbaiki bug kritis salah sasaran dan fatal error (`ClassNotFound`) pada `EmailController::delete` agar menghapus record `mail_template` (bukan pelanggan/`Customer`).
   * Menambahkan automated feature test: 18 test cases, 101 assertions lulus 100% (Green).
8. **Milestone 8: Sanitasi WYSIWYG & Perbaikan Query Builder (`PageController`, `PostController`, & `EmailController`)**
   * Menerapkan sanitasi `HtmlSanitizer::clean` untuk seluruh input editor WYSIWYG pada modul Pages, Posts, dan Mail Template (anti-Stored XSS).
   * Memperbaiki bug query array-to-string pada `PostController::delete` (`post_tags` kini dihapus menggunakan `whereIn`).
   * Memperbaiki duplikasi kategori tag pada `PostController::duplicate` tanpa menggunakan direct raw string concatenation.
   * Menghilangkan argumen deprecated `Crypt::decryptString(..., 0)` dan menstandardisasi fallback sesi user `auth()->id() ?? session('user.user_id') ?? 1`.
   * Menambahkan automated feature test: 20 test cases, 120 assertions lulus 100% (Green).
9. **Milestone 9: Asynchronous Summernote Image Upload & Database Bloat Prevention (`Pages`, `Posts`, & `Email Templates`)**
   * Mengintegrasikan endpoint AJAX upload terproteksi untuk Summernote: `POST /admin/pages/upload-image`, `POST /admin/posts/upload-image`, dan `POST /admin/mailtemplate/upload-image`.
   * Menyimpan gambar secara rapi dan terisolasi ke storage disk publik (`uploads/images/pages`, `uploads/images/posts`, `uploads/images/emails`).
   * Memasang callback `onImageUpload` di `page_form.blade.php`, `post_form.blade.php`, dan `mail_template_form.blade.php` sehingga gambar yang di-drag/drop/paste otomatis diunggah dan disisipkan sebagai URL publik (bukan Base64).
   * Menambahkan automated feature test: 21 test cases, 135 assertions lulus 100% (Green).
10. **Milestone 10: Perbaikan State Form & Modal Reset Section Builder (`design.blade.php`)**
    * Memperbaiki bug residual state pada modal Section Builder saat beralih dari aksi edit ke penambahan section baru (*add new section*).
    * Mengimplementasikan `resetSectionModal()` yang membersihkan `section_id`, judul, dan isi editor Summernote secara otomatis.
    * Menghubungkan listener `hidden.bs.modal` dan trigger tombol `button-add-section` agar form selalu dalam keadaan bersih dan judul modal dinamis sesuai konteks (*Tambah Section* vs *Ubah Section*).
    * Mencegah risiko penimpaan data (*accidental overwrite*) pada ID section sebelumnya.
11. **Milestone 11: Modul Konfigurasi WhatsApp & Widget Popup Floating Frontend (`config.blade.php` & `whatsapp_popup.blade.php`)**
    * Menambahkan Tab **WhatsApp** pada halaman konfigurasi admin (`admin/config`) di [`resources/views/backend/setting/config.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/config.blade.php).
    * Menyediakan parameter konfigurasi lengkap:
      - `config_whatsapp_status`: Sakelar aktifasi widget modern berbasis komponen Bootstrap 5 toggle switch (`.form-check.form-switch`) dengan status dinamis interaktif (*Aktif* / *Nonaktif*) dan sinkronisasi otomatis ke hidden input value.
      - `config_whatsapp_phone`: Nomor WhatsApp tujuan (format angka internasional).
      - `config_whatsapp_title`: Judul popup / Nama Customer Support.
      - `config_whatsapp_description`: Pesan sambutan pada gelembung obrolan awal.
      - `config_whatsapp_message`: Pesan pembuka otomatis saat mengarah ke aplikasi WhatsApp.
      - `config_whatsapp_position`: Posisi tata letak floating widget (`right` = Kanan Bawah, `left` = Kiri Bawah).
    * Hardening arsitektur model [`App\Models\Config`](file:///d:/site/aplikasi/salimapps/app/Models/Config.php):
      - Mengonfigurasi `$primaryKey = 'key'`, `$incrementing = false`, `$keyType = 'string'` sesuai skema database.
      - Mengubah metode `Config::saveConfig()` dari drop-and-recreate (`delete()`) menjadi `updateOrCreate()` untuk melindungi integritas data konfigurasi lainnya dari ketidaksengajaan terhapus saat parsial save.
      - Menambahkan penanganan fallback `$value ?? ''` pada `Config::saveConfig()` dan `ConfigController::save()` untuk mencegah kegagalan `SQLSTATE[23000]: Column 'value' cannot be null` saat field kosong di-convert oleh middleware Laravel menjadi null.
      - Menjalankan migrasi `2026_11_02_000000_make_configs_value_nullable.php` yang mengubah kolom `value` tabel `configs` menjadi `nullable()`.
    * Membagikan variabel konfigurasi WhatsApp secara global melalui [`App\Providers\ViewServiceProvider`](file:///d:/site/aplikasi/salimapps/app/Providers/ViewServiceProvider.php) dengan penanganan fallback anti-crash.
    * Membangun komponen widget interaktif [`resources/views/frontend/common/whatsapp_popup.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/whatsapp_popup.blade.php) yang disematkan pada layout master [`resources/views/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/main.blade.php):
      - Tombol floating responsif dengan animasi pulse dan ikon SVG WhatsApp independen.
      - Pop-up card modern dengan header hijau WhatsApp, indikator status online glowing, bubble chat dinamis, jam real-time, dan tautan langsung ke `https://wa.me/{phone}?text={message}`.
      - Interaksi user-friendly: buka/tutup via tombol, klik di luar kartu, atau tombol Escape.
    * Menambahkan kamus lokalisasi di `resources/lang/en/config.php` dan `resources/lang/id/config.php`.
    * Mengembangkan automated feature test di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php):
      - `test_whatsapp_config_can_be_saved_and_rendered_in_admin`
      - `test_frontend_renders_whatsapp_popup_widget`
    * Status automated test suite: 23 test cases, 150 assertions lulus 100% (Green).
12. **Milestone 12: Hybrid Component Builder untuk Dynamic Sections (`design.blade.php`, `DesignController`, & `index.blade.php`)**
    * Mengembangkan arsitektur **Hybrid Component Builder** yang mendukung beragam tipe section tanpa mengubah skema penyimpanan konten (100% backward compatible):
      - `html`: Editor Rich Text Summernote dengan sanitasi HTML otomatis (`HtmlSanitizer::clean`).
      - `cta`: Call-to-Action banner interaktif dengan pengaturan judul, subjudul, teks & tautan tombol, serta palet tema (Primary, Dark, Success/WhatsApp Green, Light).
      - `features`: Grid fitur/layanan modern dengan icon repeater dinamis (tambah/hapus baris icon, judul, & deskripsi secara fleksibel).
      - `latest_posts`: Grid artikel & berita terkini yang ditarik otomatis secara dinamis dari basis data blog (opsi 3, 6, 9 postingan).
    * Migrasi database idempotent:
      - Menambahkan kolom `section_type` (default `'html'`) pada tabel `sections` via migrasi `2026_11_02_000001_add_section_type_to_sections_table.php`.
      - Memperbarui skema dasar `database/migrations/2025_03_25_000000_create_sections_table.php`.
    * Hardening backend model & controller:
      - `App\Models\Config::addSection` & `editSection`: Menyimpan atribut `section_type` dan payload JSON konten terstruktur.
      - `DesignController::savesection`: Validasi kontekstual per tipe section (CTA butuh teks & URL tombol, Features butuh minimal 1 item fitur), sanitasi tag input, dan kompilasi payload JSON.
      - `DesignController::getsection`: Mengembalikan properti `type` dan `data` JSON yang terurai otomatis untuk dikonsumsi frontend admin modal.
    * Membangun modul frontend Blade partials:
      - [`resources/views/frontend/sections/cta.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/cta.blade.php): Banner responsif elegan dengan dukungan gradasi warna dan tombol CTA rounded pill.
      - [`resources/views/frontend/sections/features.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/features.blade.php): Grid card modern dengan efek hover mengangkat dan ikon badge bundar transparan.
      - [`resources/views/frontend/sections/latest_posts.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/latest_posts.blade.php): Card artikel terintegrasi dengan thumbnail cover, tanggal publikasi, dan cuplikan teks.
      - [`resources/views/index.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/index.blade.php): Render kondisional delegasi partials dengan fallback sempurna untuk section HTML murni terdahulu.
    * Antarmuka Admin Modal & Manajemen Section di [`resources/views/backend/setting/design.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/design.blade.php):
      - Menampilkan badge visual tipe komponen di daftar section (`HTML`, `CTA`, `Fitur`, `Blog`).
      - Dropdown seleksi tipe section (`#select-section-type`) yang secara dinamis beralih pane (`#pane-section-html`, `#pane-section-cta`, `#pane-section-features`, `#pane-section-latest_posts`).
      - Repeater tabel item fitur dinamis (tambah, edit, dan hapus baris fitur).
      - Pembersihan menyeluruh `resetSectionModal()` saat modal dibuka/ditutup (anti data tertinggal).
      - Pengisian data otomatis pada `editSection(section_id)` sesuai tipe komponen.
    * Mengembangkan automated feature test:
      - `test_section_hybrid_component_builder_crud_and_rendering` (memvalidasi CRUD simpan CTA, Features, Latest Posts, getsection API JSON, render badge di admin, dan render elemen di frontend landing page).
    * Status automated test suite: 24 test cases, 185 assertions lulus 100% (Green).
13. **Milestone 13: Multiple Language (i18n) UI Localization & Language Switcher (`LocalizationMiddleware`, `LocaleController`, & `header.blade.php`)**
    * Menerapkan sistem multi-bahasa Level 1 (Antarmuka UI & Teks Statis) berbasis Clean URL (Opsi A) dengan penyimpanan sesi (`session('locale')`):
      - Mendukung bahasa Indonesia (`id`) dan Inggris (`en`).
      - Membuat middleware global [`App\Http\Middleware\LocalizationMiddleware`](file:///d:/site/aplikasi/salimapps/app/Http/Middleware/LocalizationMiddleware.php) yang didaftarkan pada grup `web` di [`bootstrap/app.php`](file:///d:/site/aplikasi/salimapps/bootstrap/app.php).
      - Membuat controller switch bahasa [`App\Http\Controllers\LocaleController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/LocaleController.php) dan route `GET /lang/{locale}` di [`routes/web.php`](file:///d:/site/aplikasi/salimapps/routes/web.php) dengan validasi whitelist locale dan redirect back otomatis.
    * Melengkapi seluruh kamus bahasa Indonesia (`resources/lang/id/`) dengan paritas 100% terhadap `resources/lang/en/`:
      - `resources/lang/id/home.php`: Menu header, footer, pesanan, dan pencarian.
      - `resources/lang/id/sidebar.php`: Menu dasbor, halaman, postingan, konfigurasi, tema, dan alat.
      - `resources/lang/id/design.php`: Seluruh label tab, tombol aksi, dan pesan validasi section & slider.
      - `resources/lang/id/page.php`: Manajemen halaman, status draf/terbit, dan dialog konfirmasi.
      - `resources/lang/id/post.php`: Manajemen postingan artikel, kategori, dan notifikasi duplikasi.
      - `resources/lang/id/customer.php`: Manajemen data pelanggan, status aktif/nonaktif.
      - `resources/lang/id/email.php`: Manajemen templat surel dan siaran email broadcast.
      - `resources/lang/id/auth.php`, `passwords.php`, `pagination.php`, dan `validation.php`: Pesan standar autentikasi, reset kata sandi, penomoran halaman, dan validasi formulir.
    * Integrasi UI Language Switcher:
      - **Frontend Topbar ([`resources/views/frontend/common/header.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/header.blade.php)):** Tombol pemilih bahasa minimalis `ID | EN` dengan penanda status aktif tebal biru.
      - **Admin Navbar ([`resources/views/backend/common/header.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/common/header.blade.php)):** Dropdown pemilih bahasa dengan ikon globe, kode locale kapital, dan bendera `🇮🇩 Bahasa Indonesia` / `🇬🇧 English`.
      - **Atribut HTML Dinamis:** [`resources/views/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/main.blade.php) dan [`resources/views/backend/common/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/common/main.blade.php) otomatis menyetel tag `<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">`.
    * Mengembangkan automated feature test:
      - `test_locale_switch_and_ui_translations` di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php) (memvalidasi alur `/lang/id`, `/lang/en`, fallback invalid locale, render teks Indonesia & Inggris di frontend, serta render menu sidebar admin Indonesia & Inggris).
    * Status automated test suite: 25 test cases, 210 assertions lulus 100% (Green).
14. **Milestone 14: Fitur Prioritas 1 — Announcement Bar, Cookie Consent (GDPR), SEO Meta per Page/Post, & Form Kontak / Admin Inbox**
    * **Announcement Bar (Bilah Pengumuman Publik):**
      - Menambahkan tab *Pengumuman* pada konfigurasi admin (`admin/config`) dengan toggle status, input teks pengumuman, tautan URL kustom, label tombol aksi, serta pemilih warna latar (*background color picker*) dan warna teks.
      - Membangun komponen Blade [`resources/views/frontend/common/announcement_bar.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/announcement_bar.blade.php) yang disematkan di bagian teratas layout [`resources/views/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/main.blade.php).
      - Dilengkapi tombol tutup (*dismiss*) yang menyimpan status penutupan di `sessionStorage` sehingga tidak mengganggu pengunjung berulang kali dalam satu sesi.
    * **Cookie Consent Banner (GDPR / Privasi):**
      - Menambahkan tab *Cookie Consent* pada konfigurasi admin (`admin/config`) dengan toggle status banner, isi pesan notifikasi privasi, teks tombol persetujuan (*Accept*), dan tautan ke halaman Kebijakan Privasi.
      - Membangun komponen Blade [`resources/views/frontend/common/cookie_consent.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/cookie_consent.blade.php) floating di bagian bawah layar pengunjung.
      - Menggunakan penyimpanan persisten `localStorage.setItem('salimapps_cookie_consent', 'accepted')` tanpa dependensi pustaka JavaScript pihak ketiga.
    * **SEO Meta per Halaman & Postingan Blog:**
      - Menjalankan migrasi `2026_11_03_000001_add_seo_fields_to_pages_and_posts_tables.php` yang menambahkan kolom `meta_title`, `meta_description`, `meta_keywords`, dan `og_image` pada tabel `pages` dan `posts`.
      - Menambahkan fieldset optimasi SEO di [`resources/views/backend/info/page_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/page_form.blade.php) dan [`resources/views/backend/info/post_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post_form.blade.php) lengkap dengan preview dan filemanager popover untuk Social Share OG Image.
      - Memperbarui controller [`PageController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PageController.php), [`PostController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PostController.php), [`FrontPageController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontPageController.php), dan [`FrontPostController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontPostController.php) untuk mengonsumsi dan menyuntikkan tag SEO secara dinamis melalui SEOTools.
      - Menambahkan `@section('meta')` pada [`page.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/page.blade.php) dan fallback otomatis `{!! SEO::generate() !!}` pada `<head>` di [`main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/main.blade.php).
    * **Form Kontak / Inquiry Frontend & Admin Inbox:**
      - Menjalankan migrasi `2026_11_03_000002_create_contacts_table.php` yang membuat tabel `contacts` (`contact_id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `ip_address`, timestamps).
      - Membangun model [`App\Models\Contact`](file:///d:/site/aplikasi/salimapps/app/Models/Contact.php) dengan metode query server-side `getDataTable()`.
      - Membuat controller publik [`App\Http\Controllers\Frontend\FrontContactController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontContactController.php) dan rute `GET /contact`, `POST /contact/send` dengan proteksi honeypot anti-spam bot (`website_url`), validasi formulir komprehensif, dan notifikasi email non-blocking ke admin.
      - Membangun view publik modern [`resources/views/frontend/info/contact.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/contact.blade.php) dengan kartu informasi kontak perusahaan dan AJAX submission.
      - Membuat controller admin [`App\Http\Controllers\ContactController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/ContactController.php) dan view admin [`resources/views/backend/contact/index.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/contact/index.blade.php) dengan DataTables server-side, filter status (Belum Dibaca, Sudah Dibaca, Dibalas), modal pratinjau pesan lengkap, quick update status, tombol mailto direct reply, dan bulk delete.
      - Mendaftarkan menu `menu-contact` pada [`App\Helpers\Menu`](file:///d:/site/aplikasi/salimapps/app/Helpers/Menu.php), menjalankan migrasi `2026_11_03_000003_add_contact_permission_to_admin_groups.php` untuk izin Super Admin, serta menambahkan safeguard Super Admin bypass pada [`App\Http\Middleware\Permissions`](file:///d:/site/aplikasi/salimapps/app/Http/Middleware/Permissions.php).
      - Menambahkan kamus bahasa `resources/lang/id/contact.php` dan `resources/lang/en/contact.php`.
    * **Automated Feature Tests:**
      - `test_announcement_and_cookie_consent_config_and_rendering`
      - `test_seo_meta_per_page_and_post`
      - `test_contact_form_submission_and_admin_inbox`
    * **Status automated test suite:** 28 test cases, 260 assertions lulus 100% (Green).
15. **Milestone 15: Integrasi Cloudflare Turnstile Captcha pada Formulir Kontak & Tab Konfigurasi Admin**
    * **Tab Konfigurasi Captcha Admin (`admin/config`):**
      - Menambahkan tab navigasi baru *Cloudflare Turnstile* dengan ikon robot di [`resources/views/backend/setting/config.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/config.blade.php).
      - Dilengkapi toggle switch status (`config_turnstile_status`), input text Site Key (`config_turnstile_site_key`), dan input password Secret Key (`config_turnstile_secret_key`).
      - Menyediakan petunjuk konfigurasi dan panduan dummy testing key resmi Cloudflare Turnstile.
      - Data tersimpan otomatis dan persisten ke tabel `sws_configs` melalui `ConfigController::save()`.
    * **Widget Turnstile Frontend & Integrasi AJAX:**
      - Di [`resources/views/frontend/info/contact.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/contact.blade.php), script `api.js` Cloudflare dan container widget `<div class="cf-turnstile">` dimuat secara kondisional hanya saat status captcha aktif dan Site Key terisi.
      - AJAX form submission mereset widget (`turnstile.reset()`) baik saat pengiriman berhasil maupun saat terjadi kesalahan validasi.
      - Error validasi token captcha ditampilkan secara inline pada feedback field.
    * **Verifikasi Server-Side Anti-Bot:**
      - Pada [`App\Http\Controllers\Frontend\FrontContactController::send()`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontContactController.php), token `cf-turnstile-response` divalidasi ke endpoint resmi Cloudflare siteverify (`https://challenges.cloudflare.com/turnstile/v0/siteverify`) via `Illuminate\Support\Facades\Http`.
      - Mendukung verifikasi dummy token (`XXXX.DUMMY.TOKEN.XXXX`) atau dummy secret Cloudflare (`1x0000000000000000000000000000000AA`) untuk kebutuhan local development dan automated testing.
    * **Lokalisasi Bahasa (ID & EN):**
      - Menambahkan key konfigurasi pada `resources/lang/id/config.php` dan `resources/lang/en/config.php`.
      - Menambahkan pesan galat `error_turnstile_required` dan `error_turnstile_failed` pada `resources/lang/id/contact.php` dan `resources/lang/en/contact.php`.
    * **Automated Feature Test:**
      - `test_cloudflare_turnstile_captcha_and_contact_validation` di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php) (memvalidasi tab admin, penyimpanan konfigurasi, render widget frontend, kegagalan saat token kosong, kegagalan saat verifikasi gagal, keberhasilan saat token valid, dan disable safeguard).
    * **Status automated test suite:** 29 test cases, 280 assertions lulus 100% (Green).
16. **Milestone 16: Fitur Prioritas 2 — Section FAQ & Testimoni (Component Builder) serta XML Sitemap Otomatis**
    * **Section Tipe FAQ (`faq`) pada Dynamic Component Builder:**
      - Menambahkan tipe komponen `faq` dengan badge oranye `FAQ` pada [`resources/views/backend/setting/design.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/design.blade.php).
      - Repeater pertanyaan & jawaban dinamis pada modal admin Section Builder dengan penanganan input otomatis.
      - Membangun view partial frontend [`resources/views/frontend/sections/faq.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/faq.blade.php) yang mengadopsi styling Accordion `.faq .faq-list` bawaan template Anyar (Bootstrap 5 collapse data attributes & ikon chevron otomatis).
    * **Section Tipe Testimoni (`testimonials`):**
      - Menambahkan tipe komponen `testimonials` dengan badge ungu `Testimoni` pada modal admin Section Builder.
      - Repeater ulasan klien: nama, peran/instansi, rating bintang (1-5), dan isi ulasan.
      - Membangun view partial frontend [`resources/views/frontend/sections/testimonials.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/testimonials.blade.php) yang memanfaatkan slider carousel `Swiper.js` bawaan template (`.testimonials-slider.swiper`) lengkap dengan quote icons dan pagination bullets.
    * **Wiring Backend & Delegasi Beranda:**
      - Memperbarui [`App\Http\Controllers\DesignController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/DesignController.php) (`savesection` & `getsection`) untuk validasi, sanitasi, dan encoding JSON terstruktur tipe `faq` dan `testimonials`.
      - Menghubungkan delegasi partial ke [`resources/views/index.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/index.blade.php).
    * **XML Sitemap Otomatis (`/sitemap.xml`) & `robots.txt`:**
      - Membuat controller publik [`App\Http\Controllers\Frontend\SitemapController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/SitemapController.php) dan route `GET /sitemap.xml` di [`routes/web.php`](file:///d:/site/aplikasi/salimapps/routes/web.php).
      - Membangun template sitemap XML standar schema `http://www.sitemaps.org/schemas/sitemap/0.9` di [`resources/views/frontend/sitemap.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sitemap.blade.php) yang mengindeks Homepage (`priority 1.0`), Contact (`priority 0.8`), seluruh Pages terbit (`priority 0.8`, `weekly`), dan seluruh Posts terbit (`priority 0.7`, `weekly`) dengan timestamp `<lastmod>`.
      - Memperbarui [`public/robots.txt`](file:///d:/site/aplikasi/salimapps/public/robots.txt) dengan arahan `Sitemap: /sitemap.xml`.
    * **Automated Feature Tests:**
      - `test_section_faq_and_testimonials_component_builder_crud_and_rendering`
      - `test_xml_sitemap_generation`
    * **Status automated test suite:** 31 test cases, 309 assertions lulus 100% (Green).
17. **Milestone 17: Fitur Prioritas 3 — Google Analytics (GA4) & Custom Scripts serta Admin Activity Log (Audit Trail)**
    * **Google Analytics 4 & Custom Tracking Scripts:**
      - Menambahkan tab navigasi baru *Analytics & Script* di [`resources/views/backend/setting/config.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/config.blade.php).
      - Menyediakan input untuk GA4 Measurement ID (`config_ga_id`), Custom Head Scripts sebelum `</head>` (`config_custom_head`), dan Custom Body Scripts sebelum `</body>` (`config_custom_body`).
      - Menyuntikkan script dinamis secara aman di [`resources/views/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/main.blade.php) via `ViewServiceProvider`.
    * **Admin Activity Log / Audit Trail Enterprise:**
      - Menjalankan migrasi `2026_11_03_000004_create_activity_logs_table.php` (`log_id`, `user_id`, `username`, `action`, `module`, `description`, `old_values`, `new_values`, `ip_address`, `user_agent`, timestamps).
      - Menjalankan migrasi `2026_11_03_000005_add_activity_log_permission_to_admin_groups.php` untuk izin `menu-activity-log` Super Admin.
      - Membangun model [`App\Models\ActivityLog`](file:///d:/site/aplikasi/salimapps/app/Models/ActivityLog.php) dengan helper logging statis `ActivityLog::record()` dan sanitasi query DataTables `getDataTable()`.
      - Membangun controller [`App\Http\Controllers\ActivityLogController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/ActivityLogController.php) dengan server-side DataTables, filter modul & aksi, detail modal dengan JSON viewer perubahan data, bulk delete, dan clear all logs.
      - Membangun antarmuka admin di [`resources/views/backend/setting/activity_log.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/activity_log.blade.php).
      - Mengintegrasikan logging otomatis di `LoginController` (login/logout), `ConfigController` (perubahan konfigurasi), `PageController` (buat/ubah/hapus halaman), `PostController` (buat/ubah/hapus artikel), `DesignController` (buat/ubah/hapus section), dan `ContactController` (ubah status/hapus pesan).
      - Menambahkan menu `menu-activity-log` di [`App\Helpers\Menu`](file:///d:/site/aplikasi/salimapps/app/Helpers/Menu.php) dan kamus bahasa Indonesia/Inggris (`activity_log.php`, `sidebar.php`, `config.php`).
    * **Automated Feature Tests:**
      - `test_google_analytics_and_custom_scripts_config_and_frontend_injection`
      - `test_activity_log_audit_trail_crud_filtering_and_security`
    * **Status automated test suite:** 33 test cases, 339 assertions lulus 100% (Green).
18. **Milestone 18: Notification Center Dropdown pada Header Admin & Quick Mark as Read**
    * **Komponen Dropdown Notifikasi Terpadu Header (`header.blade.php`):**
      - Menambahkan ikon lonceng (`fa-bell-o`) pada navbar header admin dengan badge penghitung pesan masuk belum dibaca (`notify-badge`) serta animasi pulse berdenyut.
      - Antarmuka dual-tab interaktif di dalam dropdown menu:
        - **Tab Pesan Masuk (Inbox):** Menampilkan daftar 5 pesan kontak terbaru yang belum dibaca lengkap dengan avatar inisial, nama pengirim, subjek, pesan singkat, dan timestamp relatif (`diffForHumans()`).
        - **Tab Aktivitas Sistem:** Menampilkan 5 riwayat log aktivitas admin terakhir dengan ikon modul berwarna dan timestamp.
      - Fitur quick action **Tandai Semua Dibaca** via AJAX tanpa reload halaman.
      - Tautan langsung ke halaman lengkap `/admin/contacts` dan `/admin/activity-log`.
    * **Backend & View Composition:**
      - Menambahkan method `markAllAsRead()` pada [`App\Http\Controllers\ContactController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/ContactController.php) dan rute `POST /admin/contacts/mark-all-read`.
      - View composer scoped khusus untuk `backend.common.header` di [`App\Providers\ViewServiceProvider`](file:///d:/site/aplikasi/salimapps/app/Providers/ViewServiceProvider.php) yang mengagregasi data pesan belum dibaca dan log aktivitas terkini.
      - Kamus bahasa ID & EN di `header.php` dan `contact.php`.
    * **Automated Feature Test:**
      - `test_header_notification_dropdown_and_mark_all_read` di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 34 test cases, 346 assertions lulus 100% (Green).
19. **Milestone 19: Modul Histori Login, Parent Menu Logs, DateTimePicker, & Konvensi Anti-Reset Konfigurasi**
    * **Histori Login & Manajemen Parent Menu:**
      - Modul audit histori login pengguna di [`resources/views/backend/users/login_history.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/users/login_history.blade.php) dengan server-side DataTables, filter status, perangkat, dan integrasi Tempus Dominus DateTimePicker bawaan template.
      - Pengelompokan submenu `menu-login-history` dan `menu-activity-log` di bawah parent menu `menu-logs` (ikon `fa-history`) dengan auto-parent permission resolution di [`App\Helpers\Menu`](file:///d:/site/aplikasi/salimapps/app/Helpers/Menu.php).
      - Menambahkan migrasi idempotent `2026_11_04_000001_add_config_navbar_logo_to_configs.php` dan `2026_11_04_000002_add_menu_logs_permission_to_admin_groups.php`.
    * **Penyelesaian Masalah Config Reset & Konvensi Anti-Reset:**
      - Mendiagnosis penyebab teresetnya konfigurasi website: pengujian automated test (`artisan test`) berjalan pada live development database di mana test case yang menguji config melakukan mutasi dan hardcoded cleanup (menyetel `value = ''` pada `config_image`, `config_navbar_logo`, dsb.).
      - Menambahkan proteksi global otomatis pada [`Tests\TestCase`](file:///d:/site/aplikasi/salimapps/tests/TestCase.php): snapshot tabel `configs` saat `setUp()` dan pemulihan (restore) otomatis seluruh nilai awal pada `tearDown()`.
      - Menghapus seluruh baris cleanup destruktif di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
      - Menetapkan aturan resmi pada [`docs/CONVENTIONS.md`](file:///d:/site/aplikasi/salimapps/docs/CONVENTIONS.md) Bagian 7.3: larangan keras mereset atau mengosongkan data konfigurasi pengguna.
    * **Status automated test suite:** 38 test cases, 396 assertions lulus 100% (Green), state konfigurasi database 100% terjaga dan aman.
20. **Milestone 20: Desain Modern Tiap Section Frontend & Tipografi Judul Garis Tengah (Section Title Dividers)**
    * **Desain Header Section Terpusat (`.section-title`):**
      - Merombak total implementasi lama Style 7 di [`public/assets/css/style.css`](file:///d:/site/aplikasi/salimapps/public/assets/css/style.css) yang sebelumnya kaku (menggunakan grid baris tetap 27px, latar belakang abu-abu `#f8f8f8`, dan garis ganda merah `#c50000`).
      - Mengimplementasikan desain tipografi modern dengan garis aksen tengah horizontal yang mengapit judul: pseudo-elemen `::before` dan `::after` menggunakan smooth linear-gradient (`linear-gradient(90deg, transparent 0%, #ff5821 100%)` dan kebalikannya) dengan flexbox alignment vertikal yang otomatis presisi di tengah, responsif di seluruh layar ponsel dan desktop.
      - Menambahkan ornamen pemisah `.section-divider` (garis + titik aksen tema `#ff5821`) serta tipografi subjudul yang bersih dan elegan (`color: #64748b`, `max-width: 720px`).
    * **Peningkatan Komponen Visual Tiap Section:**
      - **Features (`features.blade.php`):** Kartu putih modern dengan radius 18px, border lembut, floating shadow, serta ikon interaktif dengan latar tema yang bertransisi dinamis saat di-hover.
      - **Latest Posts (`latest_posts.blade.php`):** Desain kartu artikel modern dengan efek zoom gambar halus, floating date badge di sudut atas gambar, cuplikan ringkasan teks 20 kata, dan tautan baca beranimasi.
      - **CTA (`cta.blade.php`):** Gradien warna tema modern (Primary, Dark, Success, Light), padding lapang, tipografi menonjol, dan tombol pill berefek hover shadow.
      - **FAQ (`faq.blade.php`):** Accordion bergaya kartu dengan border radius, transisi status aktif berwarna tema, dan tata letak tengah yang rapi.
      - **Testimonials (`testimonials.blade.php`):** Kartu testimoni terpusat dengan avatar lingkaran bergradien, bintang rating emas hangat, dan pagination swiper yang modern.
      - **Services (`style.css`):** Kartu layanan dengan tinggi adaptif (`min-height: 310px`), ikon melingkar bertransisi warna saat hover, dan tombol aksi terstruktur rapi di bagian bawah.
    * **Status automated test suite:** 38 test cases, 396 assertions lulus 100% (Green).
21. **Milestone 21: Penambahan Kolom Image / Gambar pada Tabel Artikel Admin (`admin/posts`)**
    * **Integrasi Frontend DataTables & Kamus Bahasa:**
      - Menambahkan kolom `column_image` di [`resources/lang/id/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/post.php) (`'Gambar'`) dan [`resources/lang/en/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/post.php) (`'Image'`).
      - Menambahkan header tabel `<th>{{ __('post.column_image') }}</th>` dan konfigurasi kolom DataTables pada [`resources/views/backend/info/post.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post.blade.php) pada indeks 1 (setelah checkbox).
      - Menambahkan custom renderer thumbnail gambar artikel berdimensi 48x48px (`object-fit: cover`, `border-radius: 6px`) dengan fallback thumbnail placeholder bila artikel belum memiliki gambar sampul.
      - Menyesuaikan indeks target DataTables untuk status (indeks 5) dan aksi (indeks 6), serta default sorting descending berdasarkan tanggal artikel (indeks 2).
    * **Backend Controller & Model Mapping:**
      - Memperbarui method `getPosts()` di [`App\Http\Controllers\PostController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PostController.php) untuk mengembalikan key `image` dengan pengecekan storage disk `public`, URL eksternal, atau gambar placeholder default (`uploads/images/no-image.png`).
      - Memperbarui whitelist urutan kolom `$columns` di [`App\Models\Post::getDataTable()`](file:///d:/site/aplikasi/salimapps/app/Models/Post.php) agar tetap sinkron dengan indeks kolom DataTables (`posts.post_id`, `posts.image`, `posts.created_at`, `posts.title`, `users.full_name`, `posts.status`).
    * **Automated Feature Test:**
      - Menambahkan assertion struktur JSON DataTables `image` dan verifikasi rendering kolom header gambar pada `test_datatables_endpoints_return_json` di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 38 test cases, 435 assertions lulus 100% (Green).
22. **Milestone 22: Halaman Semua Artikel Publik (`/posts`), Rute Dinamis, & Aktivasi Tautan Frontend**
    * **Rute & Controller Semua Artikel:**
      - Menambahkan route publik `GET /posts` (`name('front.posts')`) dan alias `GET /post` di [`routes/web.php`](file:///d:/site/aplikasi/salimapps/routes/web.php).
      - Mengembangkan method `allPosts(Request $request)` di [`App\Http\Controllers\Frontend\FrontPostController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontPostController.php) lengkap dengan SEO meta tags, paginasi 6 artikel per halaman, mapping gambar/avatar aman, dan ringkasan cuplikan teks.
    * **Aktivasi Tautan Navigasi & Tombol Frontend:**
      - Menjalankan migrasi `2026_11_05_000001_update_design_menu_article_link.php` untuk memperbarui menu `Artikel` pada konfigurasi `design_menu` dari `#` menjadi `/posts`.
      - Menambahkan proteksi fallback otomatis di [`resources/views/frontend/common/header.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/header.blade.php) dan footer [`resources/views/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/main.blade.php) yang memastikan link navbar/footer "Artikel" otomatis mengarah ke `route('front.posts')`.
      - Menambahkan tombol *CTA* bergaya modern *"Lihat Semua Artikel"* di bawah daftar artikel section homepage [`resources/views/frontend/sections/latest_posts.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/latest_posts.blade.php) beserta styling CSS tombol hover.
      - Menambahkan tautan *"Lihat Semua Artikel"* pada sidebar [`resources/views/frontend/common/side_right.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/side_right.blade.php) dan widget artikel footer.
      - Menyempurnakan template [`resources/views/frontend/info/post_category.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/post_category.blade.php) dengan state visual saat postingan kosong (*empty state*).
      - Menambahkan URL sitemap `/posts` pada [`resources/views/frontend/sitemap.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sitemap.blade.php).
    * **Kamus Bahasa & Automated Feature Test:**
      - Menambahkan terjemahan `'text_all_posts'` dan `'text_view_all_posts'` di [`resources/lang/id/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/post.php) dan [`resources/lang/en/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/post.php).
      - Menambahkan automated feature test `test_frontend_all_posts_route_and_active_links` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 39 test cases, 452 assertions lulus 100% (Green).
23. **Milestone 23: Tampilan Full-Width Halaman Semua Artikel Publik (`/posts`), Penghilangan Sidebar Search, & Paginasi Persisten**
    * **Penghilangan Elemen Pencarian & Template Mandiri Full-Width:**
      - Memisahkan render rute `/posts` dari template pencarian kategori ke view mandiri [`resources/views/frontend/info/posts.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/posts.blade.php).
      - Mengeliminasi elemen pencarian samping (`class="sidebar"`, `@include('frontend.common.side_right')`, dan search form input/button) sehingga halaman tampil penuh (*full-width*), bersih, dan lapang.
      - Menyajikan artikel dalam tata letak responsif 3-kolom (`col-lg-4 col-md-6`) dengan kartu modern `.post-card`, thumbnail zoom interaktif, badge kategori & tanggal, ringkasan cuplikan artikel 20 kata, avatar penulis, dan tautan baca beranimasi.
      - Menyediakan *empty state* informatif saat artikel belum tersedia.
    * **Peningkatan Komponen Paginasi Persisten (`pagination.blade.php`):**
      - Memodifikasi kondisi pengecekan di [`resources/views/frontend/common/pagination.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/pagination.blade.php) dari `@if ($paginator->hasPages())` menjadi `@if ($paginator->total() > 0)`.
      - Memastikan kontrol paginasi selalu tampak elegan di bawah grid artikel sekalipun jumlah data artikel belum melampaui batas *per-page* (menampilkan halaman 1 aktif dengan tombol panah disabled yang rapi).
      - Menambahkan baris informasi teks rentang artikel: `Menampilkan X - Y dari Z artikel`.
      - Menambahkan styling CSS `.pagination-2 li.disabled span`, `.pagination-2 li a.active`, dan `.pagination-2 .pagination-info` di [`public/assets/css/style.css`](file:///d:/site/aplikasi/salimapps/public/assets/css/style.css).
    * **Controller & Automated Feature Test:**
      - Memperbarui method `allPosts()` di [`App\Http\Controllers\Frontend\FrontPostController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontPostController.php) untuk me-render `frontend.info.posts`.
      - Menambahkan pengujian `assertDontSee('sidebar-item search-form')`, `assertDontSee('id="button-search"')`, dan `assertSee('pagination-2')` pada automated test `test_frontend_all_posts_route_and_active_links` di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 39 test cases, 455 assertions lulus 100% (Green).
24. **Milestone 24: Penyelarasan Presisi Tampilan Kartu Artikel & Paginasi Acuan Template Serta Integrasi Cuplikan Teks Singkat Konten**
    * **Penyelarasan Kartu Artikel Bersih (`.category-postst`):**
      - Merombak kartu artikel pada [`resources/views/frontend/info/posts.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/posts.blade.php) agar mengikuti presisi visual template acuan pengguna: gambar atas rata sisi (*flush top image*) dengan radius sudut kartu (`overflow: hidden`), teks kategori abu-abu polos di atas judul tanpa badge kotak, judul tebal elegan (`.title`), dan blok profil penulis melingkar 48px di bagian bawah kiri berdampingan dengan tanggal publikasi berformat `M d, Y` (misal: `Jun 30, 2022`).
      - Menyematkan cuplikan teks singkat konten artikel (`.post-excerpt`) yang dibatasi rapi 2 baris (`-webkit-line-clamp: 2`) dengan tipografi modern (`color: #64748b; font-size: 14px; line-height: 1.6`) sehingga seluruh kartu tetap memiliki tinggi yang proporsional dan tidak berantakan.
      - Menambahkan properti mass assignment `'status'` pada `$fillable` model [`App\Models\Post`](file:///d:/site/aplikasi/salimapps/app/Models/Post.php) dan memastikan query widget recent post footer hanya menyajikan artikel dengan status aktif (`where('status', 1)`).
    * **Penyelarasan Paginasi Minimalis (`.pagination-2`):**
      - Menyempurnakan komponen [`resources/views/frontend/common/pagination.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/pagination.blade.php) dan styling CSS [`public/assets/css/style.css`](file:///d:/site/aplikasi/salimapps/public/assets/css/style.css) menjadi gaya minimalis: tombol halaman aktif berbentuk kotak merah solid (`#e03a3c`) berteks putih, sedangkan nomor halaman lain dan panah navigasi berupa teks abu-abu bersih tanpa garis batas (*borderless*).
    * **Status automated test suite:** 39 test cases, 457 assertions lulus 100% (Green).
25. **Milestone 25: Tipe Komponen Section Klien & Logo (`clients`) pada Admin Themes Design (`admin/design`) & Rendering Homepage**
    * **Komponen Section Klien & Logo di Admin Design:**
      - Menambahkan tipe komponen section baru `'clients'` (*Logo Klien & Partner*) pada dropdown tipe section di modal [`resources/views/backend/setting/design.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/design.blade.php).
      - Menambahkan form dinamis Pane 7 (`#pane-section-clients`) yang memuat input sub-judul/pengantar klien, tombol tambah klien interaktif, dan tabel dinamis klien dengan kolom Logo, Nama Klien / Perusahaan, Tautan URL Website, dan tombol hapus baris.
      - Mendukung integrasi dua metode upload logo: pemilihan visual dari File Manager modal (`data-bs-toggle="image"`) dan tombol unggah langsung dari perangkat via AJAX endpoint `design.upload.image` tanpa harus berpindah halaman.
      - Menambahkan badge status tipe `Klien` berwarna biru pada daftar urutan section.
    * **Backend Controller & Serialisasi Data:**
      - Memperbarui method `savesection()`, `getsection()`, dan `uploadImage()` di [`App\Http\Controllers\DesignController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/DesignController.php) untuk memvalidasi minimal 1 klien, melakukan sanitasi strip_tags pada nama/URL klien, men-serialize ke format JSON, serta mengembalikan `path` penyimpanan gambar.
    * **Frontend Rendering & Desain Carousel Swiper:**
      - Mengembangkan template blade [`resources/views/frontend/sections/clients.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/clients.blade.php) menggunakan Swiper Carousel bawaan template (`.clients-slider.swiper`).
      - Menyajikan logo klien dalam carousel otomatis (*autoplay* 5 detik, transisi halus, dan paginasi bullet bertema) dengan transisi efek *grayscale* ke *full-color* saat hover dan zoom halus.
      - Dilengkapi proteksi penggandaan array slide otomatis (*dynamic multiplier*) saat data klien kurang dari 6 item agar perputaran *infinite loop* Swiper tetap berjalan mulus tanpa celah kosong.
      - Menambahkan styling lengkap `.clients.section-bg`, `.clients-slider`, dan `.swiper-slide` di [`public/assets/css/style.css`](file:///d:/site/aplikasi/salimapps/public/assets/css/style.css).
    * **Automated Feature Test:**
      - Menambahkan automated test case `test_section_clients_component_builder_crud_and_rendering` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 40 test cases, 472 assertions lulus 100% (Green).

26. **Milestone 26: Peningkatan Tabel DataTables Artikel Admin (`admin/posts`) - Metrik Ringkasan, Kolom Kategori & Views, Filter Spesifik, dan Toggle Cepat Status**
    * **Kartu Ringkasan Metrik (Summary Metric Cards):**
      - Menambahkan 4 kartu widget statistik AdminCAST (`.widget-stat`) di atas tabel artikel [`resources/views/backend/info/post.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post.blade.php): Total Artikel (biru), Artikel Terbit (hijau), Draf (kuning), dan Total Pembaca (cyan).
      - Dilengkapi helper `getMetrics()` pada [`App\Http\Controllers\PostController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PostController.php) dan fungsi JavaScript `updateMetricCards()` untuk memperbarui counter metrik secara *real-time* tanpa reload halaman setelah aksi status toggle, bulk, duplicate, trash, atau delete.
    * **Kolom Kategori & Statistik Pembaca (Views / Hits Counter):**
      - Menambahkan kolom **Kategori** (`column_categories`) dengan rendering *badge tag* rapi dan aman XSS (`escapeHtml`). Kategori dimuat secara *eager-loading* per halaman dari relasi `post_tags` & `post_category` untuk performa tinggi tanpa N+1 query.
      - Menambahkan kolom **Pembaca** (`column_views`) yang menampilkan akumulasi *pageviews* (`posts.views`) dengan badge berikon mata (`<i class="fa-solid fa-eye text-primary"></i>`).
    * **Toolbar Filter Spesifik & Reset Filter:**
      - Menambahkan dropdown filter Status, dropdown filter Kategori dinamis, dropdown filter Penulis (Author), input pencarian responsif, dan tombol Reset Filter (`#button-reset-filter`).
      - Query DataTables pada [`App\Models\Post::getDataTable`](file:///d:/site/aplikasi/salimapps/app/Models/Post.php) dioptimalkan dengan filter `category_id` (via `whereExists` subquery anti-duplikasi), filter `user_id`, dan pencarian multi-kolom (judul, tanggal, nama penulis, dan nama kategori).
    * **Toggle Cepat Status (Click-to-Publish):**
      - Badge status diubah menjadi tombol interaktif ber-tooltip (`.status-toggle`) yang dapat diklik langsung oleh admin untuk mengubah status antara *Published* (1) dan *Draft* (2).
      - Endpoint AJAX baru `posts.toggle.status` (`/admin/posts/toggle-status`) mencatat riwayat perubahan status ke `ActivityLog`, mengembalikan notifikasi SweetAlert Toast, memperbarui data tabel, dan memperbarui counter metrik secara asinkron.
    * **Lokalisasi Bahasa (ID & EN):**
      - Melengkapi seluruh kunci kamus bahasa di [`resources/lang/id/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/post.php) dan [`resources/lang/en/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/post.php).
    * **Automated Feature Test:**
      - Menambahkan automated test case `test_posts_admin_table_features_filters_metrics_and_status_toggle` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 41 test cases, 509 assertions lulus 100% (Green).

27. **Milestone 27: Peningkatan Form Penulisan Artikel Admin (`admin/posts/add` & `edit`) - Custom Slug, Excerpt Manual, Estimasi Waktu Baca, dan Featured Flag**
    * **Database Schema Update:**
      - Menambahkan migrasi idempotent [`database/migrations/2026_11_05_000002_add_excerpt_and_featured_to_posts_table.php`](file:///d:/site/aplikasi/salimapps/database/migrations/2026_11_05_000002_add_excerpt_and_featured_to_posts_table.php) untuk kolom `excerpt` (`text` nullable) dan `is_featured` (`tinyInteger` default 0).
      - Menambahkan `excerpt` dan `is_featured` ke `$fillable` model [`App\Models\Post`](file:///d:/site/aplikasi/salimapps/app/Models/Post.php).
    * **Kustomisasi Slug URL & Auto-Slug Generator:**
      - Menambahkan input `slug` pada [`resources/views/backend/info/post_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post_form.blade.php) lengkap dengan *live URL preview* (`domain.com/post/slug`) dan tombol *Generate dari Judul* (`#button-generate-slug`).
      - Untuk artikel baru, slug otomatis tersinkronisasi dari pengetikan judul selama belum diedit secara manual.
      - Backend [`PostController@save`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PostController.php) memvalidasi keunikan slug kustom atau judul dengan method `generateUniqueSlug()`.
    * **Estimasi Waktu Baca (*Reading Time Estimator*):**
      - Menambahkan badge indikator live di atas editor Summernote: menghitung total kata secara real-time dan mengestimasi durasi baca (rumus 200 kata/menit, e.g. `~2 menit baca (320 kata)`). Terhubung dengan event callback `onChange` dan `onKeyup` Summernote.
    * **Field Ringkasan Manual (*Custom Excerpt*):**
      - Menambahkan textarea ringkasan dengan indikator penghitung karakter dinamis (rekomendasi maks 200 karakter).
      - Diintegrasikan ke frontend ([`FrontPostController@allPosts`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontPostController.php) dan [`latest_posts.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/latest_posts.blade.php)): jika ringkasan manual diisi, sistem memprioritaskan ringkasan tersebut; jika kosong, tetap fallback otomatis ke potongan 20 kata dari konten.
    * **Artikel Unggulan (*Featured Post Toggle*):**
      - Menambahkan toggle switch *"Artikel Unggulan / Pilihan Redaksi"*, tersimpan ke kolom `is_featured`.
      - Pada tabel daftar artikel admin ([`post.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post.blade.php)), artikel unggulan ditandai dengan badge bintang emas (`<i class="fa-solid fa-star text-warning"></i>`) di samping judul.
    * **Desain Split 2 Kolom (Kiri 60% & Kanan 40%):**
      - Merestrukturisasi tata letak form [`resources/views/backend/info/post_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post_form.blade.php) menjadi dua kolom proporsional pada desktop:
        - **Kolom Kiri (60%):** Area penulisan utama (Judul, Slug URL & generator/preview, Editor Konten Summernote dengan indikator waktu baca, dan Ringkasan Manual/Excerpt).
        - **Kolom Kanan (40%):** Sidebar kontrol & metadata (Card Aksi/Simpan & Batal, Switch Artikel Unggulan, Dropdown Kategori & tambah kategori cepat, Upload/pilih Gambar Sampul, dan Tab Pengaturan SEO).
    * **Perbaikan Posisi Sejajar Tombol Tambah Kategori & Spacing Toggle Switch:**
      - Memperbaiki tata letak elemen input kategori pada [`resources/views/backend/info/post_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post_form.blade.php): mengganti container `.input-group` fleksibel yang menyebabkan tombol turun ke baris baru dengan flexbox baris `d-flex align-items-stretch gap-1` (`flex-grow: 1; min-width: 0;` untuk Bootstrap-Select dan `flex-shrink: 0; width: 40px;` untuk tombol popover tambah kategori).
      - Menyesuaikan selector AJAX refresh setelah kategori baru dibuat agar menggunakan ID `#input-category` secara presisi.
      - Memperbaiki posisi switch toggle Artikel Unggulan (`#input-is-featured`) agar memiliki spacing/padding yang proporsional dan tidak mepet ke tepi garis kiri box/card (`d-flex gap-2 px-1` dengan `ms-0` untuk mengeliminasi negatif margin bawaan Bootstrap switch).
    * **Perbaikan Tampilan Palet Warna Summernote (Sejajar Kiri & Kanan) & Tombol More Color:**
      - Memperbaiki dropdown palet warna editor Summernote ([`public/assets/css/main.css`](file:///d:/site/aplikasi/salimapps/public/assets/css/main.css) dan [`post_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post_form.blade.php)): palet *Background Color* (kiri) dan *Text Color* (kanan) sebelumnya menumpuk vertikal akibat batas lebar `min-width: 337px` dengan `box-sizing: border-box`.
      - Diterapkan flexbox layout horizontal `display: flex !important; flex-direction: row !important; gap: 12px; min-width: 350px; width: max-content;` sehingga kedua palet tersusun berdampingan secara presisi, serta meratakan tombol reset dan select agar pas sejajar dengan grid warna.
      - Merapikan tombol split *More Color* pada toolbar Summernote (`.note-color`): menyatukan tombol warna terkini (`.note-current-color-button`) dan tombol panah dropdown (`.dropdown-toggle`) menjadi satu kesatuan split-button yang menyatu tanpa celah, serta menambahkan panah caret CSS `::after` yang presisi di tengah tombol toggle.
      - Mempercantik tombol aksi palet (*Transparent*, *Reset to default*, dan *Select* / custom color) dengan styling modern, warna hover halus, dan border yang rapi.
    * **Penyimpanan Artikel Tanpa Redirect (*Seamless Save / In-place Draft*):**
      - Mengubah alur simpan pada form artikel ([`resources/views/backend/info/post_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post_form.blade.php) & [`PostController@save`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PostController.php)): tombol "Simpan" kini tidak me-redirect pengguna kembali ke halaman tabel daftar artikel.
      - Backend mengembalikan token `primary_key` (terenkripsi) dan `slug` terkini. Form secara dinamis memperbarui `input[name="primary_key"]`, meng-update URL browser via `history.replaceState` ke mode edit (`/admin/posts/edit?primary_key=...`), dan mengubah judul form menjadi "Edit Artikel" sehingga simpan berikutnya langsung memperbarui artikel tanpa duplikasi.
      - Notifikasi keberhasilan ditampilkan via popup SweetAlert timer 1.5 detik yang ramah tanpa mengganggu proses penulisan. Pengguna dapat kembali ke daftar artikel kapan saja menggunakan tombol *Kembali* atau *Batal*.
    * **Tombol Pratinjau Artikel (*Live Article Preview*):**
      - Menambahkan tombol *Pratinjau* ganda pada halaman entry artikel ([`post_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post_form.blade.php)): tombol primer di sidebar card Aksi & Status (`#button-preview`) serta tombol pendamping pada header halaman (`#button-preview-head`).
      - Tautan URL slug pada area input slug dijadikan tautan interaktif yang dapat diklik langsung (`#slug-preview-link`) dengan ikon *open in new tab*.
      - Mekanisme pratinjau cerdas: tab baru dibuka secara tersinkronisasi untuk menghindari *popup blocker* browser, lalu sistem menyimpan draft/perubahan konten secara otomatis via AJAX ke database (`executePostSave`) sehingga artikel langsung tersedia di frontend `/post/{slug}` tanpa risiko error 404 ataupun tampilan usang (*outdated*).
      - Menambahkan translasi multi-bahasa lengkap pada [`resources/lang/id/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/post.php) dan [`resources/lang/en/post.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/post.php).
    * **Perbaikan & Aktivasi Fitur View / Penghitung Pembaca Artikel (*Article Pageviews Tracking*):**
      - Mengaktifkan pelacakan jumlah pembaca (*views counter*) pada [`FrontPostController@index`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontPostController.php): sebelumnya kolom `posts.views` tidak pernah di-increment sehingga metrik pembaca selalu bernilai 0 di seluruh sistem.
      - Menerapkan mekanisme pelacakan sesi anti-spam (`session('viewed_post_' . $id)`) sehingga setiap pembaca dihitung 1 kali per sesi tanpa spam refresh ganda berulang.
      - Mengubah relasi query `index()` menjadi `leftJoin('users', ...)` dengan fallback `$post->full_name ?: 'Admin'` agar artikel selalu dapat dimuat normal tanpa 404.
      - Menampilkan indikator jumlah pembaca pada metadata artikel frontend ([`resources/views/frontend/info/post.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/post.blade.php)) dan kartu artikel daftar `/posts` ([`resources/views/frontend/info/posts.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/info/posts.blade.php)).
      - Memperbaiki URL tautan aksi "Lihat Postingan" pada DataTables admin ([`PostController@getDataTable`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PostController.php)) menggunakan URL absolut `url('/post/' . $post->slug)` untuk menjamin kompatibilitas lingkungan localhost maupun virtual host.
      - Memperbaiki kunci translasi tombol lihat artikel pada [`post.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/post.blade.php) dari `page.text_view` menjadi `post.text_view`.
    * **Automated Feature Test:**
      - Menambahkan automated test case `test_post_form_custom_slug_excerpt_reading_time_and_featured_flag` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
      - Memperbarui pengujian `test_seo_meta_per_page_and_post` dan `test_posts_admin_table_features_filters_metrics_and_status_toggle` untuk memvalidasi increment views dan keabsahan URL frontend.
    * **Status automated test suite:** 42 test cases, 556 assertions lulus 100% (Green).
28. **Milestone 28: Peningkatan Modul Halaman Statis Admin (`admin/pages`) - Metrik Ringkasan, Toggle Cepat Status, Split 2-Kolom, Custom Slug, & Live Preview**
    * **Kartu Ringkasan Metrik Halaman (Page Metric Cards):**
      - Menambahkan 4 kartu widget statistik AdminCAST di atas tabel halaman [`resources/views/backend/info/page.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/page.blade.php): Total Halaman (biru), Halaman Terbit (hijau), Draf (kuning), dan Kotak Sampah (merah).
      - Menambahkan helper `getMetrics()` pada [`PageController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/PageController.php) dan fungsi JavaScript `updateMetricCards()` untuk sinkronisasi live tanpa reload halaman.
    * **Toggle Cepat Status Publikasi (Click-to-Publish):**
      - Kolom status pada tabel diubah menjadi tombol interaktif `.status-toggle` ber-tooltip untuk beralih instan antara *Published* (1) dan *Draft* (2).
      - Endpoint AJAX baru `pages.toggle.status` (`/admin/pages/toggle-status`) mencatat riwayat perubahan status ke `ActivityLog`, memperbarui metrik, dan menampilkan SweetAlert toast notifikasi.
      - Memperbaiki tautan aksi "Lihat Halaman" pada DataTables menggunakan URL absolut `url('/page/' . $page->slug)` serta tautan klik langsung pada judul halaman.
    * **Desain Form Halaman Split 2-Kolom (Kiri 60% & Kanan 40%):**
      - Merombak form [`resources/views/backend/info/page_form.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/page_form.blade.php) menjadi dua kolom proporsional pada desktop:
        - **Kolom Kiri (60%):** Judul halaman, kustomisasi slug URL & tombol *Generate dari Judul*, live slug preview link, serta Editor Konten Summernote dengan indikator estimasi durasi baca (*Reading Time* live).
        - **Kolom Kanan (40%):** Card Aksi & Status (Simpan, Pratinjau, Batal, switch status, dan tipe kategori halaman), Card Upload/Pilih Gambar Sampul via File Manager, dan Card Optimasi Mesin Pencari (SEO).
    * **Penyimpanan In-Place & Tombol Pratinjau Halaman (*Live Page Preview*):**
      - Mengubah alur simpan pada `PageController@save` mengembalikan `primary_key` (terenkripsi) dan `slug` terkini. Form melakukan in-place update URL browser via `history.replaceState` dan menampilkan SweetAlert toast tanpa me-redirect keluar form.
      - Menambahkan tombol *Pratinjau* ganda: `#button-preview` di sidebar card dan `#button-preview-head` di header halaman samping tombol kembali. Alur preview secara otomatis menyimpan perubahan draft terlebih dahulu sebelum membuka rute `/page/{slug}` di tab baru.
    * **Kamus Bahasa & Model Update:**
      - Menambahkan properti mass assignment `'status'` dan `'is_page'` pada `$fillable` model [`App\Models\Page`](file:///d:/site/aplikasi/salimapps/app/Models/Page.php).
      - Melengkapi seluruh kamus bahasa ID & EN di [`resources/lang/id/page.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/page.php) dan [`resources/lang/en/page.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/page.php).
    * **Automated Feature Test:**
      - Menambahkan automated test case `test_page_admin_features_metrics_quick_toggle_custom_slug_and_preview` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 43 test cases, 591 assertions lulus 100% (Green).
29. **Milestone 29: Modul Khusus Manajemen Kategori Artikel (`admin/categories`), Guard Deletion, & Integrasi Frontend**
    * **Modul Dedicated Kategori Artikel (`admin/categories`):**
      - Mengembangkan controller dedicated [`App\Http\Controllers\CategoryController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/CategoryController.php) dengan route `/admin/categories`, `/admin/categories/datatables`, `/admin/categories/detail`, `/admin/categories/save`, `/admin/categories/delete`, dan `/admin/categories/metrics`.
      - Menampilkan view modern di [`resources/views/backend/info/category.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/info/category.blade.php) dengan 3 metric cards statistik (*Total Kategori*, *Digunakan*, *Kosong*), DataTables server-side, search filter live, dan tombol aksi terpadu.
      - Modal interaktif form tambah/edit kategori dengan live slug preview dan auto-generate slug.
    * **Proteksi Penghapusan Berelasi (Deletion Guard):**
      - Pengecekan relasi artikel sebelum menghapus: jika kategori masih terhubung dengan minimal 1 artikel pada `post_tags`, penghapusan diblokir secara aman dengan pesan ramah (*"Kategori X tidak dapat dihapus karena masih digunakan oleh Y artikel"*).
      - Tombol hapus di baris tabel otomatis berstatus `disabled` dengan ikon gembok jika kategori sedang digunakan.
      - Kategori yang kosong (0 artikel) dapat dihapus secara instan baik via aksi satuan maupun bulk delete.
    * **Integrasi Frontend & Rute Publik Kategori:**
      - Menambahkan rute publik `GET /post/category/{slug}` (`name('front.post.category')`) pada [`App\Http\Controllers\Frontend\FrontPostController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/Frontend/FrontPostController.php) untuk menampilkan seluruh artikel berdasarkan kategori terpilih lengkap dengan SEO meta dan paginasi.
      - Menghubungkan badge kategori pada daftar semua artikel (`/posts`) dan tag artikel tunggal (`/post/{slug}`) langsung ke rute publik kategori.
    * **Sidebar, Hak Akses, & Kamus Bahasa:**
      - Menambahkan menu `menu-category` di bawah grup Informasi pada [`App\Helpers\Menu`](file:///d:/site/aplikasi/salimapps/app/Helpers/Menu.php).
      - Middleware [`App\Http\Middleware\Permissions`](file:///d:/site/aplikasi/salimapps/app/Http/Middleware/Permissions.php) diperbarui mendukung multi-permission separator pipa (`menu-post|menu-category`).
      - Kamus bahasa ID & EN lengkap di [`resources/lang/id/category.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/category.php) dan [`resources/lang/en/category.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/category.php).
    * **Automated Feature Test:**
      - Menambahkan automated test case `test_post_category_management_crud_metrics_prevention_and_frontend` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 44 test cases, 682 assertions lulus 100% (Green).
30. **Milestone 30: Peningkatan Modul Pesan Kontak Masuk (`admin/contacts`), Quick Action WhatsApp/Email, & Export CSV Stream**
    * **Peningkatan Modul Kontak & Quick Actions:**
      - Menambahkan 4 metric cards ringkasan statistik pada [`resources/views/backend/contact/index.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/contact/index.blade.php): *Total Pesan*, *Belum Dibaca* (kuning), *Sudah Dibaca* (biru), dan *Sudah Dibalas* (hijau).
      - Menambahkan tombol aksi cepat pada modal detail kontak:
        - **Balas Email:** Membuka `mailto:{email}?subject=Re:{subject}` langsung.
        - **Chat via WhatsApp:** Membuka tautan resmi `https://wa.me/{phone}?text=...` dengan konversi format nomor internasional Indonesia (`628xxx`) dan pesan sapaan otomatis.
        - **Tandai Sudah Dibalas:** Tombol 1-klik untuk memperbarui status pesan menjadi *Replied* (2) via AJAX tanpa reload halaman.
      - Menambahkan ikon badge WhatsApp langsung pada kolom nomor telepon tabel DataTables jika nomor telepon valid.
      - Menambahkan tombol *"Tandai Semua Dibaca"* langsung di toolbar halaman kontak.
    * **Fitur Export Streamed CSV dengan UTF-8 BOM:**
      - Menambahkan endpoint `GET /admin/contacts/export` pada [`App\Http\Controllers\ContactController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/ContactController.php).
      - Menggunakan native stream download memory-efficient dengan byte order mark (`\xEF\xBB\xBF`) agar file CSV terbuka sempurna dan rapi di Microsoft Excel maupun Google Sheets.
      - Mendukung filter status ekspor (`filter_status`).
      - Mencatat audit trail ekspor ke `ActivityLog`.
    * **Kamus Bahasa & Automated Feature Test:**
      - Menambahkan kamus bahasa ID & EN di [`resources/lang/id/contact.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/contact.php) dan [`resources/lang/en/contact.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/contact.php).
      - Menambahkan test case `test_contact_admin_metrics_whatsapp_reply_and_csv_export` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 45 test cases, 707 assertions lulus 100% (Green).
31. **Milestone 31: Modernisasi Dashboard Admin Utama (`admin/dashboard`), Widget Eksekutif, & Top Viewed Content Hub**
    * **Modernisasi Dashboard & Widget Metrik Eksekutif:**
      - Menggantikan tampilan placeholder kosong lama pada [`resources/views/backend/common/dashboard.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/common/dashboard.blade.php) dengan pusat kendali modern yang responsif dan interaktif.
      - **Row 1 (4 Kartu Metrik Interaktif):**
        - *Total Artikel:* Menampilkan total artikel, rincian terbit & draf, dan tautan langsung ke modul Artikel.
        - *Total Halaman:* Menampilkan total halaman statis, rincian terbit & draf, dan tautan langsung ke modul Halaman.
        - *Pesan Masuk Kontak:* Menampilkan total pesan dengan badge peringatan mencolok saat ada pesan belum dibaca.
        - *Total Pelanggan:* Menampilkan total pelanggan dan jumlah kategori artikel aktif.
      - **Row 2 (Konten Populer & Quick Hub):**
        - *Top 5 Most Viewed Articles:* Tabel interaktif artikel terpopuler berdasarkan jumlah tayangan (*views*), dilengkapi thumbnail sampul, kategori, penulis, badge tayangan api, serta tombol aksi cepat (pratinjau publik & edit admin).
        - *Pintasan Aksi Cepat:* Tombol pintas untuk menulis artikel baru, membuat halaman baru, mengelola kategori, mengatur desain tema, membuka file manager, serta tombol kunjungi website publik.
        - *Status Lingkungan Sistem:* Ringkasan versi Laravel 13, runtime PHP 8.5, status environment, dan indikator status sistem aktif.
      - **Row 3 (Pesan Kontak & Log Audit Terkini):**
        - *Pesan Kontak Terbaru:* Daftar 5 pesan masuk terkini dengan nama, email, subjek, cuplikan pesan, status badge, dan waktu relatif (*diffForHumans*).
        - *Log Aktivitas Terkini:* Jejak audit 6 aktivitas admin terbaru dengan badge tipe aksi dinamis, modul, deskripsi, pelaksana, dan alamat IP.
    * **Backend Aggregator & Kamus Bahasa:**
      - Memperbarui [`App\Http\Controllers\HomeController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/HomeController.php) untuk mengagregasi data ringkasan dari model `Post`, `Page`, `Contact`, `Customer`, `ActivityLog`, dan `PostCategory`.
      - Menambahkan kamus bahasa ID & EN lengkap di [`resources/lang/id/dashboard.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/dashboard.php) dan [`resources/lang/en/dashboard.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/dashboard.php).
    * **Automated Feature Test:**
      - Menambahkan test case `test_admin_dashboard_modern_executive_widgets_and_data` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 46 test cases, 723 assertions lulus 100% (Green).
32. **Milestone 32: Modernisasi Modul Manajemen Pelanggan (`admin/customers`), Kartu Metrik, Toggle Status Cepat, Form 2-Kolom, dan Ekspor CSV**
    * **Modernisasi Tampilan Tabel Pelanggan (`resources/views/backend/general/customer.blade.php`):**
      - Tiga kartu ringkasan metrik statistik (*Total Pelanggan*, *Pelanggan Aktif*, *Pelanggan Nonaktif*) dengan ikon interaktif dan pembaruan dinamis.
      - Tombol toggle status instan (`.status-toggle`) berbasis AJAX tanpa reload halaman, dilengkapi feedback SweetAlert toast dan sinkronisasi live kartu metrik.
      - Tombol aksi cepat: tautan chat WhatsApp instan dengan format nomor internasional Indonesia otomatis (`https://wa.me/62...`), tombol kirim email (`mailto:...`), tombol edit, dan tombol hapus.
      - Fitur ekspor CSV streamed (`#button-export`) dengan penanganan karakter UTF-8 BOM untuk kompatibilitas penuh dengan Microsoft Excel, mendukung filter status keaktifan.
      - Dukungan aksi massal (*bulk delete*) dengan konfirmasi modal SweetAlert2.
    * **Modernisasi Form Pelanggan (`resources/views/backend/general/customer_form.blade.php`):**
      - Desain responsif 2-kolom:
        - **Kolom Kiri (8 col):** Informasi identitas pelanggan (Nama lengkap kontak/perusahaan, Email, No. Telepon/WhatsApp, dan Alamat Lengkap).
        - **Kolom Kanan (4 col):** Kartu aksi & status (tombol simpan dengan spinner, tombol batal/kembali, switch status akun aktif/nonaktif) dan kartu foto profil/avatar dengan pemilih gambar File Manager popover (`data-bs-toggle="image"`) serta tombol reset foto.
      - Penyimpanan AJAX in-place tanpa perpindahan/reload halaman, memperbarui URL browser dengan `window.history.replaceState` ketika menambah pelanggan baru, dan notifikasi SweetAlert toast.
    * **Penyempurnaan Backend & Keamanan:**
      - Menambahkan `status` ke `$fillable` model [`app/Models/Customer.php`](file:///d:/site/aplikasi/salimapps/app/Models/Customer.php) dan relasi `user()`.
      - Mengubah `join('users')` menjadi `leftJoin('users')` pada query DataTable agar pelanggan yang tidak memiliki relasi user tetap tampil secara utuh tanpa tereduksi.
      - Menambahkan endpoint `POST /admin/customers/toggle-status`, `GET /admin/customers/metrics`, dan `GET /admin/customers/export` pada [`app/Http/Controllers/CustomerController.php`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/CustomerController.php).
      - Pencatatan jejak audit `ActivityLog` untuk pembuatan, pembaruan, penghapusan, perubahan status, dan ekspor CSV pelanggan.
    * **Lokalisasi Bilingual & Pengujian:**
      - Sinkronisasi kamus bahasa ID & EN lengkap di [`resources/lang/id/customer.php`](file:///d:/site/aplikasi/salimapps/resources/lang/id/customer.php) dan [`resources/lang/en/customer.php`](file:///d:/site/aplikasi/salimapps/resources/lang/en/customer.php).
      - Menambahkan test case `test_customer_admin_metrics_toggle_status_and_csv_export` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 47 test cases, 766 assertions lulus 100% (Green).
33. **Milestone 33: Modernisasi Modul Manajemen Pengguna & Grup Akses (`admin/users` & `admin/usergroup`), Proteksi Keamanan, Form 2-Kolom, & Ekspor CSV**
    * **Modernisasi Manajemen Pengguna (`resources/views/backend/users/user.blade.php`):**
      - Tiga kartu ringkasan metrik statistik (*Total Pengguna*, *Pengguna Aktif*, *Pengguna Nonaktif*) dengan ikon interaktif dan live sync AJAX.
      - Filter ganda dinamis: Filter Status (Semua, Aktif, Nonaktif) dan Filter Grup Pengguna (Role).
      - Quick click-to-toggle status akun instan (`.status-toggle`) via AJAX tanpa refresh halaman, dilengkapi proteksi anti-nonaktifkan akun sendiri (*self-deactivation protection*).
      - Integrasi aksi cepat: tautan chat WhatsApp instan dengan nomor Indonesia otomatis terformat internasional (`https://wa.me/62...`), tautan korespondensi email (`mailto:`), edit, dan hapus.
      - Proteksi hapus tingkat tinggi (*self-deletion guard*): Mencegah penghapusan akun Administrator utama (ID 1) dan akun pengguna yang sedang aktif login, memberikan modal/toast peringatan informatif.
      - Ekspor CSV streamed (`#button-export`) ber-UTF-8 BOM yang mendukung filter status dan grup pengguna.
    * **Modernisasi Form Pengguna (`resources/views/backend/users/user_form.blade.php`):**
      - Desain responsif 2-kolom:
        - **Kolom Kiri (8 col):** Informasi akun dan identitas (Username, Nama Lengkap, Email, No. Telepon/WhatsApp, Grup Pengguna/Role, Password & Konfirmasi).
        - **Kolom Kanan (4 col):** Kartu aksi simpan/kembali, switch status akun aktif/nonaktif, dan kartu avatar/foto profil dengan File Manager image picker (`data-bs-toggle="image"`) serta tombol reset foto.
      - In-place AJAX save tanpa refresh halaman dengan `window.history.replaceState` untuk update URL saat membuat user baru.
    * **Modernisasi Grup Pengguna & Hak Akses (`resources/views/backend/users/user_group.blade.php` & `user_group_form.blade.php`):**
      - Dua kartu metrik grup (*Total Grup* dan *Total Pengguna Terdaftar dalam Grup*).
      - Tabel grup dengan kolom jumlah pengguna (`users_count`), proteksi penghapusan grup Administrator utama (ID 1), dan pencegahan penghapusan grup yang masih memiliki anggota aktif.
      - Form hak akses hierarkis (*Permission Tree*) modern dengan styling Bootstrap 5, tombol *Pilih Semua* (`#btn-check-all`), *Batal Semua* (`#btn-uncheck-all`), dan auto-check parent-child interaktif.
    * **Penyempurnaan Backend & Keamanan (`UserController.php` & `UserGroupController.php`):**
      - Endpoint: `GET /admin/users/metrics`, `POST /admin/users/toggle-status`, `GET /admin/users/export`, dan `GET /admin/usergroup/metrics`.
      - Relasi Eloquent `UserGroup::hasMany(User::class)` dan query DataTable `withCount('users')`.
      - Pencatatan jejak audit `ActivityLog` untuk pembuatan, pembaruan, penghapusan, perubahan status, dan ekspor CSV pengguna/grup.
    * **Lokalisasi Bilingual & Pengujian:**
      - Penyempurnaan kamus bahasa ID & EN lengkap di `resources/lang/id/user.php`, `resources/lang/en/user.php`, `resources/lang/id/usergroup.php`, dan `resources/lang/en/usergroup.php`.
      - Menambahkan test case `test_user_and_usergroup_admin_metrics_toggle_status_and_protections` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 48 test cases, 823 assertions lulus 100% (Green).
34. **Milestone 34: Modernisasi Modul Templat Surel (`admin/email`) & Siaran Surel Masal (`admin/mail/broadcast`), Bilah Merge Tags, Pratinjau Interaktif, dan Queue Dispatcher**
    * **Modernisasi Manajemen Templat Surel (`resources/views/backend/promotion/email/mail_template.blade.php`):**
      - Tiga kartu ringkasan metrik statistik (*Total Templat Surel*, *Pelanggan Aktif Siap Kirim*, dan *Total Log Siaran Email*) dengan live sync.
      - Tombol pintasan langsung ke halaman siaran email (`#button-broadcast-page`).
      - Tombol modal pratinjau instan (`.btn-preview-modal`) pada setiap baris tabel untuk mengintip tampilan visual rendered email tanpa harus masuk ke form edit.
      - Fitur pencarian instan dengan debounce, seleksi baris massal, dan hapus templat dengan konfirmasi SweetAlert2.
    * **Modernisasi Form Templat Surel (`resources/views/backend/promotion/email/mail_template_form.blade.php`):**
      - Desain responsif 2-kolom:
        - **Kolom Kiri (8 col):** Subjek/Nama Templat (`template_name`), Bilah Pintasan Variabel Dinamis (*Merge Tags Toolbar*) dengan tombol chip interaktif (`{customer_name}`, `{email}`, `{app_name}`, `{date}`) yang menyisipkan tag langsung ke posisi kursor Summernote, dan editor visual yang mendukung upload gambar server ke `uploads/images/emails`.
        - **Kolom Kanan (4 col):** Kartu aksi (simpan in-place, buka modal live preview), dan kartu panduan referensi variabel dinamis.
      - Modal Pratinjau Langsung (*Live Email Preview Modal*): Mensimulasikan tampilan email client asli lengkap dengan data dummy pengganti merge tags.
      - In-place AJAX save tanpa reload halaman, memperbarui URL browser dengan `window.history.replaceState` ketika membuat templat baru.
    * **Modernisasi Halaman Siaran Email (`resources/views/backend/promotion/email/mail_broadcast.blade.php`):**
      - Desain 2-kolom interaktif:
        - **Kolom Kiri (6 col):** Form konfigurasi siaran (pilihan templat dengan selectpicker pencarian, pilihan pelanggan penerima dengan tombol *Pilih Semua* dan *Batal Pilihan*, serta live counter jumlah penerima terpilih).
        - **Kolom Kanan (6 col):** Mockup kartu email client modern yang secara reaktif menampilkan pratinjau rendered email saat templat dipilih.
      - Dialog konfirmasi SweetAlert2 sebelum pengiriman yang merinci jumlah penerima dan nama templat.
      - Pengiriman massal asinkron via `Mail::to()->queue(new BroadcastMail())` dengan substitusi merge tags otomatis (`{customer_name}`, `{email}`, `{app_name}`, `{date}`).
    * **Penyempurnaan Backend & Keamanan (`EmailController.php` & `Email.php`):**
      - Rute & Endpoint: `GET /admin/mailtemplate/metrics`, `GET /admin/mailtemplate/preview/{id}`, `GET /admin/mailtemplate/content/{id}`, dan `POST /admin/mail/submit`.
      - Mengubah `join('users')` menjadi `leftJoin('users')` pada query DataTable agar templat tanpa relasi user tetap tampil utuh.
      - Relasi `Email::belongsTo(User::class)` dan filter penerima aktif di `Email::getCustomers()`.
      - Pencatatan jejak audit `ActivityLog` untuk pembuatan, pembaruan, penghapusan templat, serta log pengiriman siaran email massal.
    * **Lokalisasi Bilingual & Pengujian:**
      - Penyempurnaan kamus bahasa ID & EN lengkap di `resources/lang/id/email.php` dan `resources/lang/en/email.php`.
      - Menambahkan test case `test_email_template_and_broadcast_features_metrics_preview_and_queue` pada [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php).
    * **Status automated test suite:** 49 test cases, 864 assertions lulus 100% (Green).

---

### 8. Referensi Dokumen Konvensi & SOP Pencatatan Berkelanjutan

Untuk menjaga konsistensi jangka panjang arsitektur SalimApps, panduan teknis operasional telah dipisahkan ke dalam dokumen standar koding:

* **Dokumen Konvensi:** [`docs/CONVENTIONS.md`](file:///d:/site/aplikasi/salimapps/docs/CONVENTIONS.md)
  * Standar runtime PHP 8.5 & Slim Skeleton Laravel 13.
  * Standar sanitasi `HtmlSanitizer` pada editor Summernote.
  * Standar async image upload (anti-Base64 database bloat).
  * Standar sanitasi query DataTables (whitelist kolom, sorting, dan clamping limit anti-DoS).
  * Standar migrasi database idempotent (`hasTable`).
  * Standar penulisan automated test (Unit & Feature).
  * Format commit Git (Conventional Commits).

> [!IMPORTANT]
> **Kebijakan Proyek (Living Documentation):**
> Setiap penambahan modul, perubahan arsitektur, atau pembaruan konfigurasi pada aplikasi SalimApps **wajib** dicatat ke dalam dokumen PRD ini pada seksi riwayat eksekusi dan diselaraskan dengan aturan di `docs/CONVENTIONS.md`.
