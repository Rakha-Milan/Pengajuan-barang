<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FreshMigrationTest extends TestCase
{
    public function test_fresh_migrations_create_the_required_application_schema(): void
    {
        config([
            'database.connections.migration_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);
        DB::purge('migration_test');

        $exitCode = Artisan::call('migrate:fresh', [
            '--database' => 'migration_test',
            '--force' => true,
        ]);

        $this->assertSame(0, $exitCode, Artisan::output());
        $this->assertTrue(Schema::connection('migration_test')->hasColumns('pengajuans', [
            'nama_barang',
            'jumlah',
            'harga_satuan',
            'alasan',
            'tanggal_pengajuan',
            'status',
            'user_id',
        ]));
        $this->assertTrue(Schema::connection('migration_test')->hasColumns('users', [
            'username',
            'role',
        ]));
    }
}
