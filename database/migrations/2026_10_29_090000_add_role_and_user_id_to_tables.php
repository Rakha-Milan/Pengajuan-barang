<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom role pada tabel users jika belum ada
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('staff')->after('password');
            });
        }

        // 2. Tambah kolom user_id pada tabel pengajuans jika belum ada
        if (Schema::hasTable('pengajuans')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                if (!Schema::hasColumn('pengajuans', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
                }
            });

            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE `pengajuans` MODIFY `status` VARCHAR(50) NOT NULL DEFAULT 'menunggu'");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }

        if (Schema::hasTable('pengajuans') && Schema::hasColumn('pengajuans', 'user_id')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};

