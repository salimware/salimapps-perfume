<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Penautan user ke banyak lokasi (mis. supervisor yang membawahi beberapa toko).
 *
 * Kolom `users.location_id` tetap dipertahankan sebagai lokasi utama/primary
 * agar seluruh kode lama tetap berjalan, sedangkan daftar lengkap lokasi yang
 * boleh diakses disimpan pada tabel pivot `user_locations`.
 */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('user_locations')) {
            Schema::create('user_locations', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('location_id');
                $table->timestamps();

                $table->unique(['user_id', 'location_id'], 'user_locations_unique');
                $table->index('location_id');
            });
        }

        // Backfill dari kolom location_id yang sudah ada.
        DB::table('users')
            ->whereNotNull('location_id')
            ->orderBy('user_id')
            ->chunk(200, function ($users): void {
                $now = now();
                $rows = [];

                foreach ($users as $user) {
                    $rows[] = [
                        'user_id' => (int) $user->user_id,
                        'location_id' => (int) $user->location_id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if ($rows !== []) {
                    DB::table('user_locations')->insertOrIgnore($rows);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_locations');
    }
};
