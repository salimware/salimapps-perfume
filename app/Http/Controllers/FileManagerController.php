<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Pagination;

class FileManagerController extends Controller
{
	public function index(Request $request)
	{
	    $directory = env('DIR_IMAGE', 'uploads/images/default');

	    if (null !== $request->query('directory')) {
	        $directory = rtrim($directory . '/' . str_replace('*', '', $request->query('directory')), '/');
	    }

	    if (!Storage::disk('public')->exists($directory)) {
	        $directory = '';
	    }

	    $directories = Storage::disk('public')->directories($directory);
	    $files = Storage::disk('public')->files($directory);

	    $images = array_merge($directories, $files);

	    $filterName = $request->query('filter_name', '');
	    $filteredImages = [];

	    foreach ($images as $image) {
	        if ($filterName === '' || stripos(basename($image), $filterName) !== false) {
	            $filteredImages[] = $image;
	        }
	    }

	    $perPage = 16;
	    $page = $request->query('page', 1);
	    $offset = ($page - 1) * $perPage;
	    $total = count($filteredImages);
	    $paginatedImages = array_slice($filteredImages, $offset, $perPage);

	    $data['images'] = [];

	    foreach ($paginatedImages as $image) {
	        $name = str_split(basename($image), 14);
	        $ext1 = pathinfo($image, PATHINFO_EXTENSION);

	        if (in_array($image, $directories)) {
	            $url = '';
	            
	            if (null !== $request->query('target')) {
			        $url .= '&target=' . $request->query('target');
			    }

			    if (null !== $request->query('thumb')) {
			        $url .= '&thumb=' . $request->query('thumb');
			    }

	            $data['images'][] = [
	                'thumb' => '',
	                'name'  => implode(' ', $name),
	                'type'  => 'directory',
	                'ext'   => $ext1,
	                'path'  => $image,
	                'href'  => route('filemanager') . '?directory=' . implode(' ', $name) . $url
	            ];
	        } else {
	            $data['images'][] = [
	                'thumb' => Storage::url($image),
	                'name'  => implode(' ', $name),
	                'type'  => 'image',
	                'ext'   => $ext1,
	                'path'  => $image,
	                'href'  => Storage::url($image)
	            ];
	        }
	    }

	    if (null !== $request->query('directory')) {
	        $data['directory'] = $request->query('directory');
	    } else {
	        $data['directory'] = '';
	    }

	    if (null !== $request->query('target')) {
	        $data['target'] = $request->query('target');
	    } else {
	        $data['target'] = '';
	    }

	    if (null !== $request->query('thumb')) {
	        $data['thumb'] = $request->query('thumb');
	    } else {
	        $data['thumb'] = '';
	    }

	    if (null !== $request->query('filter_name')) {
	        $data['filter_name'] = $request->query('filter_name');
	    } else {
	        $data['filter_name'] = '';
	    }

	    $url = '';

	    if (null !== $request->query('target')) {
	        $url .= '&target=' . $request->query('target');
	    }

	    if (null !== $request->query('thumb')) {
	        $url .= '&thumb=' . $request->query('thumb');
	    }

	    $data['parent'] = route('filemanager') . '?id=sws' . $url;

	    $url = '';

	    if (null !== $request->query('directory')) {
	        $url .= '&directory=' . $request->query('directory');
	    }

	    if (null !== $request->query('target')) {
	        $url .= '&target=' . $request->query('target');
	    }

	    if (null !== $request->query('thumb')) {
	        $url .= '&thumb=' . $request->query('thumb');
	    }

	    $data['refresh'] = route('filemanager') . '?id=sws' . $url;

	    $url = '';

	    if (null !== $request->query('directory')) {
	        $url .= '&directory=' . urlencode(html_entity_decode($request->query('directory'), ENT_QUOTES, 'UTF-8'));
	    }

	    if (null !== $request->query('filter_name')) {
	        $url .= '&filter_name=' . urlencode(html_entity_decode($request->query('filter_name'), ENT_QUOTES, 'UTF-8'));
	    }

	    if (null !== $request->query('target')) {
	        $url .= '&target=' . $request->query('target');
	    }

	    if (null !== $request->query('thumb')) {
	        $url .= '&thumb=' . $request->query('thumb');
	    }

	    $pagination = new Pagination();
		$pagination->total = $total;
		$pagination->page = $page;
		$pagination->limit = 16;
		$pagination->url = route('filemanager') . '?id=sws' . $url . '&page={page}';

		$data['pagination'] = $pagination->render();

	    return view('backend.common.filemanager', [
	        'title' => 'File Manager',
	        'data'  => $data
	    ]);
	}

	public function uploadImage(Request $request)
	{
		$directory = null !== $request->query('directory') 
		? rtrim(env('DIR_IMAGE') . '/' . str_replace('*', '', $request->query('directory')), '/')
		: env('DIR_IMAGE');
		
		$validator = Validator::make($request->all(), [
			'file.*' => 'required|mimes:jpeg,png,jpg,gif|max:2048',
		]);

		if ($validator->fails()) {
			return response()->json([
				'success' => false,
				'message' => 'Validation failed. Please check the uploaded files.',
				'errors' => $validator->errors(),
			], 400);
		}

		$files = $request->file('file');
		$uploadedPaths = [];

		foreach ($files as $file) {
			$mimeType = $file->getMimeType();
			$originalName = $file->getClientOriginalName();

			if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'])) {
				return response()->json(['error' => 'Invalid file type. Only images are allowed.'], 400);
			}

			$safeName = pathinfo($originalName, PATHINFO_FILENAME);
			$safeName = preg_replace('/[^a-zA-Z0-9-_]/', '', $safeName);
			$safeName .= '.' . $file->getClientOriginalExtension();

			$path = $file->storeAs($directory, $safeName, 'public');
			$uploadedPaths[] = $path;
		}

		return response()->json([
			'success' => true,
			'message' => 'File uploaded successfully!',
			'paths' => $uploadedPaths,
		]);
	}

	public function createFolder(Request $request)
	{
		$directory = $request->query('directory') ? trim($request->query('directory')) : env('DIR_IMAGE', 'uploads/images');

		$folder = basename(html_entity_decode($request->input('folder'), ENT_QUOTES, 'UTF-8'));

		if (strlen($folder) < 3 || strlen($folder) > 128) {
			return response()->json([
				'status' => "error",
				'message' => 'Nama folder harus antara 3 hingga 128 karakter!',
			]);
		}

		$dir = $directory . '/' . $folder;

		if (Storage::exists($dir)) {
			return response()->json([
				'status' => "error",
				'message' => 'Folder tersebut sudah ada!',
			]);
		}

		try {
			Storage::disk('public')->makeDirectory($dir);
			return response()->json([
				'status' => "success",
				'message' => 'Folder berhasil dibuat!',
			]);
		} catch (\Exception $e) {
			return response()->json([
				'status' => "error",
				'message' => 'Terjadi kesalahan internal saat membuat folder: ' . $e->getMessage(),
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

		foreach ($paths as $path) {
			try {
				$metadata = Storage::disk('public')->getMetadata($path);

				if (isset($metadata['type']) && $metadata['type'] === 'file') {
					Storage::disk('public')->delete($path);
					$successDeletions[] = $path;
				} elseif (isset($metadata['type']) && $metadata['type'] === 'dir') {
					Storage::disk('public')->deleteDirectory($path);
					Storage::disk('public')->flushCache();
					$successDeletions[] = $path;
				} else {
					$failedDeletions[] = $path;
				}
			} catch (\Exception $e) {
				$failedDeletions[] = $path;
			}
		}

		return response()->json([
			'status' => count($failedDeletions) === 0 ? 'success' : 'partial',
			'message' => count($failedDeletions) === 0
			? 'Semua file/folder berhasil dihapus.'
			: 'Beberapa file/folder gagal dihapus.',
			'deleted' => $successDeletions,
			'failed' => $failedDeletions,
		]);
	}
}