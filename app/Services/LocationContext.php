<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use RuntimeException;

/**
 * Konteks lokasi aktif untuk RBAC dan scoping query.
 *
 * User outlet hanya boleh mengakses lokasinya sendiri. Owner/Admin/Gudang
 * (user tanpa location_id atau role global) dapat melihat seluruh lokasi.
 */
class LocationContext
{
    public function user(): ?User
    {
        $user = auth()->user();

        if ($user instanceof User) {
            return $user;
        }

        $id = (int) (session('user.user_id') ?? 0);

        return $id > 0 ? User::query()->find($id) : null;
    }

    public function isGlobal(): bool
    {
        $user = $this->user();

        if (!$user) {
            return true;
        }

        if (!$user->location_id) {
            return true;
        }

        return $user->hasGlobalLocationAccess();
    }

    public function locationId(?int $requested = null): int
    {
        $user = $this->user();

        if ($requested !== null && $requested > 0) {
            $this->assertLocationAccess($requested);

            return $requested;
        }

        if ($user && !empty($user->location_id)) {
            return (int) $user->location_id;
        }

        return Location::defaultWarehouseId();
    }

    public function location(?int $requested = null): ?Location
    {
        return Location::query()->find($this->locationId($requested));
    }

    /**
     * Untuk laporan: null berarti konsolidasi seluruh lokasi (hanya user global).
     */
    public function optionalLocationId(?int $requested = null): ?int
    {
        if ($requested !== null && $requested > 0) {
            $this->assertLocationAccess($requested);

            return $requested;
        }

        if ($this->isGlobal()) {
            return null;
        }

        $user = $this->user();

        return $user && $user->location_id ? (int) $user->location_id : null;
    }

    public function isOutletUser(): bool
    {
        $user = $this->user();

        if (!$user || !$user->location_id) {
            return false;
        }

        return Location::query()
            ->whereKey((int) $user->location_id)
            ->where('type', Location::TYPE_OUTLET)
            ->exists();
    }

    public function assertLocationAccess(?int $locationId): void
    {
        if ($locationId === null || $locationId <= 0) {
            return;
        }

        if ($this->isGlobal()) {
            return;
        }

        $user = $this->user();
        if (!$user || (int) $user->location_id !== $locationId) {
            throw new RuntimeException('Anda tidak memiliki akses ke lokasi ini.');
        }
    }

    public function assertWarehouseAccess(?int $locationId = null): int
    {
        $locationId = $this->locationId($locationId);
        $location = Location::query()->find($locationId);

        if (!$location || !$location->isWarehouse()) {
            throw new RuntimeException('Transaksi ini hanya dapat dilakukan pada lokasi gudang.');
        }

        return $locationId;
    }

    /**
     * Guard master data lintas entitas (lokasi, segmen pelanggan, price list).
     *
     * Master ini menentukan struktur jaringan (entitas, segmentasi harga), sehingga
     * hanya gudang pusat (user yang ditautkan ke lokasi gudang) atau user global
     * (Owner/Admin tanpa location_id) yang boleh mengelola. Outlet tidak boleh
     * membuat outlet baru, segmen baru, maupun price list grosir sendiri.
     */
    public function assertMasterDataAccess(): void
    {
        if ($this->isGlobal()) {
            return;
        }

        $user = $this->user();
        $locationId = $user && $user->location_id ? (int) $user->location_id : 0;

        if ($locationId > 0) {
            $location = Location::query()->find($locationId);

            if ($location && $location->isWarehouse()) {
                return;
            }
        }

        throw new RuntimeException('Master data multi-entitas hanya dapat dikelola oleh lokasi gudang atau owner.');
    }

    public function assertOutletAccess(?int $locationId): int
    {
        if ($locationId === null || $locationId <= 0) {
            throw new RuntimeException('Outlet tujuan wajib dipilih.');
        }

        $this->assertLocationAccess($locationId);
        $location = Location::query()->find($locationId);

        if (!$location || !$location->isOutlet()) {
            throw new RuntimeException('Lokasi tujuan harus bertipe outlet.');
        }

        return (int) $location->id;
    }

    /**
     * Terapkan filter lokasi pada query. Null/global berarti tanpa filter.
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function scope(Builder $query, string $column = 'location_id', ?int $locationId = null): Builder
    {
        if ($locationId !== null) {
            $this->assertLocationAccess($locationId);

            return $query->where($column, $locationId);
        }

        if ($this->isGlobal()) {
            return $query;
        }

        $user = $this->user();

        return $user && $user->location_id
            ? $query->where($column, (int) $user->location_id)
            : $query;
    }
}
