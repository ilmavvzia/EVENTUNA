<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE events DROP CONSTRAINT IF EXISTS events_status_publikasi_check');
            DB::statement("
                ALTER TABLE events
                ADD CONSTRAINT events_status_publikasi_check
                CHECK (status_publikasi IN ('draft', 'published', 'closed', 'cancelled'))
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE events DROP CONSTRAINT IF EXISTS events_status_publikasi_check');
            DB::statement("
                ALTER TABLE events
                ADD CONSTRAINT events_status_publikasi_check
                CHECK (status_publikasi IN ('draft', 'published', 'closed'))
            ");
        }
    }
};