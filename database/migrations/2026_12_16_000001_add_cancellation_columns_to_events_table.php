<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'alasan_pembatalan')) {
                $table->text('alasan_pembatalan')->nullable()->after('catatan_penolakan');
            }

            if (!Schema::hasColumn('events', 'waktu_dibatalkan')) {
                $table->timestamp('waktu_dibatalkan')->nullable()->after('alasan_pembatalan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'waktu_dibatalkan')) {
                $table->dropColumn('waktu_dibatalkan');
            }

            if (Schema::hasColumn('events', 'alasan_pembatalan')) {
                $table->dropColumn('alasan_pembatalan');
            }
        });
    }
};