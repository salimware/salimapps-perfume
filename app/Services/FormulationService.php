<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\StockLedger;
use RuntimeException;

/**
 * Mesin formulasi racikan parfum.
 *
 * Rasio selalu ditulis dalam bentuk "bibit : pelarut".
 *   - 1:0  => Murni   (100% bibit, tanpa pelarut)
 *   - 2:1  => Super   (66.67% bibit, 33.33% pelarut)
 *   - 1:1  => Standar (50% bibit, 50% pelarut)
 *   - 1:2  => Ekonomis(33.33% bibit, 66.67% pelarut)
 */
class FormulationService
{
    public const RATIO_PURE = 'pure';
    public const RATIO_SUPER = 'super';
    public const RATIO_STANDARD = 'standard';
    public const RATIO_ECONOMY = 'economy';
    public const RATIO_CUSTOM = 'custom';

    public const RATIO_PRESETS = [
        self::RATIO_PURE => [
            'label' => 'Murni 100%',
            'label_en' => 'Pure 100%',
            'bibit' => 1.0,
            'solvent' => 0.0,
        ],
        self::RATIO_SUPER => [
            'label' => 'Super 2:1',
            'label_en' => 'Super 2:1',
            'bibit' => 2.0,
            'solvent' => 1.0,
        ],
        self::RATIO_STANDARD => [
            'label' => 'Standar 1:1',
            'label_en' => 'Standard 1:1',
            'bibit' => 1.0,
            'solvent' => 1.0,
        ],
        self::RATIO_ECONOMY => [
            'label' => 'Ekonomis 1:2',
            'label_en' => 'Economy 1:2',
            'bibit' => 1.0,
            'solvent' => 2.0,
        ],
    ];

    public function __construct(
        private readonly InventoryService $inventory,
    ) {
    }

    /**
     * Daftar preset rasio untuk dropdown kasir.
     *
     * @return array<string, array{label:string, label_en:string, bibit:float, solvent:float}>
     */
    public static function presetRatios(): array
    {
        return self::RATIO_PRESETS;
    }

    /**
     * Hitung komposisi fisik (ml/gr) untuk botol dengan kapasitas tertentu.
     *
     * @return array{bibit_qty:float, solvent_qty:float, bottle_qty:int}
     */
    public function calculateComposition(
        float $bottleCapacityMl,
        string $ratio,
        ?float $bibitRatio = null,
        ?float $solventRatio = null,
    ): array {
        if ($bottleCapacityMl <= 0) {
            throw new RuntimeException('Kapasitas botol harus lebih besar dari nol.');
        }

        [$b, $s] = $this->resolveRatio($ratio, $bibitRatio, $solventRatio);

        $totalParts = $b + $s;

        if ($totalParts <= 0) {
            throw new RuntimeException('Rasio racikan tidak valid: total bagian harus lebih besar dari nol.');
        }

        $bibitQty = round(($bottleCapacityMl * $b) / $totalParts, 4);
        $solventQty = round(($bottleCapacityMl * $s) / $totalParts, 4);

        return [
            'bibit_qty' => $bibitQty,
            'solvent_qty' => $solventQty,
            'bottle_qty' => 1,
        ];
    }

    /**
     * Hitung HPP dan harga jual satu botol racikan dari HPP masing-masing komponen.
     *
     * @return array{bibit_qty:float, solvent_qty:float, hpp_bibit:float, hpp_solvent:float, hpp_bottle:float, total_hpp:float, sell_price:float, margin:float}
     */
    public function calculateBlendPrice(
        Product $bibit,
        ?Product $solvent,
        Product $bottle,
        float $bottleCapacityMl,
        string $ratio,
        float $markupMultiplier = 2.0,
        ?float $bibitRatio = null,
        ?float $solventRatio = null,
    ): array {
        if ($bottleCapacityMl <= 0) {
            throw new RuntimeException('Kapasitas botol harus lebih besar dari nol.');
        }

        if ($markupMultiplier <= 0) {
            throw new RuntimeException('Markup multiplier harus lebih besar dari nol.');
        }

        $composition = ($solvent instanceof Product)
            ? $this->calculateComposition($bottleCapacityMl, $ratio, $bibitRatio, $solventRatio)
            : ['bibit_qty' => $bottleCapacityMl, 'solvent_qty' => 0.0, 'bottle_qty' => 1];

        $hppBibit = round($composition['bibit_qty'] * (float) $bibit->cost_price, 4);
        $hppSolvent = ($solvent instanceof Product)
            ? round($composition['solvent_qty'] * (float) $solvent->cost_price, 4)
            : 0.0;
        $hppBottle = round((float) $bottle->cost_price, 4);

        $totalHpp = $hppBibit + $hppSolvent + $hppBottle;
        $sellPrice = round($totalHpp * $markupMultiplier, 0);

        $margin = $sellPrice > 0
            ? round((($sellPrice - $totalHpp) / $sellPrice) * 100, 2)
            : 0.0;

        return [
            'bibit_qty' => $composition['bibit_qty'],
            'solvent_qty' => $composition['solvent_qty'],
            'hpp_bibit' => $hppBibit,
            'hpp_solvent' => $hppSolvent,
            'hpp_bottle' => $hppBottle,
            'total_hpp' => $totalHpp,
            'sell_price' => $sellPrice,
            'margin' => $margin,
        ];
    }

    /**
     * Potong multi-stok secara atomik untuk sejumlah botol racikan.
     *
     * Skenario PRD: 1 botol racikan 30ml (rasio 1:1) => bibit -15ml OF,
     * pelarut -15ml, botol -1 pcs.
     *
     * @param  array{reference_type?:string, reference_id?:int|null, note?:string|null}  $context
     * @return list<StockLedger> Ringkasan ledger per komponen.
     */
    public function consumeComponents(
        Product $bibit,
        ?Product $solvent,
        Product $bottle,
        float $bottleCapacityMl,
        string $ratio,
        float $qtyBottles = 1.0,
        array $context = [],
    ): array {
        if ($qtyBottles <= 0) {
            throw new RuntimeException('Jumlah botol racikan harus lebih besar dari nol.');
        }

        $composition = ($solvent instanceof Product)
            ? $this->calculateComposition($bottleCapacityMl, $ratio, $context['bibit_ratio'] ?? null, $context['solvent_ratio'] ?? null)
            : ['bibit_qty' => $bottleCapacityMl, 'solvent_qty' => 0.0, 'bottle_qty' => 1];

        $referenceType = (string) ($context['reference_type'] ?? InventoryService::REF_POS_SALE);
        $referenceId = isset($context['reference_id']) ? (int) $context['reference_id'] : null;
        $note = $context['note'] ?? null;
        $allowNegativeStock = (bool) ($context['allow_negative_stock'] ?? false);

        $mutations = [
            [
                'product_id' => (int) $bibit->id,
                'qty' => round($composition['bibit_qty'] * $qtyBottles, 4),
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'note' => $note ?: 'Pemakaian bibit racikan',
            ],
            [
                'product_id' => (int) $bottle->id,
                'qty' => round((float) $composition['bottle_qty'] * $qtyBottles, 4),
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'note' => $note ?: 'Pemakaian botol racikan',
            ],
        ];

        if ($solvent instanceof Product && $composition['solvent_qty'] > 0) {
            $mutations[] = [
                'product_id' => (int) $solvent->id,
                'qty' => round($composition['solvent_qty'] * $qtyBottles, 4),
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'note' => $note ?: 'Pemakaian pelarut racikan',
            ];
        }

        return $this->inventory->bulkMutate(
            $mutations,
            null,
            isset($context['location_id']) ? (int) $context['location_id'] : null,
            $allowNegativeStock,
        );
    }

    /**
     * Simulasi racikan tanpa mengubah stok, untuk layar kalkulator.
     *
     * @return array{
     *   composition: array{bibit_qty:float, solvent_qty:float, bottle_qty:int},
     *   bibit_qty:float,
     *   solvent_qty:float,
     *   bottle_qty:float,
     *   hpp_bibit:float,
     *   hpp_solvent:float,
     *   hpp_bottle:float,
     *   total_hpp:float,
     *   sell_price:float,
     *   margin:float,
     *   availability: list<array{product_id:int, required:float, available:float, shortage:float}>,
     *   feasible: bool
     * }
     */
    public function simulateBlend(
        Product $bibit,
        ?Product $solvent,
        Product $bottle,
        float $bottleCapacityMl,
        string $ratio,
        float $qtyBottles = 1.0,
        float $markupMultiplier = 2.0,
        ?float $bibitRatio = null,
        ?float $solventRatio = null,
        ?int $locationId = null,
    ): array {
        if ($qtyBottles <= 0) {
            throw new RuntimeException('Jumlah botol racikan harus lebih besar dari nol.');
        }

        $pricing = $this->calculateBlendPrice(
            $bibit,
            $solvent,
            $bottle,
            $bottleCapacityMl,
            $ratio,
            $markupMultiplier,
            $bibitRatio,
            $solventRatio,
        );

        $requirements = [
            ['product_id' => (int) $bibit->id, 'qty' => round($pricing['bibit_qty'] * $qtyBottles, 4)],
            ['product_id' => (int) $bottle->id, 'qty' => $qtyBottles],
        ];

        if ($solvent instanceof Product && $pricing['solvent_qty'] > 0) {
            $requirements[] = [
                'product_id' => (int) $solvent->id,
                'qty' => round($pricing['solvent_qty'] * $qtyBottles, 4),
            ];
        }

        $availability = $this->inventory->checkAvailability($requirements, $locationId);

        return [
            'composition' => [
                'bibit_qty' => $pricing['bibit_qty'],
                'solvent_qty' => $pricing['solvent_qty'],
                'bottle_qty' => 1,
            ],
            'bibit_qty' => round($pricing['bibit_qty'] * $qtyBottles, 4),
            'solvent_qty' => round($pricing['solvent_qty'] * $qtyBottles, 4),
            'bottle_qty' => round($qtyBottles, 4),
            'hpp_bibit' => round($pricing['hpp_bibit'] * $qtyBottles, 4),
            'hpp_solvent' => round($pricing['hpp_solvent'] * $qtyBottles, 4),
            'hpp_bottle' => round($pricing['hpp_bottle'] * $qtyBottles, 4),
            'total_hpp' => round($pricing['total_hpp'] * $qtyBottles, 4),
            'sell_price' => round($pricing['sell_price'] * $qtyBottles, 2),
            'margin' => $pricing['margin'],
            'availability' => $availability,
            'feasible' => $availability === [],
        ];
    }

    /**
     * @return array{0:float, 1:float}
     */
    private function resolveRatio(string $ratio, ?float $bibitRatio, ?float $solventRatio): array
    {
        if ($ratio === self::RATIO_CUSTOM) {
            if ($bibitRatio === null || $solventRatio === null) {
                throw new RuntimeException('Rasio kustom membutuhkan nilai bibit dan pelarut.');
            }

            if ($bibitRatio <= 0 || $solventRatio < 0) {
                throw new RuntimeException('Nilai rasio kustom tidak valid.');
            }

            return [$bibitRatio, $solventRatio];
        }

        $preset = self::RATIO_PRESETS[$ratio] ?? null;

        if (null === $preset) {
            throw new RuntimeException("Preset rasio racikan tidak dikenal: {$ratio}");
        }

        return [$preset['bibit'], $preset['solvent']];
    }
}
