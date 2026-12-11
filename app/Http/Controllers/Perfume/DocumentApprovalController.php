<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\DocumentApproval;
use App\Models\Location;
use App\Services\DocumentApprovalService;
use App\Services\LocationContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

/**
 * Pusat Approval Dokumen lintas modul:
 * penyesuaian stok, GRN, surat jalan, transfer stok, dan purchase order.
 */
class DocumentApprovalController extends Controller
{
    public function __construct(
        private readonly DocumentApprovalService $approvals,
        private readonly LocationContext $locations,
    ) {
    }

    public function index(Request $request): View|\Illuminate\Http\RedirectResponse
    {
        $type = $this->resolveType((string) $request->input('document_type', ''));
        $status = (string) $request->input('status', DocumentApproval::STATUS_PENDING);
        if ($status !== 'all' && !array_key_exists($status, DocumentApproval::statusOptions())) {
            $status = DocumentApproval::STATUS_PENDING;
        }

        $locationType = $this->resolveLocationType((string) $request->input('location_type', ''));

        // Lokasi yang boleh diakses: null untuk user global (semua lokasi),
        // selain itu daftar lokasi tertaut (bisa lebih dari satu untuk supervisor).
        $scopeLocationIds = $this->locations->visibleLocationIds();

        if ($locationType !== null && $scopeLocationIds !== null) {
            $hasType = Location::query()
                ->whereIn('id', $scopeLocationIds)
                ->where('type', $locationType)
                ->exists();

            if (!$hasType) {
                $locationType = null;
            }
        }
        $requestedLocationId = $request->filled('location_id') ? (int) $request->input('location_id') : null;
        $locationId = null;

        if ($scopeLocationIds === null) {
            if ($requestedLocationId !== null && $requestedLocationId > 0) {
                $this->locations->assertLocationAccess($requestedLocationId);
                $locationId = $requestedLocationId;
            }
        } elseif (count($scopeLocationIds) === 1) {
            $locationId = $scopeLocationIds[0];
        } elseif ($requestedLocationId !== null && in_array($requestedLocationId, $scopeLocationIds, true)) {
            $locationId = $requestedLocationId;
        }

        // Pastikan lokasi terpilih sesuai dengan jenis lokasi yang difilter.
        if ($locationType !== null && $locationId !== null) {
            $selected = Location::query()->find($locationId);
            if (!$selected || $selected->type !== $locationType) {
                $locationId = null;
            }
        }

        $locations = Location::query()
            ->active()
            ->when($locationType !== null, fn ($query) => $query->where('type', $locationType))
            ->when($scopeLocationIds !== null, fn ($query) => $query->whereIn('id', $scopeLocationIds))
            ->orderBy('name')
            ->get(['id', 'name', 'type']);

        return view('backend.perfume.approval.index', [
            'title' => __('perfume.text_document_approval'),
            'subtitle' => __('perfume.text_document_approval_subtitle'),
            'breadcrumbs' => [
                ['name' => __('sidebar.text_dashboard'), 'url' => route('dashboard.index')],
                ['name' => __('sidebar.text_management'), 'url' => '#'],
                ['name' => __('perfume.text_document_approval'), 'url' => route('document-approvals')],
            ],
            'metrics' => $this->metrics($type, $locationType, $locationId, $scopeLocationIds),
            'types' => DocumentApproval::typeOptions(),
            'statuses' => DocumentApproval::statusOptions(),
            'type' => $type,
            'status' => $status,
            'locationType' => $locationType,
            'locations' => $locations,
            'locationId' => $locationId,
            'isGlobal' => $this->locations->isGlobal(),
            'canFilterLocation' => $this->locations->isGlobal() || count($this->locations->accessibleLocationIds()) > 1,
        ]);
    }

    public function getApprovals(Request $request): JsonResponse
    {
        $type = $this->resolveType((string) $request->input('document_type', ''));
        $status = (string) $request->input('status', DocumentApproval::STATUS_PENDING);
        $locationType = $this->resolveLocationType((string) $request->input('location_type', ''));

        // Untuk user multi-lokasi (supervisor), lihat seluruh lokasi yang ditautkan
        // atau satu lokasi yang dipilih selama masih dalam wewenangnya.
        $scopeLocationIds = $this->locations->visibleLocationIds();

        // Cerminkan validasi index(): jenis lokasi yang tidak tersedia pada
        // lokasi yang boleh diakses dianggap "semua jenis".
        if ($locationType !== null && $scopeLocationIds !== null) {
            $hasType = Location::query()
                ->whereIn('id', $scopeLocationIds)
                ->where('type', $locationType)
                ->exists();

            if (!$hasType) {
                $locationType = null;
            }
        }

        $requestedLocationId = $request->filled('location_id') ? (int) $request->input('location_id') : null;
        $locationId = null;

        if ($scopeLocationIds === null) {
            $locationId = $this->locations->optionalLocationId($requestedLocationId);
        } elseif (count($scopeLocationIds) === 1) {
            $locationId = $scopeLocationIds[0];
        } elseif ($requestedLocationId !== null && in_array($requestedLocationId, $scopeLocationIds, true)) {
            $locationId = $requestedLocationId;
        }

        // Lokasi terpilih wajib sesuai dengan jenis lokasi yang difilter;
        // filter ini kini murni AJAX sehingga lokasi yang tidak cocok diabaikan.
        if ($locationType !== null && $locationId !== null) {
            $selected = Location::query()->find($locationId);
            if (!$selected || $selected->type !== $locationType) {
                $locationId = null;
            }
        }

        $search = trim((string) $request->input('search.value', ''));
        $start = max(0, (int) $request->input('start', 0));
        $length = max(1, min(100, (int) $request->input('length', 10)));

        $base = DB::table('document_approvals as da')
            ->leftJoin('locations as l', 'l.id', '=', 'da.location_id')
            ->leftJoin('users as u', 'u.user_id', '=', 'da.requested_by')
            ->leftJoin('users as ap', 'ap.user_id', '=', 'da.approved_by')
            ->when($type !== null, fn ($query) => $query->where('da.document_type', $type))
            ->when($locationId !== null, fn ($query) => $query->where('da.location_id', $locationId))
            ->when(
                $locationId === null && $scopeLocationIds !== null,
                fn ($query) => $query->whereIn('da.location_id', $scopeLocationIds)
            )
            ->when(
                $locationId === null && $locationType !== null,
                fn ($query) => $query->whereIn(
                    'da.location_id',
                    Location::query()->where('type', $locationType)->select('id')
                )
            );

        $totalRecords = (clone $base)->count();

        if ($status !== 'all' && $status !== '') {
            $base->where('da.status', $status);
        }

        if ($search !== '') {
            $base->where(function ($query) use ($search): void {
                $query->where('da.document_no', 'like', "%{$search}%")
                    ->orWhere('l.name', 'like', "%{$search}%")
                    ->orWhere('u.full_name', 'like', "%{$search}%")
                    ->orWhere('u.user_name', 'like', "%{$search}%")
                    ->orWhere('ap.full_name', 'like', "%{$search}%");
            });
        }

        $filteredRecords = (clone $base)->count();
        $typeOptions = DocumentApproval::typeOptions();
        $statusOptions = DocumentApproval::statusOptions();

        $rows = $base
            ->select([
                'da.*',
                'l.name as location_name',
                'u.full_name as requester_full_name',
                'u.user_name as requester_user_name',
                'ap.full_name as approver_full_name',
                'ap.user_name as approver_user_name',
            ])
            ->orderByDesc('da.id')
            ->offset($start)
            ->limit($length)
            ->get();

        $data = $rows->map(function ($row) use ($typeOptions, $statusOptions): array {
            return [
                'id' => (int) $row->id,
                'document_type' => $row->document_type,
                'document_type_label' => $typeOptions[$row->document_type] ?? $row->document_type,
                'document_no' => e((string) $row->document_no),
                'document_date' => $row->document_date ? date('d M Y', strtotime((string) $row->document_date)) : '-',
                'location_name' => e((string) ($row->location_name ?? '-')),
                'total_amount' => 'Rp ' . number_format((float) $row->total_amount, 0, ',', '.'),
                'total_qty' => $this->formatQty((float) $row->total_qty),
                'status' => $row->status,
                'status_label' => $statusOptions[$row->status] ?? $row->status,
                'requested_by' => e((string) ($row->requester_full_name ?: $row->requester_user_name ?: '-')),
                'approved_by' => e((string) ($row->approver_full_name ?: $row->approver_user_name ?: '-')),
                'approved_at' => $row->approved_at ? date('d M Y, H:i', strtotime((string) $row->approved_at)) : '-',
                'created_at' => $row->created_at ? date('d M Y, H:i', strtotime((string) $row->created_at)) : '-',
            ];
        });

        // Daftar lokasi untuk filter (sesuai jenis & wewenang) dan metrik
        // dikirim bersama respons agar halaman dapat diperbarui murni via AJAX
        // tanpa memuat ulang halaman saat filter jenis lokasi berubah.
        $locations = Location::query()
            ->active()
            ->when($locationType !== null, fn ($query) => $query->where('type', $locationType))
            ->when($scopeLocationIds !== null, fn ($query) => $query->whereIn('id', $scopeLocationIds))
            ->orderBy('name')
            ->get(['id', 'name', 'type'])
            ->map(fn ($location) => [
                'id' => (int) $location->id,
                'name' => (string) $location->name,
                'type_label' => $location->type === Location::TYPE_WAREHOUSE
                    ? __('perfume.text_warehouse')
                    : __('perfume.text_store'),
            ])
            ->values();

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
            'metrics' => $this->metrics($type, $locationType, $locationId, $scopeLocationIds),
            'locations' => $locations,
        ]);
    }

    public function detail(int $approval): JsonResponse
    {
        $document = DocumentApproval::query()->find($approval);

        if (!$document) {
            return response()->json(['error' => __('perfume.error_approval_not_found')], 404);
        }

        try {
            $this->locations->assertLocationAccess($document->location_id);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }

        $detail = $this->approvals->detail($document);
        $detail['can_approve'] = $document->isPending();

        return response()->json($detail);
    }

    public function approve(Request $request, int $approval): JsonResponse
    {
        $document = DocumentApproval::query()->find($approval);

        if (!$document) {
            return response()->json(['error' => __('perfume.error_approval_not_found')], 404);
        }

        try {
            $this->locations->assertLocationAccess($document->location_id);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }

        $notes = trim((string) $request->input('approval_notes', ''));

        try {
            $updated = $this->approvals->approve($document, (int) (Auth::id() ?? 0) ?: null, $notes !== '' ? $notes : null);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => __('perfume.success_document_approved'),
            'status' => $updated->status,
            'status_label' => $updated->statusLabel(),
        ]);
    }

    public function reject(Request $request, int $approval): JsonResponse
    {
        $document = DocumentApproval::query()->find($approval);

        if (!$document) {
            return response()->json(['error' => __('perfume.error_approval_not_found')], 404);
        }

        try {
            $this->locations->assertLocationAccess($document->location_id);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }

        $notes = trim((string) $request->input('approval_notes', ''));

        if ($notes === '') {
            return response()->json([
                'error' => ['approval_notes' => __('perfume.error_rejection_reason_required')],
            ], 422);
        }

        try {
            $updated = $this->approvals->reject($document, (int) (Auth::id() ?? 0) ?: null, $notes);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => __('perfume.success_document_rejected'),
            'status' => $updated->status,
            'status_label' => $updated->statusLabel(),
        ]);
    }

    /**
     * @return array{pending: int, approved_today: int, rejected: int}
     */
    private function metrics(?string $type, ?string $locationType, ?int $locationId, ?array $scopeLocationIds = null): array
    {
        $base = DB::table('document_approvals')
            ->when($type !== null, fn ($query) => $query->where('document_type', $type))
            ->when($locationId !== null, fn ($query) => $query->where('location_id', $locationId))
            ->when(
                $locationId === null && $scopeLocationIds !== null,
                fn ($query) => $query->whereIn('location_id', $scopeLocationIds)
            )
            ->when(
                $locationId === null && $locationType !== null,
                fn ($query) => $query->whereIn(
                    'location_id',
                    Location::query()->where('type', $locationType)->select('id')
                )
            );

        return [
            'pending' => (clone $base)->where('status', DocumentApproval::STATUS_PENDING)->count(),
            'approved_today' => (clone $base)
                ->where('status', DocumentApproval::STATUS_APPROVED)
                ->whereDate('approved_at', now()->toDateString())
                ->count(),
            'rejected' => (clone $base)->where('status', DocumentApproval::STATUS_REJECTED)->count(),
        ];
    }

    private function resolveType(string $type): ?string
    {
        return array_key_exists($type, DocumentApproval::typeOptions()) ? $type : null;
    }

    private function resolveLocationType(string $type): ?string
    {
        return in_array($type, [Location::TYPE_WAREHOUSE, Location::TYPE_OUTLET], true) ? $type : null;
    }

    private function formatQty(float $value): string
    {
        $formatted = rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');

        return $formatted === '' || $formatted === '-0' ? '0' : $formatted;
    }
}
