<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $categories = [
            'all' => 'Semua Kategori',
            'importer' => 'Importir Bibit',
            'distributor' => 'Distributor Lokal',
            'manufacturer' => 'Pabrik / Produsen Kemasan',
            'other' => 'Lainnya',
        ];

        return view('backend.perfume.purchasing.supplier.index', [
            'title' => __('perfume.text_suppliers_title'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_suppliers'), 'url' => route('purchasing.suppliers')],
            ],
            'categories' => $categories,
            'metrics' => [
                'total_suppliers' => Supplier::count(),
                'active_suppliers' => Supplier::where('is_active', true)->count(),
                'importers' => Supplier::where('category', 'importer')->count(),
                'total_debt' => (float) Supplier::sum('current_debt'),
            ],
        ]);
    }

    public function getSuppliers(Request $request): JsonResponse
    {
        $params = [
            'search' => $request->input('search.value', ''),
            'category' => $request->input('category', ''),
            'status' => $request->input('status', ''),
            'start' => (int) $request->input('start', 0),
            'length' => (int) $request->input('length', 10),
            'orderColumnIndex' => $request->input('order.0.column', 0),
            'orderDirection' => $request->input('order.0.dir', 'desc'),
        ];

        $result = Supplier::getDataTable($params);

        $data = [];
        foreach ($result['data'] as $row) {
            $encryptedId = Crypt::encrypt($row->id);
            $data[] = [
                'id' => $row->id,
                'supplier_code' => $row->supplier_code,
                'name' => $row->name,
                'category' => $row->category,
                'contact_person' => $row->contact_person ?: '-',
                'phone' => $row->phone ?: '-',
                'payment_terms_days' => $row->payment_terms_days > 0 ? "{$row->payment_terms_days} Hari" : 'COD / Tunai',
                'current_debt' => 'Rp ' . number_format((float) $row->current_debt, 0, ',', '.'),
                'is_active' => $row->is_active,
                'encrypted_id' => $encryptedId,
                'payable_url' => route('purchasing.payable.supplier', [
                    'supplierToken' => Crypt::encryptString((string) $row->id),
                ]),
            ];
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => $data,
        ]);
    }

    public function showForm(?string $id = null): View
    {
        $supplier = null;
        if ($id) {
            $decryptedId = Crypt::decrypt($id);
            $supplier = Supplier::findOrFail($decryptedId);
        }

        return view('backend.perfume.purchasing.supplier.form', [
            'title' => $supplier ? __('perfume.text_edit_supplier') : __('perfume.text_add_supplier'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_purchasing'), 'url' => '#'],
                ['name' => __('sidebar.text_suppliers'), 'url' => route('purchasing.suppliers')],
                ['name' => $supplier ? __('perfume.text_edit_supplier') : __('perfume.text_add_supplier'), 'url' => '#'],
            ],
            'supplier' => $supplier,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $decryptedId = $id ? Crypt::decrypt($id) : null;

        $rules = [
            'name' => 'required|string|max:150',
            'category' => 'required|string|in:importer,distributor,manufacturer,other',
            'contact_person' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'payment_terms_days' => 'nullable|integer|min:0',
            'bank_name' => 'nullable|string|max:50',
            'bank_account_no' => 'nullable|string|max:50',
            'bank_account_holder' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ];

        if (!$decryptedId) {
            $rules['supplier_code'] = 'nullable|string|max:30|unique:suppliers,supplier_code';
        } else {
            $rules['supplier_code'] = 'nullable|string|max:30|unique:suppliers,supplier_code,' . $decryptedId;
        }

        $validated = $request->validate($rules);

        if (empty($validated['supplier_code'])) {
            $validated['supplier_code'] = 'SUP-' . strtoupper(Str::slug(substr($validated['name'], 0, 8), '')) . '-' . random_int(100, 999);
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($decryptedId) {
            $supplier = Supplier::findOrFail($decryptedId);
            $supplier->update($validated);
            ActivityLog::record('update', 'purchasing_supplier', "Memperbarui supplier: {$supplier->name}");
            $message = __('perfume.success_supplier_updated');
        } else {
            $supplier = Supplier::create($validated);
            ActivityLog::record('create', 'purchasing_supplier', "Menambahkan supplier baru: {$supplier->name}");
            $message = __('perfume.success_supplier_created');
        }

        return response()->json([
            'success' => $message,
            'redirect_url' => route('purchasing.suppliers'),
        ]);
    }

    public function toggle(string $id): JsonResponse
    {
        $decryptedId = Crypt::decrypt($id);
        $supplier = Supplier::findOrFail($decryptedId);
        $supplier->is_active = !$supplier->is_active;
        $supplier->save();

        ActivityLog::record('status_change', 'purchasing_supplier', "Mengubah status supplier {$supplier->name} menjadi: " . ($supplier->is_active ? 'Aktif' : 'Nonaktif'));

        return response()->json([
            'success' => 'Status supplier berhasil diperbarui.',
            'is_active' => $supplier->is_active,
        ]);
    }

    public function delete(string $id): JsonResponse
    {
        $decryptedId = Crypt::decrypt($id);
        $supplier = Supplier::findOrFail($decryptedId);

        if ($supplier->purchaseOrders()->exists() || $supplier->goodsReceipts()->exists()) {
            return response()->json([
                'error' => 'Supplier ini memiliki riwayat PO / Penerimaan Barang dan tidak dapat dihapus. Silakan nonaktifkan statusnya.',
            ], 422);
        }

        $name = $supplier->name;
        $supplier->delete();
        ActivityLog::record('delete', 'purchasing_supplier', "Menghapus supplier: {$name}");

        return response()->json(['success' => 'Supplier berhasil dihapus.']);
    }
}
