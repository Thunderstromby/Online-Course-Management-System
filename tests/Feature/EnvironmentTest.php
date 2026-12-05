<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnvironmentTest extends TestCase
{
    public function test_sqlite_is_in_memory_with_foreign_keys_and_bounded_timeout(): void
    {
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', DB::getDefaultConnection());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        $this->assertSame(1, (int) DB::selectOne('PRAGMA foreign_keys')->foreign_keys);
        $this->assertSame(5000, (int) DB::selectOne('PRAGMA busy_timeout')->timeout);
    }

    public function test_test_storage_is_isolated_from_private_application_files(): void
    {
        Storage::fake('local');

        $this->assertSame(
            str_replace('\\', '/', storage_path('framework/testing/disks/local')),
            rtrim(str_replace('\\', '/', Storage::disk('local')->path('')), '/')
        );
    }
}
