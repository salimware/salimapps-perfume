<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Pagination;

class FileManagerController extends Controller
{
    /**
     * Get the base directory for image management.
     */
    protected function getBaseDirectory(): string
    {
        return trim(config('filesystems.dir_image') ?? env('DIR_IMAGE', 'uploads/images/default'), '/');
    }

    /**
     * Sanitize relative directory path to prevent directory traversal.
     */
    protected function sanitizeRelativeDirectory(?string $dir): string
    {
        if (empty($dir)) {
            return '';
        }

        $dir = str_replace(["\0", '\\'], ['', '/'], urldecode($dir));
        $segments = [];

        foreach (explode('/', $dir) as $segment) {
            $segment = trim($segment);
            if ($segment === '' || $segment === '.' || $segment === '..') {
                continue;
            }
            $cleanSegment = preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $segment);
            if ($cleanSegment !== '') {
                $segments[] = $cleanSegment;
            }
        }

        return implode('/', $segments);
    }

    /**
     * Resolve the absolute relative path within the public disk safely.
     */
    protected function resolveFullPath(?string $relativeDir): string
    {
        $base = $this->getBaseDirectory();
        $cleanRel = $this->sanitizeRelativeDirectory($relativeDir);

        if ($cleanRel === '') {
            return $base;
        }

        return $base . '/' . $cleanRel;
    }

    public function index(Request $request)
    {
        $relativeDir = $this->sanitizeRelativeDirectory($request->query('directory'));
        $directory = $this->resolveFullPath($relativeDir);

        if (!Storage::disk('public')->exists($directory)) {
            $directory = $this->getBaseDirectory();
            $relativeDir = '';
        }

        $directories = Storage::disk('public')->directories($directory);
        $files = Storage::disk('public')->files($directory);

        $images = array_merge($directories, $files);

        $filterName = trim((string) $request->query('filter_name', ''));
        $filteredImages = [];

        foreach ($images as $image) {
            if ($filterName === '' || stripos(basename($image), $filterName) !== false) {
                $filteredImages[] = $image;
            }
        }

        $perPage = 16;
        $page = max(1, (int) $request->query('page', 1));
        $offset = ($page - 1) * $perPage;
        $total = count($filteredImages);
        $paginatedImages = array_slice($filteredImages, $offset, $perPage);

        $targetThumbUrl = '';
        if ($request->filled('target')) {
            $targetThumbUrl .= '&target=' . urlencode($request->query('target'));
        }
        if ($request->filled('thumb')) {
            $targetThumbUrl .= '&thumb=' . urlencode($request->query('thumb'));
        }

        $data['images'] = [];

        foreach ($paginatedImages as $image) {
            $baseName = basename($image);
            $nameChunks = str_split($baseName, 14);
            $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

            if (in_array($image, $directories, true)) {
                $subDirRelative = $relativeDir !== '' ? $relativeDir . '/' . $baseName : $baseName;

                $data['images'][] = [
                    'thumb'      => '',
                    'name'       => implode(' ', $nameChunks),
                    'raw_name'   => $baseName,
                    'type'       => 'directory',
                    'ext'        => $ext ?: 'dir',
                    'path'       => $image,
                    'size'       => '-',
                    'date'       => '-',
                    'dimensions' => '',
                    'href'       => route('filemanager') . '?directory=' . urlencode($subDirRelative) . $targetThumbUrl
                ];
            } else {
                $fileSize = '-';
                $lastModified = '-';
                $dimensions = '';
                try {
                    $bytes = Storage::disk('public')->size($image);
                    if ($bytes < 1024) {
                        $fileSize = $bytes . ' B';
                    } elseif ($bytes < 1048576) {
                        $fileSize = round($bytes / 1024, 1) . ' KB';
                    } else {
                        $fileSize = round($bytes / 1048576, 2) . ' MB';
                    }
                    $timestamp = Storage::disk('public')->lastModified($image);
                    $lastModified = date('d M Y H:i', $timestamp);

                    $localFile = storage_path('app/public/' . $image);
                    if (file_exists($localFile) && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                        $imgInfo = @getimagesize($localFile);
                        if ($imgInfo && !empty($imgInfo[0]) && !empty($imgInfo[1])) {
                            $dimensions = $imgInfo[0] . ' × ' . $imgInfo[1];
                        }
                    }
                } catch (\Throwable $e) {}

                $data['images'][] = [
                    'thumb'      => Storage::url($image),
                    'name'       => implode(' ', $nameChunks),
                    'raw_name'   => $baseName,
                    'type'       => 'image',
                    'ext'        => $ext,
                    'path'       => $image,
                    'href'       => Storage::url($image),
                    'size'       => $fileSize,
                    'date'       => $lastModified,
                    'dimensions' => $dimensions,
                ];
            }
        }

        // Build breadcrumbs for folder hierarchy
        $breadcrumbs = [];
        $breadcrumbs[] = [
            'name'      => 'Root',
            'directory' => '',
            'href'      => route('filemanager') . '?id=sws' . $targetThumbUrl,
            'active'    => ($relativeDir === ''),
        ];

        if ($relativeDir !== '') {
            $accumulated = '';
            $segments = explode('/', $relativeDir);
            $segCount = count($segments);
            foreach ($segments as $idx => $segment) {
                $accumulated = ($accumulated === '') ? $segment : $accumulated . '/' . $segment;
                $breadcrumbs[] = [
                    'name'      => $segment,
                    'directory' => $accumulated,
                    'href'      => route('filemanager') . '?id=sws&directory=' . urlencode($accumulated) . $targetThumbUrl,
                    'active'    => ($idx === $segCount - 1),
                ];
            }
        }

        $data['directory'] = $relativeDir;
        $data['target'] = $request->query('target', '');
        $data['thumb'] = $request->query('thumb', '');
        $data['filter_name'] = $filterName;
        $data['breadcrumbs'] = $breadcrumbs;
        $data['total_items'] = $total;
        $data['total_directories'] = count($directories);
        $data['total_files'] = count($files);
        $data['is_modal'] = $request->ajax() || $request->has('target') || $request->has('thumb');

        // Determine parent directory link
        $parentRelative = '';
        if ($relativeDir !== '') {
            $parts = explode('/', $relativeDir);
            array_pop($parts);
            $parentRelative = implode('/', $parts);
        }

        $parentUrl = route('filemanager') . '?id=sws';
        if ($parentRelative !== '') {
            $parentUrl .= '&directory=' . urlencode($parentRelative);
        }
        $data['parent'] = $parentUrl . $targetThumbUrl;

        // Determine refresh link
        $refreshUrl = route('filemanager') . '?id=sws';
        if ($relativeDir !== '') {
            $refreshUrl .= '&directory=' . urlencode($relativeDir);
        }
        $data['refresh'] = $refreshUrl . $targetThumbUrl;

        // Build pagination
        $paginationUrl = route('filemanager') . '?id=sws';
        if ($relativeDir !== '') {
            $paginationUrl .= '&directory=' . urlencode($relativeDir);
        }
        if ($filterName !== '') {
            $paginationUrl .= '&filter_name=' . urlencode($filterName);
        }
        $paginationUrl .= $targetThumbUrl . '&page={page}';

        $pagination = new Pagination();
        $pagination->total = $total;
        $pagination->page = $page;
        $pagination->limit = $perPage;
        $pagination->url = $paginationUrl;

        $data['pagination'] = $pagination->render();

        if (!$request->ajax() && !$request->has('target')) {
            return view('backend.common.filemanager_page', [
                'title' => 'File Manager',
                'data'  => $data
            ]);
        }

        return view('backend.common.filemanager', [
            'title' => 'File Manager',
            'data'  => $data
        ]);
    }

    public function uploadImage(Request $request)
    {
        $directory = $this->resolveFullPath($request->query('directory'));

        // Normalize single file to array for multi-upload support
        $files = $request->file('file');
        if (!is_array($files) && $files !== null) {
            $files = [$files];
            $request->merge(['file' => $files]);
        }

        $validator = Validator::make($request->all(), [
            'file'   => 'required|array',
            'file.*' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal. Pastikan format file gambar (jpeg, png, jpg, gif, webp, svg) dan maks 5MB.',
                'errors' => $validator->errors(),
            ], 400);
        }

        $files = $request->file('file');
        $uploadedPaths = [];

        foreach ($files as $file) {
            $mimeType = $file->getMimeType();
            $originalName = $file->getClientOriginalName();

            if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp', 'image/svg+xml'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tipe file tidak valid. Hanya gambar (JPEG, PNG, JPG, GIF, WebP, SVG) yang diizinkan.'
                ], 400);
            }

            $safeName = pathinfo($originalName, PATHINFO_FILENAME);
            $safeName = preg_replace('/[^a-zA-Z0-9-_]/', '', $safeName);
            $safeName .= '_' . time() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs($directory, $safeName, 'public');
            $uploadedPaths[] = $path;

            // Safeguard: if public/storage is a separate physical directory (e.g. unlinked on Windows), mirror file
            $storageDiskPath = storage_path('app/public/' . $path);
            $publicMirrorPath = public_path('storage/' . $path);
            if (file_exists($storageDiskPath) && !file_exists($publicMirrorPath)) {
                $dirName = dirname($publicMirrorPath);
                if (!is_dir($dirName)) {
                    @mkdir($dirName, 0777, true);
                }
                @copy($storageDiskPath, $publicMirrorPath);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'File berhasil diunggah!',
            'paths' => $uploadedPaths,
        ]);
    }

    public function createFolder(Request $request)
    {
        $targetDir = $this->resolveFullPath($request->query('directory'));
        $rawFolder = html_entity_decode((string) $request->input('folder'), ENT_QUOTES, 'UTF-8');
        $folder = trim(preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $rawFolder));

        if (strlen($folder) < 3 || strlen($folder) > 128) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nama folder harus antara 3 hingga 128 karakter alfabetis/angka!',
            ]);
        }

        $dir = $targetDir . '/' . $folder;

        if (Storage::disk('public')->exists($dir)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Folder tersebut sudah ada!',
            ]);
        }

        try {
            Storage::disk('public')->makeDirectory($dir);
            return response()->json([
                'status' => 'success',
                'message' => 'Folder berhasil dibuat!',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat membuat folder: ' . $e->getMessage(),
            ]);
        }
    }

    public function deleteItems(Request $request)
    {
        $paths = $request->input('path', []);
        $failedDeletions = [];
        $successDeletions = [];

        if (empty($paths) || !is_array($paths)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Centang file atau folder yang akan dihapus!',
            ]);
        }

        $paths = array_unique($paths);

        $base = $this->getBaseDirectory();
        $protectedRoots = [
            'uploads',
            'uploads/images',
            'uploads/images/default',
            $base
        ];

        foreach ($paths as $path) {
            $cleanPath = str_replace(["\0", '\\'], ['', '/'], (string) $path);

            // Path traversal rejection
            if (str_contains($cleanPath, '..') || !str_starts_with($cleanPath, 'uploads/')) {
                $failedDeletions[] = $path;
                continue;
            }

            // Reject deleting protected root directory
            if (in_array(rtrim($cleanPath, '/'), $protectedRoots, true)) {
                $failedDeletions[] = $path;
                continue;
            }

            try {
                // Laravel 13 / Flysystem v3 compatible check
                if (Storage::disk('public')->fileExists($cleanPath)) {
                    Storage::disk('public')->delete($cleanPath);
                    $publicMirror = public_path('storage/' . $cleanPath);
                    if (file_exists($publicMirror)) {
                        @unlink($publicMirror);
                    }
                    $successDeletions[] = $path;
                } elseif (Storage::disk('public')->directoryExists($cleanPath)) {
                    Storage::disk('public')->deleteDirectory($cleanPath);
                    $publicMirror = public_path('storage/' . $cleanPath);
                    if (is_dir($publicMirror)) {
                        @rmdir($publicMirror);
                    }
                    $successDeletions[] = $path;
                } else {
                    $failedDeletions[] = $path;
                }
            } catch (\Throwable $e) {
                $failedDeletions[] = $path;
            }
        }

        return response()->json([
            'status' => count($failedDeletions) === 0 ? 'success' : 'partial',
            'message' => count($failedDeletions) === 0
                ? 'Semua file/folder berhasil dihapus.'
                : 'Beberapa file/folder gagal dihapus.',
            'deleted' => $successDeletions,
            'failed'  => $failedDeletions,
        ]);
    }
}
