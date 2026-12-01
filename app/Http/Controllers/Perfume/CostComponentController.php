<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CostComponent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CostComponentController extends Controller
{
    /**
     * Tambah cepat komponen HPP baru langsung dari form produk.
     */
    public function quickStore(Request $request): JsonResponse
    {
        $json = ['error' => []];

        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            $json['error']['name'] = 'Nama komponen biaya wajib diisi.';
        } elseif (mb_strlen($name) > 100) {
            $json['error']['name'] = 'Nama komponen maksimal 100 karakter.';
        }

        $type = trim((string) $request->input('type', CostComponent::TYPE_MATERIAL));
        if (!in_array($type, CostComponent::TYPES, true)) {
            $json['error']['type'] = 'Tipe komponen biaya tidak valid.';
        }

        $defaultCost = (float) $request->input('default_cost', 0);
        if ($defaultCost < 0) {
            $json['error']['default_cost'] = 'Biaya default tidak boleh negatif.';
        }

        if (!empty($json['error'])) {
            return response()->json($json, 422);
        }

        $code = 'CC-' . strtoupper(Str::random(6));
        while (CostComponent::where('code', $code)->exists()) {
            $code = 'CC-' . strtoupper(Str::random(6));
        }

        $component = CostComponent::create([
            'code' => $code,
            'name' => $name,
            'type' => $type,
            'default_cost' => $defaultCost,
            'is_active' => true,
        ]);

        ActivityLog::record(
            'create',
            'cost_component',
            "Menambahkan komponen HPP baru: {$component->name} ({$component->code})",
            null,
            $component->toArray()
        );

        return response()->json([
            'success' => 'Komponen HPP berhasil ditambahkan.',
            'component' => [
                'id' => (int) $component->id,
                'code' => $component->code,
                'name' => $component->name,
                'type' => $component->type,
                'default_cost' => (float) $component->default_cost,
            ],
        ]);
    }
}
