<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $missingColumns = [
            'nama_barang' => !Schema::hasColumn('pengajuans', 'nama_barang'),
            'jumlah' => !Schema::hasColumn('pengajuans', 'jumlah'),
            'alasan' => !Schema::hasColumn('pengajuans', 'alasan'),
            'tanggal_pengajuan' => !Schema::hasColumn('pengajuans', 'tanggal_pengajuan'),
            'status' => !Schema::hasColumn('pengajuans', 'status'),
        ];

        if (in_array(true, $missingColumns, true)) {
            Schema::table('pengajuans', function (Blueprint $table) use ($missingColumns) {
                if ($missingColumns['nama_barang']) {
                    $table->string('nama_barang');
                }

                if ($missingColumns['jumlah']) {
                    $table->unsignedInteger('jumlah')->default(1);
                }

                if ($missingColumns['alasan']) {
                    $table->text('alasan')->nullable();
                }

                if ($missingColumns['tanggal_pengajuan']) {
                    $table->date('tanggal_pengajuan')->nullable();
                }

                if ($missingColumns['status']) {
                    $table->string('status', 50)->default('menunggu');
                }
            });
        }
    }

    public function down(): void
    {
        // Existing databases may already have these columns and their data.
    }
};
