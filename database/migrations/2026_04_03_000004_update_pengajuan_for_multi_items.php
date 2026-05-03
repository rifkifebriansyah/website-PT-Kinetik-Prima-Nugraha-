<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuan', 'barang_id')) {
                $table->dropConstrainedForeignId('barang_id');
            }

            if (Schema::hasColumn('pengajuan', 'jumlah')) {
                $table->dropColumn('jumlah');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuan', 'barang_id')) {
                $table->foreignId('barang_id')->after('user_id')->constrained('barang')->onDelete('cascade');
            }

            if (! Schema::hasColumn('pengajuan', 'jumlah')) {
                $table->integer('jumlah')->after('barang_id');
            }
        });
    }
};

