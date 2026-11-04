<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Snapshot of the application configs table prior to test execution.
     * Prevents tests from mutating or resetting live configuration data.
     */
    protected static ?array $configsBackup = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (self::$configsBackup === null) {
            try {
                if (DB::getSchemaBuilder()->hasTable('configs')) {
                    self::$configsBackup = DB::table('configs')
                        ->get()
                        ->keyBy('key')
                        ->map(fn($item) => (array) $item)
                        ->toArray();
                }
            } catch (\Throwable $e) {
                // Ignore if DB not ready
            }
        }
    }

    protected function tearDown(): void
    {
        if (self::$configsBackup !== null) {
            try {
                if (DB::getSchemaBuilder()->hasTable('configs')) {
                    $currentKeys = DB::table('configs')->pluck('key')->toArray();
                    $backupKeys = array_keys(self::$configsBackup);

                    // 1. Remove any temporary config keys added during the test
                    $extraKeys = array_diff($currentKeys, $backupKeys);
                    if (!empty($extraKeys)) {
                        DB::table('configs')->whereIn('key', $extraKeys)->delete();
                    }

                    // 2. Restore all original config values exactly as they were
                    foreach (self::$configsBackup as $key => $row) {
                        DB::table('configs')->where('key', $key)->update([
                            'code'       => $row['code'],
                            'value'      => $row['value'],
                            'serialized' => $row['serialized'],
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                // Ignore cleanup errors
            }
        }

        parent::tearDown();
    }
}

