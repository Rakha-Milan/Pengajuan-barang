<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('pengajuans', 'harga_satuan')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->decimal('harga_satuan', 15, 2)->default(0)->after('jumlah');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pengajuans', 'harga_satuan')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->dropColumn('harga_satuan');
            });
        }
    }
};

