<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CostComponent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CostComponentSeeder extends Seeder
{
    public function run(): void
    {
        $pcsUnitId = DB::table('units')->where('symbol', 'pcs')->value('id');

        $components = [
            [
                'code' => 'CC-LABEL',
                'name' => 'Stiker Label Botol',
                'type' => CostComponent::TYPE_PACKAGING,
                'unit_id' => $pcsUnitId,
                'default_cost' => 500.00,
                'description' => 'Stiker vinyl / waterproof untuk nama varian dan brand pada botol parfum.',
            ],
            [
                'code' => 'CC-BOX',
                'name' => 'Box Kemasan Parfum',
                'type' => CostComponent::TYPE_PACKAGING,
                'unit_id' => $pcsUnitId,
                'default_cost' => 2500.00,
                'description' => 'Kotak dus / hardbox kemasan satuan produk parfum jadi.',
            ],
            [
                'code' => 'CC-SEAL',
                'name' => 'Segel Plastik & Shrink Wrap',
                'type' => CostComponent::TYPE_PACKAGING,
                'unit_id' => $pcsUnitId,
                'default_cost' => 300.00,
                'description' => 'Plastik segel anti-bocor untuk pengamanan tutup spray/roll-on.',
            ],
            [
                'code' => 'CC-POUCH',
                'name' => 'Pouch / Goodiebag Beludru',
                'type' => CostComponent::TYPE_PACKAGING,
                'unit_id' => $pcsUnitId,
                'default_cost' => 1500.00,
                'description' => 'Kantong beludru atau goodiebag pelengkap kemasan produk jadi.',
            ],
            [
                'code' => 'CC-LABOR-MIX',
                'name' => 'Jasa Racik & Quality Control',
                'type' => CostComponent::TYPE_LABOR,
                'unit_id' => $pcsUnitId,
                'default_cost' => 2000.00,
                'description' => 'Biaya tenaga peracikan, penakaran, dan pengecekan kualitas per unit.',
            ],
            [
                'code' => 'CC-OVERHEAD',
                'name' => 'Overhead Produksi & Listrik',
                'type' => CostComponent::TYPE_OVERHEAD,
                'unit_id' => $pcsUnitId,
                'default_cost' => 750.00,
                'description' => 'Alokasi biaya operasional produksi dan peralatan bantu per unit.',
            ],
        ];

        foreach ($components as $item) {
            CostComponent::updateOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'unit_id' => $item['unit_id'],
                    'default_cost' => $item['default_cost'],
                    'description' => $item['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
