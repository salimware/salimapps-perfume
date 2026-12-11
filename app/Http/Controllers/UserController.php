<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserGroup;
use App\Models\Location;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function index()
    {
        $breadcrumbs = [
            [
                'text' => __('user.home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('user.user_list'),
                'icon' => '',
                'href' => route('users'),
            ],
        ];

        $metrics = $this->calculateMetrics();
        $usergroups = UserGroup::orderBy('user_group_name', 'asc')->get();

        return view('backend.users.user', [
            'title'       => __('user.users'),
            'subtitle'    => __('user.user_list'),
            'breadcrumbs' => $breadcrumbs,
            'metrics'     => $metrics,
            'usergroups'  => $usergroups,
        ]);
    }

    public function getUsers(Request $request): JsonResponse
    {
        $params = [
            'search'           => $request->input('search.value'),
            'start'            => $request->input('start'),
            'length'           => $request->input('length'),
            'orderColumnIndex' => $request->input('order.0.column'),
            'orderDirection'   => $request->input('order.0.dir'),
            'filter_status'    => $request->input('status'),
            'filter_group'     => $request->input('group'),
        ];

        $result = User::getDataTable($params);

        // Tombol impersonasi hanya untuk admin dan tidak tampil saat admin
        // sudah berada dalam mode impersonasi (mencegah impersonasi berlapis).
        $currentUser = Auth::user();
        $canImpersonate = $currentUser
            && $this->canImpersonate($currentUser)
            && !session()->has('impersonator_id');
        $currentUserId = $currentUser ? (int) $currentUser->user_id : 0;

        $userIds = $result['data']->pluck('user_id')->map(fn ($id) => (int) $id)->all();
        $locationMap = $userIds === [] ? collect() : DB::table('user_locations')
            ->join('locations', 'locations.id', '=', 'user_locations.location_id')
            ->whereIn('user_locations.user_id', $userIds)
            ->orderBy('locations.name')
            ->get(['user_locations.user_id', 'locations.id', 'locations.name'])
            ->groupBy('user_id');

        $formattedData = $result['data']->map(function ($user) use ($locationMap, $canImpersonate, $currentUserId) {
            $image = $this->resolveImageUrl($user->image);

            $encId = Crypt::encryptString((string) $user->user_id);

            $locations = $locationMap->get((int) $user->user_id, collect());
            $locationNames = $locations->pluck('name')->map(fn ($name) => (string) $name)->values()->all();

            if ($locationNames === [] && $user->location_name) {
                $locationNames = [(string) $user->location_name];
            }

            return [
                'user_id'         => $user->user_id,
                'primary_key'     => $encId,
                'image'           => $image,
                'user_name'       => $user->user_name,
                'full_name'       => $user->full_name ?? '',
                'email'           => $user->email,
                'phone'           => $user->phone ?? '',
                'user_group_name' => $user->user_group_name ?? '-',
                'location_name'   => $locationNames[0] ?? null,
                'location_names'  => $locationNames,
                'role'            => $user->role ?? 'admin',
                'status'          => (int) $user->status,
                'edit'            => route('users.edit') . '?primary_key=' . urlencode($encId),
                'can_impersonate' => $canImpersonate
                    && (int) $user->user_id !== $currentUserId
                    && (int) $user->status === 1,
            ];
        });

        return response()->json([
            'draw'            => intval($request->input('draw')),
            'recordsTotal'    => $result['total'],
            'recordsFiltered' => $result['total'],
            'data'            => $formattedData,
        ]);
    }

    public function showForm(Request $request)
    {
        $data = [];
        $subtitle = __('user.text_add');
        $user = null;

        if (!empty($request->query('primary_key'))) {
            try {
                $primaryKey = Crypt::decryptString($request->query('primary_key'));
                $user = User::where('user_id', $primaryKey)->first();
                $data['primary_key'] = $request->query('primary_key');
                $subtitle = __('user.text_edit');
            } catch (\Throwable $e) {
                return redirect()->route('users')->with('error', 'ID pengguna tidak valid.');
            }
        } else {
            $data['primary_key'] = "";
        }

        $breadcrumbs = [
            [
                'text' => __('user.home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('user.user_list'),
                'icon' => '',
                'href' => route('users'),
            ],
            [
                'text' => $subtitle,
                'icon' => '',
                'href' => '',
            ],
        ];

        $placeholder = Storage::url('uploads/images/no-image.png');

        if (!empty($user)) {
            $data['user_name']     = $user->user_name;
            $data['full_name']     = $user->full_name;
            $data['email']         = $user->email;
            $data['phone']         = $user->phone;
            $data['user_group_id'] = $user->user_group_id;
            $data['location_id']   = $user->location_id;
            $data['location_ids']  = $user->accessibleLocationIds();
            $data['role']          = $user->role ?: ($user->location_id ? 'staff' : 'admin');
            $data['status']        = (int) $user->status;
            $data['image']         = $this->cleanImagePath($user->image) ?? '';
            $data['thumb']         = $this->resolveImageUrl($user->image, $placeholder);
        } else {
            $data['user_name']     = "";
            $data['full_name']     = "";
            $data['email']         = "";
            $data['phone']         = "";
            $data['user_group_id'] = 0;
            $data['location_id']   = null;
            $data['location_ids']  = [];
            $data['role']          = 'admin';
            $data['status']        = 1;
            $data['image']         = "";
            $data['thumb']         = $placeholder;
        }

        $data['usergroups']  = UserGroup::orderBy('user_group_name', 'asc')->get();
        $data['locations']   = Location::query()->where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $data['placeholder'] = $placeholder;

        return view('backend.users.user_form', [
            'title'       => __('user.users'),
            'subtitle'    => $subtitle,
            'breadcrumbs' => $breadcrumbs,
            'data'        => $data,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $json = ['error' => []];
        $currentAuthId = Auth::id() ?? session('user.user_id') ?? 1;

        $userId = 0;
        if (!empty($request->input('primary_key'))) {
            try {
                $userId = (int) Crypt::decryptString($request->input('primary_key'));
            } catch (\Throwable $e) {
                return response()->json(['status' => 'error', 'message' => 'ID pengguna tidak valid.'], 400);
            }
        }

        $existingUser = null;
        if ($userId > 0) {
            $existingUser = User::find($userId);
            if (!$existingUser) {
                return response()->json(['status' => 'error', 'message' => __('user.error_user_not_found')], 404);
            }
        }

        $username = trim((string) $request->input('user_name', ''));
        if (empty($username) && $existingUser) {
            $username = $existingUser->user_name;
        }

        if (empty($username)) {
            $json['error']['username'] = __('user.error_username');
        } elseif (preg_match('/\s/', $username)) {
            $json['error']['username'] = __('user.error_username_space');
        } else {
            $query = User::where('user_name', $username);
            if ($userId > 0) {
                $query->where('user_id', '!=', $userId);
            }
            if ($query->exists()) {
                $json['error']['username'] = __('user.error_username_used');
            }
        }

        $fullname = trim((string) $request->input('full_name', ''));
        if (empty($fullname)) {
            $json['error']['fullname'] = __('user.error_fullname');
        }

        $email = trim((string) $request->input('email', ''));
        if (empty($email)) {
            $json['error']['email'] = __('user.error_email_required');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $json['error']['email'] = __('user.error_email_invalid');
        } else {
            $query = User::where('email', $email);
            if ($userId > 0) {
                $query->where('user_id', '!=', $userId);
            }
            if ($query->exists()) {
                $json['error']['email'] = __('user.error_email_used');
            }
        }

        $password = (string) $request->input('password', '');
        $confirm  = (string) $request->input('confirm', '');

        if ($userId === 0 && empty($password)) {
            $password = '1234567890';
        }

        if (!empty($password) && $password !== $confirm) {
            $json['error']['confirm'] = __('user.error_confirm');
        }

        // Handle user_group_id: if sent in form, validate; if omitted (e.g. updating profile), retain existing
        if ($request->has('user_group_id')) {
            $userGroupId = (int) $request->input('user_group_id', 0);
            if ($userGroupId <= 0) {
                $json['error']['usergroup'] = __('user.select_group');
            }
        } elseif ($existingUser) {
            $userGroupId = (int) $existingUser->user_group_id;
        } else {
            $userGroupId = 1;
        }

        // Handle status: if sent in form, validate; if omitted (e.g. updating profile), retain existing
        if ($request->has('status')) {
            $status = (int) $request->input('status');
        } elseif ($existingUser) {
            $status = (int) $existingUser->status;
        } else {
            $status = 1;
        }

        // Guard: Prevent deactivating self
        if ($userId > 0 && $userId === (int) $currentAuthId && $status === 0) {
            $json['error']['status'] = __('user.cant_deactivate_self');
        }

        // Penautan lokasi operasional & peran akses (hanya dikirim dari form admin user)
        $locationIds = null;

        if ($request->has('location_ids_present') || $request->has('location_ids') || $request->has('location_id')) {
            $raw = $request->input('location_ids', $request->input('location_id'));
            $raw = is_array($raw) ? $raw : ($raw !== null && $raw !== '' ? [$raw] : []);

            $locationIds = array_values(array_unique(array_filter(
                array_map('intval', $raw),
                fn (int $id) => $id > 0
            )));

            $validIds = $locationIds === []
                ? []
                : Location::query()->whereIn('id', $locationIds)->pluck('id')->map(fn ($id) => (int) $id)->all();

            if (count($validIds) !== count($locationIds)) {
                $json['error']['location_ids'] = __('user.error_location_invalid');
            }

            $locationIds = $validIds;
            $existingPrimary = $existingUser && $existingUser->location_id ? (int) $existingUser->location_id : null;
            $locationId = ($existingPrimary !== null && in_array($existingPrimary, $locationIds, true))
                ? $existingPrimary
                : ($locationIds[0] ?? null);
        } elseif ($existingUser) {
            $locationIds = $existingUser->accessibleLocationIds();
            $locationId = $existingUser->location_id ? (int) $existingUser->location_id : null;
        } else {
            $locationId = null;
            $locationIds = [];
        }

        if ($request->has('role')) {
            $role = in_array($request->input('role'), ['admin', 'staff'], true)
                ? (string) $request->input('role')
                : 'staff';
        } elseif ($existingUser) {
            $role = $existingUser->role ?: 'admin';
        } else {
            $role = $locationId ? 'staff' : 'admin';
        }

        if ($locationId !== null && $role === 'admin') {
            $json['error']['role'] = __('user.error_role_conflict');
        }

        if (!empty($json['error'])) {
            $json['status'] = 'error';
            $json['message'] = __('user.msg_warning');
            return response()->json($json);
        }

        $cleanImage = $this->cleanImagePath($request->input('image'));

        if ($userId === 0) {
            $user = User::create([
                'user_name'     => $username,
                'full_name'     => $fullname,
                'email'         => $email,
                'phone'         => $request->input('phone'),
                'user_group_id' => $userGroupId,
                'location_id'   => $locationId,
                'role'          => $role,
                'status'        => $status,
                'image'         => $cleanImage,
                'password'      => Hash::make($password),
            ]);

            $user->syncLocations($locationIds ?? []);
            $user->save();

            ActivityLog::record('create', 'user', 'Menambahkan pengguna baru "' . $username . '"', [
                'id' => $user->user_id,
            ]);

            $primaryKey = Crypt::encryptString((string) $user->user_id);
        } else {
            $updateData = [
                'user_name'     => $username,
                'full_name'     => $fullname,
                'email'         => $email,
                'phone'         => $request->input('phone'),
                'user_group_id' => $userGroupId,
                'location_id'   => $locationId,
                'role'          => $role,
                'status'        => $status,
                'image'         => $cleanImage,
            ];

            if (!empty($password)) {
                $updateData['password'] = Hash::make($password);
            }

            User::where('user_id', $userId)->update($updateData);

            $fresh = User::query()->find($userId);
            if ($fresh) {
                $fresh->syncLocations($locationIds ?? []);
                $fresh->save();
            }

            // If updating current logged in user's profile, refresh session array immediately
            if ($userId === (int) $currentAuthId) {
                $freshUser = User::with('userGroup')->find($userId);
                if ($freshUser) {
                    session(['user' => $freshUser->toArray()]);
                }
            }

            ActivityLog::record('update', 'user', 'Memperbarui pengguna "' . $username . '"', [
                'id' => $userId,
            ]);

            $primaryKey = Crypt::encryptString((string) $userId);
        }

        return response()->json([
            'status'      => 'success',
            'message'     => __('user.success_save'),
            'primary_key' => $primaryKey,
            'metrics'     => $this->calculateMetrics(),
        ]);
    }

    /**
     * Masuk sebagai pengguna lain (impersonasi) untuk keperluan dukungan.
     * Hanya admin yang boleh; identitas admin asli disimpan di sesi agar
     * dapat dikembalikan kapan saja.
     */
    public function impersonate(Request $request): JsonResponse
    {
        $current = Auth::user();

        if (!$current || !$this->canImpersonate($current)) {
            return response()->json([
                'status' => 'error',
                'message' => __('user.error_impersonate_unauthorized'),
            ], 403);
        }

        if (session()->has('impersonator_id')) {
            return response()->json([
                'status' => 'error',
                'message' => __('user.error_impersonate_nested'),
            ], 422);
        }

        try {
            $userId = (int) Crypt::decryptString((string) $request->input('primary_key'));
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => __('user.error_user_not_found'),
            ], 404);
        }

        $target = User::with('userGroup')->where('user_id', $userId)->first();

        if (!$target) {
            return response()->json([
                'status' => 'error',
                'message' => __('user.error_user_not_found'),
            ], 404);
        }

        if ((int) $target->user_id === (int) $current->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => __('user.error_impersonate_self'),
            ], 422);
        }

        if ((int) $target->status !== 1) {
            return response()->json([
                'status' => 'error',
                'message' => __('user.error_impersonate_inactive'),
            ], 422);
        }

        ActivityLog::record(
            'impersonate',
            'user',
            'Masuk sebagai pengguna "' . ($target->user_name ?? $target->email) . '"',
            ['user_id' => (int) $target->user_id],
            ['user_id' => (int) $current->user_id]
        );

        session(['impersonator_id' => (int) $current->user_id]);

        Auth::login($target, true);
        $request->session()->put('user', $target->toArray());

        return response()->json([
            'status' => 'success',
            'message' => __('user.text_impersonate_success', [
                'name' => $target->full_name ?: $target->user_name,
            ]),
            'redirect' => route('dashboard.index'),
        ]);
    }

    /**
     * Kembali ke akun admin asal setelah impersonasi.
     */
    public function stopImpersonate(Request $request): RedirectResponse
    {
        $impersonatorId = (int) session('impersonator_id');

        if ($impersonatorId <= 0) {
            return redirect()->route('dashboard.index');
        }

        $original = User::with('userGroup')->where('user_id', $impersonatorId)->first();

        $request->session()->forget('impersonator_id');

        if (!$original || (int) $original->status !== 1) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', __('user.error_impersonate_restore_failed'));
        }

        Auth::login($original, true);
        $request->session()->put('user', $original->toArray());

        ActivityLog::record(
            'stop_impersonate',
            'user',
            'Kembali ke akun "' . ($original->user_name ?? $original->email) . '"'
        );

        return redirect()->route('users');
    }

    /**
     * Administrator grup 1 atau role lintas lokasi boleh melakukan impersonasi.
     */
    private function canImpersonate(User $user): bool
    {
        if ((int) $user->user_group_id === 1) {
            return true;
        }

        return in_array(strtolower((string) $user->role), ['admin', 'owner', 'superadmin'], true);
    }

    public function toggleStatus(Request $request): JsonResponse
    {
        $primaryKeyInput = $request->input('primary_key');
        if (empty($primaryKeyInput)) {
            return response()->json(['status' => 'error', 'message' => 'Parameter tidak valid'], 400);
        }

        try {
            $id = Crypt::decryptString($primaryKeyInput);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'ID pengguna tidak valid'], 400);
        }

        $currentAuthId = Auth::id() ?? session('user.user_id') ?? 1;
        if ((int) $id === (int) $currentAuthId) {
            return response()->json([
                'status'  => 'error',
                'message' => __('user.cant_deactivate_self'),
            ], 403);
        }

        $user = User::where('user_id', $id)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => __('user.error_user_not_found')], 404);
        }

        $newStatus = $user->status == 1 ? 0 : 1;
        $user->status = $newStatus;
        $user->save();

        ActivityLog::record('status_change', 'user', 'Mengubah status pengguna "' . $user->user_name . '" menjadi ' . ($newStatus === 1 ? 'Aktif' : 'Nonaktif'), [
            'id' => $user->user_id,
        ]);

        return response()->json([
            'status'     => 'success',
            'message'    => __('user.text_success_status'),
            'new_status' => $newStatus,
            'metrics'    => $this->calculateMetrics(),
        ]);
    }

    public function delete(Request $request): JsonResponse
    {
        $selected = $request->input('selected');
        if (empty($selected) || !is_array($selected)) {
            return response()->json([
                'status'  => 'error',
                'message' => __('user.delete_choice'),
            ], 400);
        }

        $currentAuthId = (int) (Auth::id() ?? session('user.user_id') ?? 1);
        $blocked = [];
        $deleted = [];

        foreach ($selected as $val) {
            $id = null;
            if (is_numeric($val)) {
                $id = (int) $val;
            } else {
                try {
                    $id = (int) Crypt::decryptString($val);
                } catch (\Throwable $e) {
                    continue;
                }
            }

            if (!$id) continue;

            $user = User::find($id);
            if (!$user) continue;

            if ($id === 1) {
                $blocked[] = $user->user_name . ' (' . __('user.cant_delete_admin') . ')';
                continue;
            }

            if ($id === $currentAuthId) {
                $blocked[] = $user->user_name . ' (' . __('user.cant_delete_self') . ')';
                continue;
            }

            $user->delete();
            DB::table('user_locations')->where('user_id', $id)->delete();
            $deleted[] = $user->user_name;
        }

        if (!empty($deleted)) {
            ActivityLog::record('delete', 'user', 'Menghapus pengguna: ' . implode(', ', $deleted));
        }

        if (!empty($blocked)) {
            $msg = '<strong>' . __('user.cant_delete') . '</strong><ul class="mb-0 mt-1">';
            foreach ($blocked as $b) {
                $msg .= '<li>' . e($b) . '</li>';
            }
            $msg .= '</ul>';

            return response()->json([
                'status'  => empty($deleted) ? 'error' : 'warning',
                'message' => $msg,
                'metrics' => $this->calculateMetrics(),
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => __('user.text_deleted'),
            'metrics' => $this->calculateMetrics(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filterStatus = $request->input('status');
        $filterGroup  = (int) $request->input('group', 0);

        $query = User::query()
            ->leftJoin('user_groups', 'users.user_group_id', '=', 'user_groups.user_group_id')
            ->select('users.*', 'user_groups.user_group_name')
            ->orderBy('users.user_id', 'asc');

        if ($filterStatus !== null && $filterStatus !== '' && $filterStatus !== '0') {
            if ($filterStatus == '1') {
                $query->where('users.status', 1);
            } elseif ($filterStatus == '2') {
                $query->where('users.status', 0);
            }
        }

        if ($filterGroup > 0) {
            $query->where('users.user_group_id', $filterGroup);
        }

        ActivityLog::record('export', 'user', 'Mengekspor daftar pengguna ke CSV');

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="users_' . date('Ymd_His') . '.csv"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for Microsoft Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Username',
                'Nama Lengkap',
                'Email',
                'Telepon',
                'Grup Pengguna',
                'Status',
                'Tanggal Dibuat',
            ]);

            $query->chunk(200, function ($users) use ($handle) {
                foreach ($users as $user) {
                    fputcsv($handle, [
                        $user->user_id,
                        $user->user_name,
                        $user->full_name,
                        $user->email,
                        $user->phone,
                        $user->user_group_name ?? '-',
                        $user->status == 1 ? 'Aktif' : 'Nonaktif',
                        $user->created_at,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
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

    protected function cleanImagePath(?string $image): ?string
    {
        if (empty($image)) {
            return null;
        }
        $clean = preg_replace('#^https?://[^/]+/#', '', $image);
        $clean = ltrim(preg_replace('#^/?storage/#', '', $clean), '/');
        return $clean !== '' ? $clean : null;
    }

    protected function resolveImageUrl(?string $image, string $placeholder = ''): string
    {
        if (empty($placeholder)) {
            $placeholder = Storage::url('uploads/images/no-image.png');
        }
        $clean = $this->cleanImagePath($image);
        if ($clean && Storage::disk('public')->exists($clean)) {
            return Storage::url($clean);
        }
        return $placeholder;
    }

    private function calculateMetrics(): array
    {
        $counts = DB::table('users')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as active')
            ->selectRaw('SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as inactive')
            ->first();

        return [
            'total'    => (int) ($counts->total ?? 0),
            'active'   => (int) ($counts->active ?? 0),
            'inactive' => (int) ($counts->inactive ?? 0),
        ];
    }

    public function profile(Request $request)
    {
        $breadcrumbs = [
            [
                'text' => __('user.home'),
                'href' => route('dashboard.index'),
                'icon' => 'fa-home',
            ],
            [
                'text' => __('user.user_profile'),
                'icon' => '',
                'href' => route('profile'),
            ],
            [
                'text' => __('user.detail_profile'),
                'icon' => '',
                'href' => '',
            ],
        ];

        $userId = Auth::id() ?? session('user.user_id') ?? 1;
        $user = User::with('userGroup')->where('user_id', $userId)->first();
        if (!$user) {
            $user = User::with('userGroup')->first();
        }

        $placeholder = Storage::url('uploads/images/no-image.png');

        $data = [];
        $data['primary_key'] = Crypt::encryptString((string) ($user->user_id ?? 1));
        $data['user_name']   = $user->user_name ?? '';
        $data['full_name']   = $user->full_name ?? '';
        $data['email']       = $user->email ?? '';
        $data['phone']       = $user->phone ?? '';
        $data['image']       = $this->cleanImagePath($user->image) ?? '';
        $data['thumb']       = $this->resolveImageUrl($user->image, $placeholder);
        $data['placeholder'] = $placeholder;
        $data['group_name']  = $user->userGroup->user_group_name ?? 'Administrator';
        $data['role']        = $user->role ?? 'admin';
        $data['created_at']  = $user->created_at ? $user->created_at->format('d M Y, H:i') : '-';
        $data['status']      = $user->status ?? 1;

        // Fetch recent 5 login records for this user
        $recentLogins = DB::table('login_logs')
            ->where('user_id', $user->user_id)
            ->orderBy('log_id', 'desc')
            ->limit(5)
            ->get();

        // Fetch recent 5 activity records for this user
        $recentActivities = DB::table('activity_logs')
            ->where('user_id', $user->user_id)
            ->orderBy('log_id', 'desc')
            ->limit(5)
            ->get();

        $loginCount = DB::table('login_logs')->where('user_id', $user->user_id)->where('status', 'success')->count();
        $activityCount = DB::table('activity_logs')->where('user_id', $user->user_id)->count();

        return view('backend.users.profile', [
            'title'            => __('user.user_profile'),
            'subtitle'         => __('user.detail_profile'),
            'breadcrumbs'      => $breadcrumbs,
            'data'             => $data,
            'recentLogins'     => $recentLogins,
            'recentActivities' => $recentActivities,
            'loginCount'       => $loginCount,
            'activityCount'    => $activityCount,
        ]);
    }
}
