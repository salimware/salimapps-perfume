<?php

declare(strict_types=1);

namespace App\Http\Controllers\Perfume;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\FormulationService;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class FormulationController extends Controller
{
    public function __construct(
        private readonly FormulationService $formulation,
        private readonly InventoryService $inventory,
    ) {
    }

    public function index()
    {
        $breadcrumbs = [
            ['text' => __('perfume.text_home'), 'href' => route('dashboard.index'), 'icon' => 'fa-home', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => __('perfume.text_inventory'), 'href' => '#', 'icon' => '', 'separator' => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'],
            ['text' => __('perfume.text_formulation'), 'href' => route('inventory.formulation'), 'icon' => ''],
        ];

        $bibits = Product::query()->where('is_active', true)->where('type', 'fragrance_oil')->orderBy('name')->get();
        $solvents = Product::query()->where('is_active', true)->where('type', 'solvent')->orderBy('name')->get();
        $bottles = Product::query()->where('is_active', true)->where('type', 'bottle')->orderBy('name')->get();

        return view('backend.perfume.inventory.formulation.index', [
            'title' => __('perfume.text_formulation'),
            'subtitle' => __('perfume.text_formulation_calc'),
            'breadcrumbs' => $breadcrumbs,
            'ratios' => FormulationService::presetRatios(),
            'bibits' => $bibits,
            'solvents' => $solvents,
            'bottles' => $bottles,
            'lowStock' => $this->inventory->getLowStockCount(),
        ]);
    }

    public function simulate(Request $request): JsonResponse
    {
        try {
            $result = $this->resolveSimulation($request);
        } catch (RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => __('perfume.success_simulate'),
            'result' => $result,
        ]);
    }

    public function consume(Request $request): JsonResponse
    {
        try {
            $bibit = Product::query()->findOrFail((int) $request->input('bibit_id'));
            $bottle = Product::query()->findOrFail((int) $request->input('bottle_id'));
            $solventId = (int) $request->input('solvent_id', 0);
            $solvent = $solventId > 0 ? Product::query()->findOrFail($solventId) : null;

            $ratio = (string) $request->input('ratio', FormulationService::RATIO_STANDARD);
            $capacity = (float) $request->input('bottle_capacity', 30);
            $qtyBottles = (float) $request->input('qty_bottles', 1);

            $this->formulation->consumeComponents(
                bibit: $bibit,
                solvent: $solvent,
                bottle: $bottle,
                bottleCapacityMl: $capacity,
                ratio: $ratio,
                qtyBottles: $qtyBottles,
                context: [
                    'reference_type' => InventoryService::REF_POS_SALE,
                    'note' => $request->input('notes'),
                    'bibit_ratio' => $request->filled('bibit_ratio') ? (float) $request->input('bibit_ratio') : null,
                    'solvent_ratio' => $request->filled('solvent_ratio') ? (float) $request->input('solvent_ratio') : null,
                ],
            );
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => __('perfume.success_consume'),
            'low_stock' => $this->inventory->getLowStockCount(),
        ]);
    }

    private function resolveSimulation(Request $request): array
    {
        $bibit = Product::query()->findOrFail((int) $request->input('bibit_id'));
        $bottle = Product::query()->findOrFail((int) $request->input('bottle_id'));
        $solventId = (int) $request->input('solvent_id', 0);
        $solvent = $solventId > 0 ? Product::query()->findOrFail($solventId) : null;

        return $this->formulation->simulateBlend(
            bibit: $bibit,
            solvent: $solvent,
            bottle: $bottle,
            bottleCapacityMl: (float) $request->input('bottle_capacity', 30),
            ratio: (string) $request->input('ratio', FormulationService::RATIO_STANDARD),
            qtyBottles: (float) $request->input('qty_bottles', 1),
            markupMultiplier: (float) $request->input('markup', 2),
            bibitRatio: $request->filled('bibit_ratio') ? (float) $request->input('bibit_ratio') : null,
            solventRatio: $request->filled('solvent_ratio') ? (float) $request->input('solvent_ratio') : null,
        );
    }
}
