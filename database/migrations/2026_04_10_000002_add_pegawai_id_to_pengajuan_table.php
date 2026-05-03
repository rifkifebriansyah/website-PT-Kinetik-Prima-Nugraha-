<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuan', 'pegawai_id')) {
                $table->foreignId('pegawai_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('pegawai')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuan', 'pegawai_id')) {
                $table->dropConstrainedForeignId('pegawai_id');
            }
        });
    }
};
