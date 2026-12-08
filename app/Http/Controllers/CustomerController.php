<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Customer;
use App\Models\CustomerSegment;
use App\Models\ActivityLog;

class CustomerController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text'     => __('customer.text_home'),
                'href'     => route('dashboard.index'),
                'icon'     => 'fa-home',
                'sparator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
            ],
            [
                'text'     => __('customer.text_customer_list'),
                'icon'     => '',
                'href'     => route('customers')
            ]
        ];

        $metrics = $this->calculateMetrics();

        return view('backend.general.customer', [
            'title'       => __('customer.text_customer'),
            'subtitle'    => __('customer.text_customer_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics'     => $metrics,
        ]);
    }

    public function getCustomers(Request $request): JsonResponse
    {
        $params = [
            'filter'           => $request->input('filter'),
            'search'           => $request->input('search.value'),
            'start'            => $request->input('start'),
            'length'           => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection'   => $request->input('order.0.dir'),
        ];

        $result = Customer::getDataTable($params);

        $formattedData = $result['data']->map(function ($customer) {
            $image = !empty($customer->image) && Storage::disk('public')->exists($customer->image)
                ? Storage::url($customer->image)
                : (!empty($customer->image) && file_exists(public_path($customer->image)) ? asset($customer->image) : Storage::url('uploads/images/no-image.png'));

            $rawPhone = $customer->phone ?? '';
            $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
            if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62' . substr($cleanPhone, 1);
            }
            $waUrl = !empty($cleanPhone) ? 'https://wa.me/' . $cleanPhone . '?text=' . rawurlencode('Halo ' . $customer->customer_name . ', terima kasih telah menjadi pelanggan kami.') : null;

            return [
                'customer_id'   => $customer->customer_id,
                'primary_key'   => Crypt::encryptString((string) $customer->customer_id),
                'image'         => $image,
                'customer_name' => e($customer->customer_name),
                'phone'         => e($customer->phone ?? '-'),
                'clean_phone'   => $cleanPhone,
                'wa_url'        => $waUrl,
                'email'         => e($customer->email ?? '-'),
                'segment_name'  => e((string) ($customer->segment_name ?? '-')),
                'status'        => (int) ($customer->status ?? 1),
                'created_at'    => $customer->created_at ? date('d M Y, H:i', strtotime($customer->created_at)) : '-',
                'edit'          => route('customers.edit', ['primary_key' => Crypt::encryptString((string) $customer->customer_id)]),
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['total_filtered'],
            'data'            => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $data = [];

        if (!empty($request->query('primary_key'))) {
            try {
                $primary_key = Crypt::decryptString($request->query('primary_key'));
                $customer = Customer::where('customer_id', $primary_key)->first();
            } catch (\Throwable $e) {
                $customer = null;
            }
            $data['primary_key'] = $request->query('primary_key');
            $subtitle = __('customer.text_edit');
        } else {
            $data['primary_key'] = "";
            $subtitle = __('customer.text_add');
        }

        $breadcrumbs = [
            [
                'text' => __('customer.text_home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home'
            ],
            [
                'text' => __('customer.text_customer_list'),
                'icon' => '',
                'href' => route('customers')
            ],
            [
                'text' => $subtitle,
                'icon' => '',
                'href' => ''
            ]
        ];

        $placeholder = Storage::url('uploads/images/no-image.png');

        $segments = CustomerSegment::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'type']);

        if (!empty($customer)) {
            $data['customer_name'] = $customer->customer_name;
            $data['address']       = $customer->address;
            $data['phone']         = $customer->phone;
            $data['email']         = $customer->email;
            $data['image']         = $customer->image;
            $data['thumb']         = !empty($customer->image) && Storage::disk('public')->exists($customer->image) ? Storage::url($customer->image) : $placeholder;
            $data['status']        = (int) ($customer->status ?? 1);
            $data['customer_type'] = (string) ($customer->customer_type ?? '');
            $data['segment_id']    = $customer->segment_id ? (int) $customer->segment_id : null;
        } else {
            $data['customer_name'] = "";
            $data['address']       = "";
            $data['phone']         = "";
            $data['email']         = "";
            $data['image']         = "";
            $data['thumb']         = $placeholder;
            $data['status']        = 1;
            $data['customer_type'] = "";
            $data['segment_id']    = null;
        }

        $data['placeholder'] = $placeholder;

        return view('backend.general.customer_form', [
            'title'       => __('customer.text_customer'),
            'subtitle'    => $subtitle,
            'breadcrumbs' => $breadcrumbs,
            'data'        => $data,
            'segments'    => $segments,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $name = trim((string) $request->input('customer_name', ''));
        if (empty($name)) {
            $json['error']['name'] = __('customer.error_name');
        } elseif (mb_strlen($name) > 90) {
            $json['error']['name'] = 'Nama pelanggan maksimal 90 karakter.';
        }

        $email = trim((string) $request->input('email', ''));
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $json['error']['email'] = 'Format email tidak valid.';
        }

        if (!empty($json['error'])) {
            $json['status'] = 'error';
            $json['message'] = __('customer.error_warning');
            return response()->json($json);
        }

        $userId = Auth::id() ?? session('user.user_id') ?? 1;
        $status = $request->has('status') ? (int) $request->input('status') : 1;
        $customerType = trim((string) $request->input('customer_type', ''));

        // Resolusi segment: pilihan eksplisit, atau default dari tipe pelanggan lama.
        $segmentRequested = $request->filled('segment_id') || $customerType !== '';
        $segmentId = $request->filled('segment_id') ? (int) $request->input('segment_id') : 0;
        if ($segmentId > 0 && !CustomerSegment::query()->whereKey($segmentId)->where('is_active', true)->exists()) {
            $segmentId = 0;
        }
        if ($segmentId <= 0 && $customerType !== '') {
            $typeMap = [
                'internal_outlet' => CustomerSegment::TYPE_INTERNAL_OUTLET,
                'grosir'          => CustomerSegment::TYPE_WHOLESALE,
                'wholesale'       => CustomerSegment::TYPE_WHOLESALE,
                'reseller'        => CustomerSegment::TYPE_RESELLER,
                'distributor'     => CustomerSegment::TYPE_DISTRIBUTOR,
                'retail'          => CustomerSegment::TYPE_RETAIL,
            ];
            $type = $typeMap[strtolower($customerType)] ?? null;
            if ($type) {
                $segmentId = (int) (CustomerSegment::idForType($type) ?? 0);
            }
        }
        $segmentId = $segmentId > 0 ? $segmentId : null;

        if (empty($request->input('primary_key'))) {
            $customer = Customer::create([
                'customer_name' => $name,
                'customer_type' => $customerType !== '' ? $customerType : 'retail',
                'segment_id'    => $segmentId,
                'address'       => $request->input('address'),
                'image'         => $request->input('image'),
                'phone'         => $request->input('phone'),
                'email'         => $email,
                'status'        => $status,
                'user_id'       => $userId
            ]);

            ActivityLog::record('create', 'customer', 'Menambahkan pelanggan baru "' . $name . '"', [
                'id' => $customer->customer_id
            ]);

            $primaryKey = Crypt::encryptString((string) $customer->customer_id);
        } else {
            try {
                $id = Crypt::decryptString($request->input('primary_key'));
            } catch (\Throwable $e) {
                return response()->json(['status' => 'error', 'message' => 'ID pelanggan tidak valid'], 400);
            }

            $existing = Customer::query()->where('customer_id', $id)->first();
            $update = [
                'customer_name' => $name,
                'address'       => $request->input('address'),
                'image'         => $request->input('image'),
                'phone'         => $request->input('phone'),
                'email'         => $email,
                'status'        => $status,
                'user_id'       => $userId
            ];

            // Segmen hanya ditimpa bila request secara eksplisit mengirim pilihan/tipe.
            if ($segmentRequested) {
                $update['segment_id'] = $segmentId;
            }

            // Jangan menimpa tipe pelanggan lama bila request tidak mengirimkannya.
            if ($customerType !== '') {
                $update['customer_type'] = $customerType;
            } elseif (!$existing || (string) ($existing->customer_type ?? '') === '') {
                $update['customer_type'] = 'retail';
            }

            Customer::where('customer_id', $id)->update($update);

            ActivityLog::record('update', 'customer', 'Memperbarui data pelanggan "' . $name . '"', [
                'id' => $id
            ]);

            $primaryKey = Crypt::encryptString((string) $id);
        }

        return response()->json([
            'status'      => 'success',
            'message'     => __('customer.text_success'),
            'primary_key' => $primaryKey,
            'metrics'     => $this->calculateMetrics(),
        ]);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $primaryKeyInput = $request->input('primary_key');
        if (empty($primaryKeyInput)) {
            return response()->json(['status' => 'error', 'message' => 'Parameter tidak valid'], 400);
        }

        try {
            $id = is_numeric($primaryKeyInput) ? (int) $primaryKeyInput : (int) Crypt::decryptString($primaryKeyInput);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'ID tidak valid'], 400);
        }

        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['status' => 'error', 'message' => 'Pelanggan tidak ditemukan'], 404);
        }

        $newStatus = ($customer->status == 1) ? 0 : 1;
        $customer->status = $newStatus;
        $customer->save();

        ActivityLog::record('status_change', 'customer', 'Mengubah status pelanggan "' . $customer->customer_name . '" menjadi ' . ($newStatus ? 'Aktif' : 'Nonaktif'), [
            'id' => $id, 'status' => $newStatus
        ]);

        return response()->json([
            'status'     => 'success',
            'new_status' => $newStatus,
            'message'    => __('customer.text_success_status'),
            'metrics'    => $this->calculateMetrics(),
        ]);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = (array) $request->input('selected', []);

        if (empty($selected)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('customer.error_selected'),
            ], 400);
        }

        $resolvedIds = [];
        foreach ($selected as $item) {
            if (is_numeric($item)) {
                $resolvedIds[] = (int) $item;
            } else {
                try {
                    $resolvedIds[] = (int) Crypt::decryptString($item);
                } catch (\Throwable $e) {}
            }
        }

        if (empty($resolvedIds)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('customer.error_selected'),
            ], 400);
        }

        Customer::whereIn('customer_id', $resolvedIds)->delete();

        ActivityLog::record('delete', 'customer', 'Menghapus pelanggan ID: ' . implode(', ', $resolvedIds));

        return response()->json([
            'status'  => 'success',
            'message' => __('customer.text_deleted'),
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function getMetrics(): JsonResponse
    {
        $metrics = $this->calculateMetrics();

        return response()->json([
            'status'   => 'success',
            'metrics'  => $metrics,
            'total'    => $metrics['total'],
            'active'   => $metrics['active'],
            'inactive' => $metrics['inactive'],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filter = (int) $request->input('filter', 0);
        $query = Customer::query()->orderBy('customer_id', 'desc');

        if ($filter === 1) {
            $query->where('status', 1);
        } elseif ($filter === 2) {
            $query->where('status', 0);
        }

        $customers = $query->get();

        $filename = 'pelanggan-' . date('Y-m-d-His') . '.csv';

        ActivityLog::record('export', 'customer', 'Mengekspor ' . $customers->count() . ' data pelanggan ke CSV.');

        return response()->streamDownload(function () use ($customers) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                __('customer.column_name'),
                'Segmen Pelanggan',
                __('customer.column_email'),
                __('customer.column_phone'),
                __('customer.entry_address'),
                __('customer.column_status'),
                'Tanggal Dibuat'
            ]);

            foreach ($customers as $c) {
                fputcsv($handle, [
                    $c->customer_id,
                    $c->customer_name,
                    $c->segment?->name ?: '-',
                    $c->email ?: '-',
                    $c->phone ?: '-',
                    $c->address ?: '-',
                    $c->status == 1 ? __('customer.entry_active') : __('customer.entry_not_active'),
                    $c->created_at ? $c->created_at->format('Y-m-d H:i:s') : '-'
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    private function calculateMetrics(): array
    {
        $total = Customer::count();
        $active = Customer::where('status', 1)->count();
        $inactive = Customer::where('status', '!=', 1)->count();

        return [
            'total'    => $total,
            'active'   => $active,
            'inactive' => $inactive,
        ];
    }
}
