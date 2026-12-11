<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_name',
        'full_name',
        'email',
        'phone',
        'password',
        'user_group_id',
        'location_id',
        'status',
        'role',
        'image'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'location_id' => 'integer',
        ];
    }

    public static function getDataTable($params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
        $filterStatus = $params['filter_status'] ?? $params['status'] ?? null;
        $filterGroup = $params['filter_group'] ?? $params['group'] ?? null;

        $columns = [
            'users.user_id',
            'users.image',
            'users.user_name',
            'users.email',
            'users.phone',
            'user_groups.user_group_name',
            'locations.name',
            'users.status',
            'users.user_id',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

        $query = DB::table('users')
            ->leftJoin('user_groups', 'users.user_group_id', '=', 'user_groups.user_group_id')
            ->leftJoin('locations', 'users.location_id', '=', 'locations.id')
            ->select('users.*', 'user_groups.user_group_name', 'locations.name as location_name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.user_name', 'like', "%{$search}%")
                  ->orWhere('users.full_name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%")
                  ->orWhere('users.phone', 'like', "%{$search}%")
                  ->orWhere('user_groups.user_group_name', 'like', "%{$search}%")
                  ->orWhere('locations.name', 'like', "%{$search}%")
                  ->orWhereExists(function ($sub) use ($search): void {
                      $sub->select(DB::raw(1))
                          ->from('user_locations as ul')
                          ->join('locations as ull', 'ull.id', '=', 'ul.location_id')
                          ->whereColumn('ul.user_id', 'users.user_id')
                          ->where('ull.name', 'like', "%{$search}%");
                  });
            });
        }

        if ($filterStatus !== null && $filterStatus !== '' && $filterStatus !== '0') {
            if ($filterStatus == '1') {
                $query->where('users.status', 1);
            } elseif ($filterStatus == '2') {
                $query->where('users.status', 0);
            }
        }

        if (!empty($filterGroup) && (int) $filterGroup > 0) {
            $query->where('users.user_group_id', (int) $filterGroup);
        }

        $totalData = $query->count();

        $query->orderBy($orderColumn, $orderDirection)
              ->offset($start)
              ->limit($length);

        $data = $query->get();

        return [
            'data' => $data,
            'total' => $totalData,
        ];
    }

    public static function getDataUsed($primary_key)
    {
        $user = self::find($primary_key);
        if (!$user) return null;

        if ($user->user_id == 1) {
            return $user->user_name . ' (' . __('user.cant_delete_admin') . ')';
        }

        return null;
    }

    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class, 'user_group_id', 'user_group_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    /**
     * Lokasi yang boleh diakses user (termasuk lokasi utama).
     */
    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'user_locations', 'user_id', 'location_id')
            ->withTimestamps();
    }

    /**
     * @return list<int>
     */
    public function accessibleLocationIds(): array
    {
        $ids = DB::table('user_locations')
            ->where('user_id', (int) $this->user_id)
            ->orderBy('id')
            ->pluck('location_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if ($this->location_id && !in_array((int) $this->location_id, $ids, true)) {
            array_unshift($ids, (int) $this->location_id);
        }

        return array_values(array_unique($ids));
    }

    public function hasLocationAccess(?int $locationId): bool
    {
        if ($locationId === null || $locationId <= 0) {
            return true;
        }

        if ($this->hasGlobalLocationAccess()) {
            return true;
        }

        return in_array($locationId, $this->accessibleLocationIds(), true);
    }

    /**
     * Simpan daftar lokasi user. Lokasi utama (`location_id`) diambil dari
     * pilihan pertama, atau dipertahankan bila masih termasuk pilihan.
     *
     * @param  list<int>  $locationIds
     */
    public function syncLocations(array $locationIds): void
    {
        $locationIds = array_values(array_unique(array_filter(
            array_map('intval', $locationIds),
            fn (int $id) => $id > 0
        )));

        $primary = $this->location_id ? (int) $this->location_id : null;
        if ($primary !== null && !in_array($primary, $locationIds, true)) {
            $primary = null;
        }
        if ($primary === null) {
            $primary = $locationIds[0] ?? null;
        }

        $this->location_id = $primary;

        $this->locations()->sync($locationIds);
    }

    public function isOutletUser(): bool
    {
        $ids = $this->accessibleLocationIds();

        if ($ids === []) {
            return false;
        }

        $types = Location::query()
            ->whereIn('id', $ids)
            ->pluck('type');

        return $types->isNotEmpty()
            && $types->every(fn ($type) => $type === Location::TYPE_OUTLET);
    }

    public function hasGlobalLocationAccess(): bool
    {
        $role = strtolower((string) $this->role);

        // Pengguna yang ditautkan ke lokasi hanya global bila role-nya memang lintas lokasi.
        return in_array($role, ['admin', 'owner', 'superadmin'], true);
    }
}
