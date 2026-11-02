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
293: 12. **Milestone 12: Hybrid Component Builder untuk Dynamic Sections (`design.blade.php`, `DesignController`, & `index.blade.php`)**
294:     * Mengembangkan arsitektur **Hybrid Component Builder** yang mendukung beragam tipe section tanpa mengubah skema penyimpanan konten (100% backward compatible):
295:       - `html`: Editor Rich Text Summernote dengan sanitasi HTML otomatis (`HtmlSanitizer::clean`).
296:       - `cta`: Call-to-Action banner interaktif dengan pengaturan judul, subjudul, teks & tautan tombol, serta palet tema (Primary, Dark, Success/WhatsApp Green, Light).
297:       - `features`: Grid fitur/layanan modern dengan icon repeater dinamis (tambah/hapus baris icon, judul, & deskripsi secara fleksibel).
298:       - `latest_posts`: Grid artikel & berita terkini yang ditarik otomatis secara dinamis dari basis data blog (opsi 3, 6, 9 postingan).
299:     * Migrasi database idempotent:
300:       - Menambahkan kolom `section_type` (default `'html'`) pada tabel `sections` via migrasi `2026_11_02_000001_add_section_type_to_sections_table.php`.
301:       - Memperbarui skema dasar `database/migrations/2025_03_25_000000_create_sections_table.php`.
302:     * Hardening backend model & controller:
303:       - `App\Models\Config::addSection` & `editSection`: Menyimpan atribut `section_type` dan payload JSON konten terstruktur.
304:       - `DesignController::savesection`: Validasi kontekstual per tipe section (CTA butuh teks & URL tombol, Features butuh minimal 1 item fitur), sanitasi tag input, dan kompilasi payload JSON.
305:       - `DesignController::getsection`: Mengembalikan properti `type` dan `data` JSON yang terurai otomatis untuk dikonsumsi frontend admin modal.
306:     * Membangun modul frontend Blade partials:
307:       - [`resources/views/frontend/sections/cta.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/cta.blade.php): Banner responsif elegan dengan dukungan gradasi warna dan tombol CTA rounded pill.
308:       - [`resources/views/frontend/sections/features.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/features.blade.php): Grid card modern dengan efek hover mengangkat dan ikon badge bundar transparan.
309:       - [`resources/views/frontend/sections/latest_posts.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/sections/latest_posts.blade.php): Card artikel terintegrasi dengan thumbnail cover, tanggal publikasi, dan cuplikan teks.
310:       - [`resources/views/index.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/index.blade.php): Render kondisional delegasi partials dengan fallback sempurna untuk section HTML murni terdahulu.
311:     * Antarmuka Admin Modal & Manajemen Section di [`resources/views/backend/setting/design.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/setting/design.blade.php):
312:       - Menampilkan badge visual tipe komponen di daftar section (`HTML`, `CTA`, `Fitur`, `Blog`).
313:       - Dropdown seleksi tipe section (`#select-section-type`) yang secara dinamis beralih pane (`#pane-section-html`, `#pane-section-cta`, `#pane-section-features`, `#pane-section-latest_posts`).
314:       - Repeater tabel item fitur dinamis (tambah, edit, dan hapus baris fitur).
315:       - Pembersihan menyeluruh `resetSectionModal()` saat modal dibuka/ditutup (anti data tertinggal).
316:       - Pengisian data otomatis pada `editSection(section_id)` sesuai tipe komponen.
317:     * Mengembangkan automated feature test:
318:       - `test_section_hybrid_component_builder_crud_and_rendering` (memvalidasi CRUD simpan CTA, Features, Latest Posts, getsection API JSON, render badge di admin, dan render elemen di frontend landing page).
319:     * Status automated test suite: 24 test cases, 185 assertions lulus 100% (Green).
320: 13. **Milestone 13: Multiple Language (i18n) UI Localization & Language Switcher (`LocalizationMiddleware`, `LocaleController`, & `header.blade.php`)**
321:     * Menerapkan sistem multi-bahasa Level 1 (Antarmuka UI & Teks Statis) berbasis Clean URL (Opsi A) dengan penyimpanan sesi (`session('locale')`):
322:       - Mendukung bahasa Indonesia (`id`) dan Inggris (`en`).
323:       - Membuat middleware global [`App\Http\Middleware\LocalizationMiddleware`](file:///d:/site/aplikasi/salimapps/app/Http/Middleware/LocalizationMiddleware.php) yang didaftarkan pada grup `web` di [`bootstrap/app.php`](file:///d:/site/aplikasi/salimapps/bootstrap/app.php).
324:       - Membuat controller switch bahasa [`App\Http\Controllers\LocaleController`](file:///d:/site/aplikasi/salimapps/app/Http/Controllers/LocaleController.php) dan route `GET /lang/{locale}` di [`routes/web.php`](file:///d:/site/aplikasi/salimapps/routes/web.php) dengan validasi whitelist locale dan redirect back otomatis.
325:     * Melengkapi seluruh kamus bahasa Indonesia (`resources/lang/id/`) dengan paritas 100% terhadap `resources/lang/en/`:
326:       - `resources/lang/id/home.php`: Menu header, footer, pesanan, dan pencarian.
327:       - `resources/lang/id/sidebar.php`: Menu dasbor, halaman, postingan, konfigurasi, tema, dan alat.
328:       - `resources/lang/id/design.php`: Seluruh label tab, tombol aksi, dan pesan validasi section & slider.
329:       - `resources/lang/id/page.php`: Manajemen halaman, status draf/terbit, dan dialog konfirmasi.
330:       - `resources/lang/id/post.php`: Manajemen postingan artikel, kategori, dan notifikasi duplikasi.
331:       - `resources/lang/id/customer.php`: Manajemen data pelanggan, status aktif/nonaktif.
332:       - `resources/lang/id/email.php`: Manajemen templat surel dan siaran email broadcast.
333:       - `resources/lang/id/auth.php`, `passwords.php`, `pagination.php`, dan `validation.php`: Pesan standar autentikasi, reset kata sandi, penomoran halaman, dan validasi formulir.
334:     * Integrasi UI Language Switcher:
335:       - **Frontend Topbar ([`resources/views/frontend/common/header.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/frontend/common/header.blade.php)):** Tombol pemilih bahasa minimalis `ID | EN` dengan penanda status aktif tebal biru.
336:       - **Admin Navbar ([`resources/views/backend/common/header.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/common/header.blade.php)):** Dropdown pemilih bahasa dengan ikon globe, kode locale kapital, dan bendera `🇮🇩 Bahasa Indonesia` / `🇬🇧 English`.
337:       - **Atribut HTML Dinamis:** [`resources/views/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/main.blade.php) dan [`resources/views/backend/common/main.blade.php`](file:///d:/site/aplikasi/salimapps/resources/views/backend/common/main.blade.php) otomatis menyetel tag `<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">`.
338:     * Mengembangkan automated feature test:
339:       - `test_locale_switch_and_ui_translations` di [`tests/Feature/StarterkitTest.php`](file:///d:/site/aplikasi/salimapps/tests/Feature/StarterkitTest.php) (memvalidasi alur `/lang/id`, `/lang/en`, fallback invalid locale, render teks Indonesia & Inggris di frontend, serta render menu sidebar admin Indonesia & Inggris).
340:     * Status automated test suite: 25 test cases, 210 assertions lulus 100% (Green).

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


