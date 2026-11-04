# Standar & Konvensi Pengembangan SalimApps
## Modern Starterkit Architecture (Laravel 13 & PHP 8.5)

Dokumen ini merupakan panduan konvensi resmi (*coding standards, security guidelines, and architectural rules*) untuk seluruh pengembangan, pembaruan, dan pemeliharaan aplikasi **SalimApps**.

Setiap penambahan fitur, perubahan kode, atau *refactoring* **wajib** mematuhi aturan yang tercantum di bawah ini dan dicatat ke dalam dokumen PRD ([`docs/PRD-Upgrade-Laravel-13-SalimApps.md`](file:///d:/site/aplikasi/salimapps/docs/PRD-Upgrade-Laravel-13-SalimApps.md)).

---

## 1. Lingkungan Runtime & Eksekusi

### 1.1 Versi Engine PHP
* **Target Engine:** PHP `8.5.x` (64-bit NTS).
* **Path Binari Lokal:** `D:\laragon\bin\php\php-8.5.12-nts-Win32-vs17-x64\php.exe`.
* **Runner Standar:** Jalankan server development menggunakan skrip batch tunggal yang telah disediakan:
  ```cmd
  dev.bat
  ```
* **CLI Session:** Bila menjalankan perintah Artisan manual di terminal PowerShell, selalu muat path PHP 8.5 terlebih dahulu:
  ```powershell
  $env:PATH = "D:\laragon\bin\php\php-8.5.12-nts-Win32-vs17-x64;" + $env:PATH
  php artisan <command>
  ```

---

## 2. Arsitektur Framework (Laravel 13 Slim Skeleton)

### 2.1 File Skeleton Tunggal
* **Tanpa Kernel Terpisah:** Jangan membuat kembali `app/Http/Kernel.php` atau `app/Console/Kernel.php`. Seluruh konfigurasi middleware, routing, dan penanganan exception terpusat di:
  * [`bootstrap/app.php`](file:///d:/site/aplikasi/salimapps/bootstrap/app.php)
* **Pendaftaran Service Provider:** Seluruh provider didaftarkan secara deklaratif di:
  * [`bootstrap/providers.php`](file:///d:/site/aplikasi/salimapps/bootstrap/providers.php)
* **Middleware Alias:** Gunakan format alias modern di `bootstrap/app.php`:
  ```php
  ->withMiddleware(function (Middleware $middleware) {
      $middleware->alias([
          'admin' => \App\Http\Middleware\AdminMiddleware::class,
          'check.session' => \App\Http\Middleware\CheckUserSession::class,
          'permission' => \App\Http\Middleware\Permissions::class,
      ]);
  })
  ```

### 2.2 Controller & Routing
* **Resource / Action-Based Controller:** Controller tetap ringkas (*thin controller*). Logika sanitasi, manipulasi file berat, atau kalkulasi bisnis didelegasikan ke Helper atau Service Class.
* **Prefix & Naming Route:**
  * Area Admin: Rute backend menggunakan prefix `/admin` dan dilindungi oleh kombinasi middleware `['admin', 'check.session', 'permission:...']`.
  * Area Publik: Rute frontend menggunakan slug semantik (`/`, `/page/{slug}`, `/post/{slug}`).

---

## 3. Konvensi Bahasa PHP 8.5 & Eloquent

### 3.1 Type Safety & Strict Types
* Seluruh file helper, service, dan test baru **wajib** menyertakan `declare(strict_types=1);`.
* Gunakan parameter type hinting dan return type declaration secara eksplisit pada setiap method:
  ```php
  public static function clean(?string $html): string
  {
      // ...
  }
  ```

### 3.2 Eloquent Model Casts
* **Gunakan method `casts()`:** Jangan lagi menggunakan properti legacy `protected $casts = [...]`. Gunakan method native yang direkomendasikan Laravel modern:
  ```php
  protected function casts(): array
  {
      return [
          'user_id' => 'integer',
          'is_active' => 'boolean',
          'permission' => 'array',
      ];
  }
  ```

### 3.3 Penanganan Fitur Deprecated PHP 8.5
* Pada konfigurasi database PDO atau library pihak ketiga, periksa konstanta PHP 8.5 sebelum fallback ke konstanta legacy:
  ```php
  'options' => [
      (defined('Pdo\Mysql::ATTR_SSL_CA') ? \Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA) => env('MYSQL_ATTR_SSL_CA'),
  ],
  ```

---

## 4. Standar Keamanan Aplikasi (Security Standards)

### 4.1 Custom DataTables Query Builder Hardening
Saat membangun method pencarian, pengurutan, dan paginasi server-side (`getDataTable($params)`):
1. **Whitelist Index Kolom:** Kolom sorting yang diterima dari `$params['order'][0]['column']` **harus** dicocokkan dengan array whitelist kolom yang valid. Jangan pernah memasukkan input pengguna mentah ke `orderBy()`.
   ```php
   $columns = ['title', 'category_id', 'status', 'date_added'];
   $columnIndex = (int) ($params['order'][0]['column'] ?? 0);
   $orderColumn = $columns[$columnIndex] ?? 'date_added';
   ```
2. **Sanitasi Arah Sorting:** Arah sorting **wajib** dipaksa menjadi `asc` atau `desc`:
   ```php
   $orderDir = strtolower($params['order'][0]['dir'] ?? 'desc');
   if (!in_array($orderDir, ['asc', 'desc'], true)) {
       $orderDir = 'desc';
   }
   ```
3. **Pemberian Batas Limit (Anti-DoS):** Nilai limit pagination **harus** dibatasi maksimum 100 baris per request:
   ```php
   $length = max(1, min((int) ($params['length'] ?? 10), 100));
   $start  = max(0, (int) ($params['start'] ?? 0));
   ```

### 4.2 Sanitasi Input HTML / WYSIWYG (Anti-Stored XSS)
* **Aturan Utama:** Semua konten HTML yang bersumber dari editor WYSIWYG (Summernote) baik di modul Section Builder, Page, Post, atau Email Template **wajib** melalui pembersih keamanan sebelum disimpan ke database:
  ```php
  use App\Helpers\HtmlSanitizer;

  $cleanContent = HtmlSanitizer::clean($request->input('content'));
  ```
* **Komponen yang Dilarang:**
  * Tag `<script>` dan `<style>` eksternal / arbitrer.
  * Inline JavaScript event handlers (`onload`, `onerror`, `onclick`, dsb.).
  * Skema URI berbahaya (`javascript:`, `vbscript:`, `data:text/html`).
  * Posisi CSS fixed/absolute yang menutupi antarmuka aplikasi (*defacement / clickjacking*).
* **Komponen yang Diizinkan (Safe Whitelist):**
  * Tag tipografi dan struktur standar (`h1-h6`, `p`, `div`, `span`, `table`, `ul`, `ol`, `img`, `a`).
  * Iframe terverifikasi (YouTube, Vimeo, Google Maps Embed) dengan atribut `loading="lazy"` otomatis.

### 4.3 Penanganan Upload Gambar pada Summernote Editor
* **Dilarang Menyimpan Base64 di Database:** Gambar tidak boleh dibiarkan tersimpan sebagai string Base64 (`data:image/jpeg;base64,...`) di dalam kolom teks database karena menyebabkan pembengkakan ukuran tabel, penurunan kecepatan query, dan masalah caching.
* **Prosedur Upload:**
  1. Editor Summernote dikonfigurasi dengan callback `onImageUpload`.
  2. Gambar dikirim melalui AJAX ke endpoint upload terproteksi (contoh: `POST /admin/design/upload-image`).
  3. Server memvalidasi tipe berkas (`image|mimes:jpeg,png,jpg,gif,webp|max:3072`).
  4. Server mengembalikan URL publik file (contoh: `/storage/uploads/images/sections/filename.webp`).
  5. Summernote menyisipkan tag `<img src="...">` menggunakan URL tersebut.

### 4.4 Autentikasi & Otorisasi
* **Proteksi CSRF:** Seluruh form HTML dan request AJAX berbasis method non-GET (POST, PUT, DELETE) wajib menyertakan token CSRF melalui header `X-CSRF-TOKEN` atau input `_token`.
* **Session Verification:** Seluruh controller di area backend wajib berada di balik middleware `check.session` dan memeriksa hak akses menu via `Permissions` middleware.

### 4.5 Standar Keamanan File Manager & Flysystem v3
* **Kompatibilitas Flysystem v3 (Laravel 13):**
  * Dilarang memanggil method `getMetadata()` dan `flushCache()` pada instance `Storage` (method ini telah dihentikan/dihapus).
  * Gunakan `Storage::disk('public')->fileExists($path)` untuk memeriksa file dan `Storage::disk('public')->directoryExists($path)` untuk memeriksa folder.
* **Pencegahan Directory Traversal:**
  * Seluruh input parameter direktori (`?directory=...`) dan path penghapusan (`path[]`) wajib disanitasi:
    1. Membuang karakter `..`, null bytes (`\0`), dan tanda `*`.
    2. Memastikan path selalu berawalan dan berada di dalam direktori upload publik (`uploads/`).
  * Direktori root esensial (`uploads`, `uploads/images`, `uploads/images/default`) **dilindungi dari aksi hapus** (*protected roots*).

### 4.6 Pengelolaan Template Email & Broadcast
* **Penghapusan Template:** Aksi hapus template email (`POST /admin/mailtemplate/delete`) wajib mengoperasikan model `Email` pada tabel `mail_template` (bukan model `Customer`).
* **Validasi Target Template:** Method broadcast wajib memvalidasi keberadaan record template sebelum mengeksekusi antrean kirim email untuk mencegah crash null object.

---

## 5. Konvensi Database & Migrasi

### 5.1 Format Migrasi Modern
* Gunakan sintaks *anonymous migration* class:
  ```php
  return new class extends Migration {
      public function up(): void
      {
          if (!Schema::hasTable('table_name')) {
              Schema::create('table_name', function (Blueprint $table) {
                  // ...
              });
          }
      }

      public function down(): void
      {
          Schema::dropIfExists('table_name');
      }
  };
  ```
* **Proteksi Idempotent:** Setiap method `up()` **harus** memeriksa `if (!Schema::hasTable(...))` untuk mencegah konflik pada instalasi database eksisting yang sudah memiliki tabel.

### 5.2 Konvensi Prefix Tabel
* Aplikasi mendukung penggunaan table prefix yang dikonfigurasi melalui `.env` (`DB_PREFIX=sws_`).
* Saat menulis raw query menggunakan `DB::statement()` atau query builder manual, gunakan `DB::getTablePrefix()` jika diperlukan, atau manfaatkan nama Model Eloquent yang otomatis menangani prefix.

### 5.3 Konvensi Kolom Waktu
* Perhatikan struktur tabel eksisting:
  * Tabel legacy (seperti `sections`, `configs`) menggunakan kolom datetime manual (contoh: `date_added`).
  * Tabel standar Eloquent menggunakan `$table->timestamps()` (`created_at` dan `updated_at`).
  * Jangan memaksakan insert timestamp ke tabel yang tidak memiliki kolom tersebut.

---

## 6. Antarmuka (Blade, Asset Pipeline, & jQuery)

### 6.1 Preservasi UI Template Atlantis Admin
* Seluruh layout dan komponen antarmuka admin berbasis jQuery dan Bootstrap dipertahankan tanpa perubahan destruktif.
* Asset statis berada di `public/assets/` dan tidak boleh diubah jalurnya agar tidak merusak plugin jQuery bawaan (Select2, Datatables, Summernote, SweetAlert, DateTimePicker).
* Aset baru atau modifikasi kustom diletakkan di `public/assets/custom/` atau `public/uploads/`.

---

## 7. Standar Pengujian (Testing & Verification)

### 7.1 Wajib Menulis Unit & Feature Tests
Setiap ada penambahan endpoint API/web atau helper keamanan, developer wajib membuat atau memperbarui test di folder `tests/`:
* Helper / Unit Logic &rarr; `tests/Unit/`
* Routing / Controller / Security Endpoints &rarr; `tests/Feature/`

### 7.2 Eksekusi Testing Sebelum Commit
Sebelum melakukan commit git, pastikan seluruh pengujian lulus 100%:
```powershell
$env:PATH = "D:\laragon\bin\php\php-8.5.12-nts-Win32-vs17-x64;" + $env:PATH
php artisan test
```

### 7.3 Preservasi Data Konfigurasi & State Database (Anti-Reset Convention)
* **Larangan Mereset Konfigurasi Database:** Dilarang keras mereset, mengosongkan, atau menimpa data konfigurasi aplikasi yang sudah disimpan oleh pengguna di tabel `configs` (seperti logo perusahaan `config_image`, navbar logo `config_navbar_logo`, nama perusahaan `config_company`, favicon, WhatsApp, dsb.) saat melakukan perbaikan kode, refactoring, maupun eksekusi testing.
* **Mekanisme Snapshot & Restore Otomatis (`Tests\TestCase`):**
  * Base test case `Tests\TestCase` telah dilengkapi mekanisme snapshot tabel `configs` pada `setUp()` dan pemulihan otomatis pada `tearDown()`.
  * Setiap test method yang menguji pengubahan konfigurasi (`/admin/config/save`, `Config::saveConfig`, dsb.) bebas menguji skenario perubahan, dan saat test selesai, state tabel `configs` akan dipulihkan secara otomatis dan bersih ke nilai awal sebelum pengujian.
  * **Dilarang** menulis baris cleanup hardcoded yang mengosongkan nilai seperti `Config::saveConfig('config', ['config_image' => ''])` atau query SQL manual yang menyetel `value = ''` pada konfigurasi pengguna.
* **Larangan Perintah Database Destruktif:** Developer dan asisten AI dilarang menjalankan perintah migrasi destruktif seperti `php artisan migrate:fresh`, `php artisan db:wipe`, atau seeder yang menimpa konfigurasi operasional website.

---

## 8. Protokol Dokumentasi & Pencatatan PRD

Sesuai instruksi proyek, **setiap ada fitur baru, refactoring, atau pembaruan konfigurasi**:
1. **Catat di Dokumen PRD:** Tambahkan entri ringkas pada bagian riwayat eksekusi / milestone di [`docs/PRD-Upgrade-Laravel-13-SalimApps.md`](file:///d:/site/aplikasi/salimapps/docs/PRD-Upgrade-Laravel-13-SalimApps.md).
2. **Sinkronkan dengan Konvensi:** Jika pembaruan tersebut memuat pola arsitektur atau aturan keamanan baru, daftarkan aturannya ke dalam dokumen `CONVENTIONS.md` ini.
3. **Format Git Commit:** Gunakan format Conventional Commits:
   * `feat: ...` untuk fitur baru.
   * `fix: ...` untuk perbaikan bug.
   * `sec: ...` atau `fix(sec): ...` untuk perbaikan celah keamanan.
   * `refactor: ...` untuk restrukturisasi kode tanpa mengubah fungsionalitas.
   * `docs: ...` untuk pembaruan dokumentasi.
   * `test: ...` untuk penambahan test case.

