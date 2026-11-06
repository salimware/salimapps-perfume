<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ZipArchive;

class UpdateController extends Controller
{
    public function index()
    {   
        $breadcrumbs[] = array(
            'text'      => __('config.text_home'),
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => __('config.text_update'),
            'icon'  => '',
            'href'  => route('update')
        );

        // System & Server Diagnostics
        $basePath = base_path();
        $diskFree = @disk_free_space($basePath);
        $diskTotal = @disk_total_space($basePath);
        $diskUsedPercent = ($diskTotal && $diskFree) ? round((($diskTotal - $diskFree) / $diskTotal) * 100, 1) : 0;

        $formatBytes = function ($bytes) {
            if (!$bytes || $bytes <= 0) return '0 B';
            $units = ['B', 'KB', 'MB', 'GB', 'TB'];
            $i = floor(log($bytes, 1024));
            return round($bytes / pow(1024, $i), 2) . ' ' . ($units[$i] ?? 'B');
        };

        $diagnostics = [
            'php_version'         => PHP_VERSION,
            'laravel_version'     => app()->version(),
            'db_driver'           => DB::connection()->getDriverName(),
            'db_name'             => DB::connection()->getDatabaseName(),
            'server_sapi'         => php_sapi_name(),
            'os_family'           => PHP_OS_FAMILY,
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size'       => ini_get('post_max_size'),
            'memory_limit'        => ini_get('memory_limit'),
            'max_execution_time'  => ini_get('max_execution_time') ? ini_get('max_execution_time') . 's' : 'Unlimited',
            'disk_free'           => $formatBytes($diskFree),
            'disk_total'          => $formatBytes($diskTotal),
            'disk_used_percent'   => $diskUsedPercent,
            'extensions'          => [
                'zip'       => class_exists('ZipArchive'),
                'pdo_mysql' => extension_loaded('pdo_mysql'),
                'mbstring'  => extension_loaded('mbstring'),
                'curl'      => extension_loaded('curl'),
                'gd'        => extension_loaded('gd') || extension_loaded('imagick'),
                'fileinfo'  => extension_loaded('fileinfo'),
                'openssl'   => extension_loaded('openssl'),
                'opcache'   => extension_loaded('Zend OPcache'),
            ]
        ];

        return view('backend.setting.update', 
            [
                'title'         => __('config.text_update'),
                'subtitle'      => 'Pusat Pembaruan Sistem & Diagnosa Server',
                'breadcrumbs'   => $breadcrumbs,
                'diagnostics'   => $diagnostics,
            ]
        );
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:zip|max:20480',
        ]);

        $token = Str::random(10);
        $zipPath = storage_path("app/tmp-{$token}.zip");
        $request->file('file')->move(storage_path('app'), "tmp-{$token}.zip");

        session(['install_token' => $token]);

        return response()->json([
            'status' => 'success',
            'message' => 'File berhasil diupload',
            'next' => route('update.unzip', ['token' => $token]),
        ]);
    }

    public function unzip($token)
    {
        $zipPath = storage_path("app/tmp-{$token}.zip");
        $extractPath = storage_path("app/tmp-{$token}");

        if (!file_exists($zipPath)) {
            return response()->json(['status' => 'error', 'message' => 'File tidak ditemukan']);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
            unlink($zipPath);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Gagal mengekstrak ZIP']);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'File berhasil diekstrak',
            'next' => route('update.move', ['token' => $token]),
        ]);
    }

    public function move($token)
    {
        $source = storage_path("app/tmp-{$token}/upload");
        $source = str_replace('\\', '/', $source);

        if (!is_dir($source)) {
            return response()->json(['status' => 'error', 'message' => 'Folder upload tidak ditemukan']);
        }

        $allowed = [
            'app/',
            'resources/',
            'routes/',
            'public/',
            'database/',
        ];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            $filePath = str_replace('\\', '/', $file->getPathname());
            $relativePath = str_replace($source . '/', '', $filePath);

            $safe = false;
            foreach ($allowed as $dir) {
                // perbolehkan folder yang persis namanya sama dengan whitelist
                // atau yang di dalamnya
                if ($relativePath === rtrim($dir, '/') || str_starts_with($relativePath, $dir)) {
                    $safe = true;
                    break;
                }
            }

            if (!$safe) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Folder tidak diizinkan: {$relativePath}"
                ]);
            }

            $destination = base_path($relativePath);

            if ($file->isDir()) {
                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }
            } else {
                copy($file->getPathname(), $destination);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berkas pembaruan berhasil dipindahkan ke direktori sistem',
            'next' => route('update.sql', ['token' => $token]),
        ]);
    }

    public function sql($token)
    {
        $sqlFile = storage_path("app/tmp-{$token}/install.sql");

        if (file_exists($sqlFile)) {
            $query = file_get_contents($sqlFile);
            if (!empty(trim($query))) {
                DB::unprepared($query);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Struktur database diverifikasi & diperbarui (jika ada skrip SQL)',
            'next' => route('update.clean', ['token' => $token]),
        ]);
    }

    public function clean($token)
    {
        $path = storage_path("app/tmp-{$token}");
        if (is_dir($path)) {
            File::deleteDirectory($path);
        }

        try {
            \Illuminate\Support\Facades\Artisan::call('view:clear');
        } catch (\Throwable $e) {}

        return response()->json([
            'status' => 'success',
            'message' => 'Pembaruan sistem berhasil diselesaikan dan berkas sementara telah dibersihkan.',
        ]);
    }
}
