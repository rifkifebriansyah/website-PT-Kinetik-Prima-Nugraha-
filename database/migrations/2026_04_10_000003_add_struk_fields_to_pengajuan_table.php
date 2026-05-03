<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuan', 'struk_pdf_path')) {
                $table->string('struk_pdf_path')->nullable()->after('status');
            }

            if (! Schema::hasColumn('pengajuan', 'struk_sent_at')) {
                $table->timestamp('struk_sent_at')->nullable()->after('struk_pdf_path');
            }

            if (! Schema::hasColumn('pengajuan', 'struk_sent_by')) {
                $table->foreignId('struk_sent_by')
                    ->nullable()
                    ->after('struk_sent_at')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuan', 'struk_sent_by')) {
                $table->dropConstrainedForeignId('struk_sent_by');
            }
            if (Schema::hasColumn('pengajuan', 'struk_sent_at')) {
                $table->dropColumn('struk_sent_at');
            }
            if (Schema::hasColumn('pengajuan', 'struk_pdf_path')) {
                $table->dropColumn('struk_pdf_path');
            }
        });
    }
};
